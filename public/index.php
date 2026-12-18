<?php
require_once __DIR__ . '/../config/database.php';
session_start(); 
$page = $_GET['page'] ?? 'accueil';
switch ($page) {
    case 'login':
        require_once __DIR__ . '/../auth/se_connecter.php'; 
        exit();
     case 'logout':
        require_once __DIR__ . '/../auth/se_deconnecter.php'; 
         exit();
     case 'rh':
        require_once __DIR__ . '/../views/rhInterface.php';
         exit();
     case 'admin':
        require_once __DIR__ . '/../views/adminInterface.php';
         exit();
     case 'traitement':
        require_once __DIR__ . '/../data/Traitement.php';
        exit();
    case 'formulaire':
        require_once __DIR__ . '/../views/Formulaire.php';
         exit();
    case 'consulterCV':
        require_once __DIR__ . '/../service/consulterCV.php';
         exit();
    case 'details':
        require_once __DIR__ . '/../service/details.php';
         exit();
    case 'candidatures':
        require_once __DIR__ . '/../service/candidatures.php';
         exit();
    case 'journaux':
        require_once __DIR__ . '/../service/journaux.php';
        exit();
    case 'gestionComptes':
        require_once __DIR__ . '/../service/gestionComptes.php';
        exit();
    case 'creerComptes':
        require_once __DIR__ . '/../service/creerComptes.php';
        exit();
    case 'supprimerComptes':
        require_once __DIR__ . '/../service/supprimerComptes.php';
        exit();
    case 'exporter':
        require_once __DIR__ . '/../service/exporter.php';
         exit();
     case 'accueil':
        break;
    default:
        http_response_code(404);
        echo "<h1>Page introuvable</h1>";
        exit();
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MEDIACONNECT - Recrutement</title>
    <link rel="stylesheet" href="Accueil.css">
</head>

<body>
    <header>
        <nav>
            <ul class="Nav">
                <li class="Nav1">
                    <a href="/index.php?page=accueil">MEDIACONNECT-RECRUIT</a>
                </li>
                <span class="Nav2">
                <li>
                    <a href="/index.php?page=accueil">Acceuil</a>
                </li>
                <li>
                    <a href="/index.php?page=formulaire">Candidater</a>
                </li>
                <li>
                    <a href="/index.php?page=login"> Se connecter </a>
                </li></span>
            </ul>
        </nav>
    </header>
    <main>
        <section class="Section1" id="accueil">
            <span class="Bloc1">Rejoignez-nous</span>
            <span class="Bloc3">
                Construisons ensemble la santé de demain.
            </span>
            <span class="Bloc4">
                Vous souhaitez contribuer à la transformation numérique
                du secteur médical ? <br> Découvrez nos opportunités et rejoignez notre équipe.
            </span>
            <a class="Bloc2" href="/index.php?page=formulaire">
                Déposer ma candidature
            </a>
        </section>
        <section class="Section2" id="avantages">
            <h2 class="Rejoindre">Pourquoi nous rejoindre ?</h2>
            <div class="Cartes">
                <article class="Carte">
                    <h3>Secteur médical</h3>
                    <p>
                        Participez à des projets utiles au monde
                        de la santé.
                    </p>
                </article>
                <article class="Carte">
                    <h3>Innovation</h3>
                    <p>
                        Contribuez au développement de solutions
                        numériques innovantes.
                    </p>
                </article>
                <article class="Carte">
                    <h3>Travail d'équipe</h3>
                    <p>
                        Évoluez dans un environnement où les
                        compétences et les idées se complètent.
                    </p>
                </article>
            </div>
        </section>
        <section class="Section3" id="candidature">
            <h2>Prêt à nous rejoindre ?</h2>
            <p>
                Nous attendons votre candidature.
                Faites-nous découvrir votre parcours et vos compétences.
            </p>
            <a class="Bouton" href="/index.php?page=formulaire">
                Postuler maintenant
            </a>
        </section>
    </main>
    <footer>
        <ul class="Footer">
            <li>MEDIACONNECT</li>
            <li><a href="#mentions-legales">Mentions légales</a></li>
            <li><a href="#contact">Contact</a></li>
        </ul>
        <p class="droit">© MEDIACONNECT - Tous droits réservés.</p>
    </footer>
</body>
</html>
