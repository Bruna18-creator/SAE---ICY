
<?php
require_once '../auth/auth.php';
verifierRole('ADMIN');
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Administration</title>
</head>
<body>
    <h1>Administration MEDICONNECT</h1>
    <p> Bienvenue <?= htmlspecialchars($_SESSION['identifiant']) ?></p>
    <h2>Gestion de la plateforme</h2>
    <ul>
        <li>
            <a href="/index.php?page=gestionComptes"> Gérer les comptes</a>
        </li>
        <li>
            <a href="/index.php?page=journaux"> Consulter les journaux</a>
        </li>
        <li>
            <a href="/index.php?page=candidatures"> Gérer les candidatures </a>
        </li>
    </ul>
    <form action="/index.php?page=logout" method="POST">
        <button type="submit">Déconnexion</button>
    </form>
</body>
</html>
