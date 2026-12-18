
<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../auth/auth.php';
$erreur = "";
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $identifiant = trim($_POST['identifiant'] ?? '');
    $motDePasse = $_POST['mot_de_passe'] ?? '';

    $requete = $pdo->prepare(
        "SELECT id, identifiant, mot_de_passe, role
         FROM UTILISATEURS
         WHERE identifiant = :identifiant"
    );
    $requete->execute([
        'identifiant' => $identifiant
    ]);
    $utilisateur = $requete->fetch(PDO::FETCH_ASSOC);
    if ($utilisateur &&
        password_verify($motDePasse, $utilisateur['mot_de_passe'])) {
        session_regenerate_id(true);
        $_SESSION['id'] = $utilisateur['id'];
        $_SESSION['identifiant'] = $utilisateur['identifiant'];
        $_SESSION['role'] = $utilisateur['role'];
        if ($utilisateur['role'] === 'RH') {
            header("Location: /index.php?page=rh");
            exit;
        }
        if ($utilisateur['role'] === 'ADMIN') {
            header("Location:/index.php?page=admin");
            exit;
        }
    } else {
        $erreur = "Identifiant ou mot de passe incorrect.";
    }
}?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Connexion MEDICONNECT</title>
</head>
<body>
    <h1>Connexion</h1>
    <p><?= htmlspecialchars($erreur) ?></p>
    <form method="POST">
        <label>Identifiant</label><br>
        <input type="text" name="identifiant" required><br><br>
        <label>Mot de passe</label>
        <input type="password" name="mot_de_passe" required><br><br>
        <button type="submit">Se connecter</button>
    </form>
</body>
</html>


