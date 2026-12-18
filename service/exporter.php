
<?php

// Vérification des droits
if (
    !isset($_SESSION['role']) ||
    ($_SESSION['role'] !== 'RH' && $_SESSION['role'] !== 'ADMIN')
) {
    http_response_code(403);
    exit("Accès interdit.");
}

// Validation de l'identifiant
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$id || $id <= 0) {
    http_response_code(400);
    exit("Identifiant invalide.");
}

try {

    // Récupération de la candidature
    $sql = "SELECT
        nom, prenom, dateDeNaissance, lieuDeNaissance,
        niveauEtude, adressePostale, adresseMail, tel,
        anneeDiplome, etablissement, formation, cv_chemin
        FROM candidatures
        WHERE id = :id";

    $requete = $pdo->prepare($sql);
    $requete->execute([':id' => $id]);

    $candidature = $requete->fetch(PDO::FETCH_ASSOC);

    if (!$candidature) {
        http_response_code(404);
        exit("Candidature introuvable.");
    }

    // Vérification du CV
    $nomCV = basename($candidature['cv_chemin']);
    $cheminCV = __DIR__ . '/../uploads/' . $nomCV;

    if (!is_file($cheminCV) || !is_readable($cheminCV)) {
        http_response_code(404);
        exit("CV introuvable.");
    }
    $finfo = new finfo(FILEINFO_MIME_TYPE);
    if ($finfo->file($cheminCV) !== 'application/pdf') {
        http_response_code(415);
        exit("Le CV n'est pas un PDF valide.");
    }
    // Création du PDF avec Dompdf
    require_once dirname(__DIR__) . '/vendor/autoload.php';
    $html = '<h1>Informations de candidature</h1>';

    $champs = [
        'Nom' => 'nom',
        'Prénom' => 'prenom',
        'Date de naissance' => 'dateDeNaissance',
        'Lieu de naissance' => 'lieuDeNaissance',
        'Niveau d’étude' => 'niveauEtude',
        'Adresse' => 'adressePostale',
        'Email' => 'adresseMail',
        'Téléphone' => 'tel',
        'Année du diplôme' => 'anneeDiplome',
        'Établissement' => 'etablissement',
        'Formation' => 'formation'
    ];

    foreach ($champs as $libelle => $champ) {
        $valeur = htmlspecialchars(
            (string)($candidature[$champ] ?? ''),
            ENT_QUOTES,
            'UTF-8'
        );

        $html .= "<p><strong>$libelle :</strong> $valeur</p>";
    }

    $dompdf = new \Dompdf\Dompdf();
    $dompdf->loadHtml($html, 'UTF-8');
    $dompdf->setPaper('A4');
    $dompdf->render();

    $pdfInformations = $dompdf->output();

    // Création de l'archive ZIP dans un dossier temporaire privé
    $zipPath = tempnam(sys_get_temp_dir(), 'candidature_');

    $zip = new ZipArchive();

    if ($zip->open($zipPath, ZipArchive::OVERWRITE) !== true) {
        throw new RuntimeException("Impossible de créer l'archive.");
    }

    $zip->addFromString('Informations_candidature.pdf', $pdfInformations);
    $zip->addFile($cheminCV, 'CV.pdf');
    $zip->close();
    // Téléchargement de l'archive
    header('Content-Type: application/zip');
    header('Content-Disposition: attachment; filename="Candidature_' . $id . '.zip"');
    header('Content-Length: ' . filesize($zipPath));
    header('X-Content-Type-Options: nosniff');

    readfile($zipPath);
    unlink($zipPath);
    exit();
journaliser($pdo, $_SESSION["user_id"] ?? null,$_SESSION["role"] ?? null, "Export d'une candidature","Candidat".$id);
} catch (Throwable $e) {
    echo $e->getMessage();
    error_log($e->getMessage());
    http_response_code(500);
    exit("Impossible d'exporter la candidature.");
}


