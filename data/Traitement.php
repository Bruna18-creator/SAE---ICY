
<?php
//declare(strict_types=1);
function afficherResultat(string $titre, array $messages, int $code): void
{
    http_response_code($code);

    echo '<!DOCTYPE html>
    <html lang="fr">
    <head>
        <meta charset="UTF-8">
        <title>' . htmlspecialchars($titre, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') . '</title>
    </head>
    <body>
        <h1>' . htmlspecialchars($titre, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') . '</h1>
        <ul>';

    foreach ($messages as $message) {
        echo '<li>' .
            htmlspecialchars($message, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8')
            . '</li>';
    }

    echo '</ul>
    <a href="/index.php?page=formulaire">Retour au formulaire</a>
    </body>
    </html>';

    exit;
}
 
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    afficherResultat(
        "ERREUR",
        ["Veuillez utiliser le formulaire de candidature."],
        405
    );
}


if (
    !isset($_SESSION['csrf_token'], $_POST['csrf_token']) ||
    !is_string($_POST['csrf_token']) ||
    !hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])
) {
    afficherResultat(
        "Envoi refusé",
        ["Votre formulaire a expiré ou votre demande est invalide. Veuillez réessayer."],
        403
    );
}



$champs = [
    "nom" => 50,
    "prenom" => 50,
    "dateDeNaissance" => 10,
    "lieuDeNaissance" => 100,
    "niveauEtude" => 50,
    "adressePostale" => 100,
    "adresseMail" => 100,
    "tel" => 30,
    "etablissement" => 100,
    "formation" => 100,
    "numeroSociale" => 15
];

$donnees = [];
$erreurs = [];

foreach ($champs as $nom => $longueurMax) {
    $valeur = $_POST[$nom] ?? null;
    if (!is_string($valeur)) {
        $erreurs[] = "Un champ contient une valeur invalide.";
        continue;
    }
    $valeur = trim($valeur);

    if ($valeur === "") {
        $erreurs[] = "Tous les champs obligatoires doivent être renseignés.";
        continue;
    }
    $longueur = function_exists('mb_strlen')
        ? mb_strlen($valeur, 'UTF-8')
        : strlen($valeur);

    if ($longueur > $longueurMax) {
        $erreurs[] = "Un champ dépasse la longueur autorisée.";
        continue;
    }

    $donnees[$nom] = $valeur;
}

// vériier addrese mail

if (
    isset($donnees['adresseMail']) &&
    !filter_var($donnees['adresseMail'], FILTER_VALIDATE_EMAIL)
) {
    $erreurs[] = "L'adresse e-mail renseignée est invalide.";
}

//  vériier date

$date = $donnees['dateDeNaissance'] ?? '';

$dateValide = DateTime::createFromFormat('!Y-m-d', $date);
$dateErreurs = DateTime::getLastErrors();

if (
    !$dateValide ||
    $dateValide->format('Y-m-d') !== $date ||
    ($dateErreurs !== false &&
        ($dateErreurs['warning_count'] > 0 || $dateErreurs['error_count'] > 0))
) {
    $erreurs[] = "La date de naissance est invalide.";
}


$anneeDiplome = $_POST['anneeDiplome'] ?? '';

if (!is_string($anneeDiplome)) {
    $erreurs[] = "L'année du diplôme est invalide.";
    $anneeDiplome = '';
}
$anneeDiplome = trim($anneeDiplome);
if (
    $anneeDiplome !== '' &&
    (
        !ctype_digit($anneeDiplome) ||
        (int)$anneeDiplome < 1901 ||
        (int)$anneeDiplome > 2155
    )
) {
    $erreurs[] = "L'année du diplôme est invalide.";
}

$anneeDiplome = $anneeDiplome === ''
    ? null
    : (int)$anneeDiplome;


