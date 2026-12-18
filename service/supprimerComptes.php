
<?php

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'ADMIN') {
    http_response_code(403);
    exit("Accès interdit.");
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit("Méthode non autorisée.");
}

// Vérification CSRF
if (
    !isset($_POST['csrf_token'], $_SESSION['csrf_token']) ||
    !hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])
) {
    http_response_code(403);
    exit("Requête invalide.");
}

$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);

if (!$id || $id <= 0) {
    http_response_code(400);
    exit("Identifiant invalide.");
}

// Empêcher la suppression de son propre compte
if ($id === (int)$_SESSION['user_id']) {
    exit("Vous ne pouvez pas supprimer votre propre compte.");
}

try {

    // Récupérer l'identifiant du compte avant suppression
    $sql = "SELECT identifiant
            FROM utilisateurs
            WHERE id = :id";

    $requete = $pdo->prepare($sql);
    $requete->execute(['id' => $id]);

    $utilisateur = $requete->fetch(PDO::FETCH_ASSOC);

    if (!$utilisateur) {
        http_response_code(404);
        exit("Utilisateur introuvable.");
    }

    // Suppression
    $sql = "DELETE FROM utilisateurs WHERE id = :id";

    $requete = $pdo->prepare($sql);
    $requete->execute(['id' => $id]);

    // Journalisation
    journaliser(
        $pdo,
        (int)$_SESSION['user_id'],
        $_SESSION['role'],
        'SUPPRESSION_UTILISATEUR',
        'Suppression du compte : ' . $utilisateur['identifiant']
    );

    header('Location: index.php?page=gestionComptes');
    exit();

} catch (PDOException $e) {

    error_log($e->getMessage());
    http_response_code(500);
    exit("Impossible de supprimer le compte.");
}
