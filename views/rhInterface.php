<?php
require_once '../auth/auth.php';
//require_once __DIR__ . '/../auth/se_deconnecter.php';
verifierRole('RH');
?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <title>Espace RH</title>
</head>
<body>
    <h1>Espace Ressources humaines</h1>
    <p>
        Bienvenue <?= htmlspecialchars($_SESSION['identifiant']) ?>
    </p>
    <h2>Gestion des candidatures</h2>

    <a href="/index.php?page=candidatures">
        Consulter les candidatures
    </a>
    <br>
    <form action="/index.php?page=logout" method="POST">
        <button type="submit">Déconnexion</button>
    </form>
</body>
</html>
