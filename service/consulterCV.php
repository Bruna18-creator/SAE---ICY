
<?php
require __DIR__ . '/../service/journaliser.php';
// 1. Vérification des droits
if (
    !isset($_SESSION['role']) ||
    ($_SESSION['role'] !== 'RH' && $_SESSION['role'] !== 'ADMIN')
) {
    http_response_code(403);
    exit("Accès interdit.");
}

// 2. Récupération et validation de l'identifiant
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if ($id === false || $id === null || $id <= 0) {
    http_response_code(400);
    exit("Identifiant invalide.");
}

try {

    // 3. Récupération du chemin du CV
    $sql = "SELECT cv_chemin
            FROM candidatures
            WHERE id = :id";

    $requete = $pdo->prepare($sql);
    $requete->execute([":id" => $id]);

    $candidature = $requete->fetch(PDO::FETCH_ASSOC);

    if (!$candidature) {
        http_response_code(404);
        exit("Candidature introuvable.");
    }

    // 4. Construction du chemin du fichier
    $nomFichier = basename($candidature['cv_chemin']);

    $chemin = __DIR__.'/../uploads/'.$nomFichier;
    // 5. Vérification du fichier
    if (!is_file($chemin) || !is_readable($chemin)) {
        echo $chemin;
        http_response_code(404);
        exit("CV introuvable.");
    }
    $finfo = new finfo(FILEINFO_MIME_TYPE);
    if ($finfo->file($chemin) !== 'application/pdf') {
        http_response_code(415);
        exit("Format de fichier non autorisé.");
    }
    // 6. Envoi du PDF au navigateur
    header('Content-Type: application/pdf');
    header('Content-Disposition: inline; filename="CV.pdf"');
    header('Content-Length: ' . filesize($chemin));
    header('X-Content-Type-Options: nosniff');

    readfile($chemin);
    exit();
    journaliser($pdo, $_SESSION["user_id"] ?? null,$_SESSION["role"] ?? null, "Consultation CV ", "CV de " . $id);
} catch (PDOException $e) {

    error_log($e->getMessage());
    http_response_code(500);
    exit("Impossible de récupérer le CV.");
}