if (!isset($_FILES['CVpdf'])) {
    $erreurs[] = "Veuillez joindre votre CV.";
} else {
    $fichier = $_FILES['CVpdf'];
    if (!is_array($fichier) ||
        !isset($fichier['error'], $fichier['tmp_name'], $fichier['size'])) {

        $erreurs[] = "Le fichier transmis est invalide.";
    } elseif ($fichier['error'] !== UPLOAD_ERR_OK) {

        $erreurs[] = "Le téléchargement du CV a échoué.";

    } elseif (
        !is_uploaded_file($fichier['tmp_name']) ||
        $fichier['size'] <= 0 ||
        $fichier['size'] > 5 * 1024 * 1024
    ) {
        $erreurs[] = "Le CV est vide ou dépasse la limite de 5 Mo.";
    } else {

        $finfo = new finfo(FILEINFO_MIME_TYPE);
        $typeReel = $finfo->file($fichier['tmp_name']);
        $signature = file_get_contents($fichier['tmp_name'], false, null, 0, 5);

        if ($typeReel !== 'application/pdf' || !str_starts_with($signature, '%PDF-')) {
            $erreurs[] = "Le document doit être un véritable fichier PDF.";
        }
    }
}

if (!empty($erreurs)) {
    afficherResultat("Vérification de la candidature", $erreurs, 422);
}

$uploadDir = dirname(__DIR__) . '/uploads';

if (!is_dir($uploadDir)) {
    if (!mkdir($uploadDir, 0700, true)) {
        afficherResultat(
            "Erreur",
            ["Impossible de traiter votre document pour le moment."],
            500
        );
    }
}

if (!is_writable($uploadDir)) {
    afficherResultat(
        "Erreur",
        ["Le stockage des documents est momentanément indisponible."],
        500
    );
}

// Nom aléatoire : le nom fourni par le candidat n'est pas conservé.
$nomFichier = bin2hex(random_bytes(16)) . '.pdf';
$cheminFichier = $uploadDir . DIRECTORY_SEPARATOR . $nomFichier;

if (!move_uploaded_file($_FILES['CVpdf']['tmp_name'], $cheminFichier)) {
    afficherResultat(
        "Erreur",
        ["Le CV n'a pas pu être enregistré. Veuillez réessayer."],
        500
    );
}

try {

    $sql = "INSERT INTO candidatures (
        nom,
        prenom,
        dateDeNaissance,
        lieuDeNaissance,
        niveauEtude,
        adressePostale,
        adresseMail,
        tel,
        anneeDiplome,
        etablissement,
        formation,
        cv_chemin,
        numeroSociale
    ) VALUES (
        :nom,
        :prenom,
        :dateDeNaissance,
        :lieuDeNaissance,
        :niveauEtude,
        :adressePostale,
        :adresseMail,
        :tel,
        :anneeDiplome,
        :etablissement,
        :formation,
        :cv_chemin,
        :numeroSociale
    )";
    $requete = $pdo->prepare($sql);
    $requete->execute([
        ':nom' => $donnees['nom'],
        ':prenom' => $donnees['prenom'],
        ':dateDeNaissance' => $donnees['dateDeNaissance'],
        ':lieuDeNaissance' => $donnees['lieuDeNaissance'],
        ':niveauEtude' => $donnees['niveauEtude'],
        ':adressePostale' => $donnees['adressePostale'],
        ':adresseMail' => $donnees['adresseMail'],
        ':tel' => $donnees['tel'],
        ':anneeDiplome' => $anneeDiplome,
        ':etablissement' => $donnees['etablissement'],
        ':formation' => $donnees['formation'],
        ':cv_chemin' => $nomFichier,
        ':numeroSociale' => $donnees['numeroSociale']
    ]);
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    afficherResultat(
        "Candidature envoyée",
        ["Votre candidature a bien été enregistrée. Merci pour votre intérêt."],
        200
    );
} catch (PDOException $e) {
    // Ne jamais afficher les détails de l'erreur SQL au candidat.
    error_log($e->getMessage());
    // Supprimer le CV si l'insertion en base a échoué.
    if (is_file($cheminFichier)) {
        unlink($cheminFichier);
    }
    afficherResultat(
        "Erreur lors de l'envoi",
        ["Votre candidature n'a pas pu être enregistrée. Veuillez réessayer."],
        500
    );
}
