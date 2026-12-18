<?php

if (!isset($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Formulaire de recrutement</title>
    <link rel="stylesheet" href="Forme2.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Zilla+Slab:wght@300;400;500;600;700&display=swap"
        rel="stylesheet">
</head>
<body>
<main>
<form action="/index.php?page=traitement"
      method="POST"
      enctype="multipart/form-data">
    <input type="hidden"
           name="csrf_token"
           value="<?= htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8') ?>">
    <span class="titre">Formulaire de recrutement</span>
    <p>Complétez les informations suivantes pour nous transmettre votre candidature.</p> 
    <fieldset>
        <legend>01 — Informations personnelles</legend>
        <label for="Nom">Nom :</label><br>
        <input type="text" id="Nom" name="nom" placeholder="Votre nom" maxlength="30" required>
        <br>
        <label for="Prenom">Prénom :</label><br>
        <input type="text"id="Prenom" name="prenom" placeholder="Votre prénom" maxlength="30" required>
        <br>
        <label for="dateDeNaissance">
            Date de naissance :
        </label><br>
        <input
            type="date"
            id="dateDeNaissance"
            name="dateDeNaissance"
            required>
        <br>
        <label for="lieuDeNaissance">
            Lieu de naissance :
        </label><br>
        <input
            type="text"
            id="lieuDeNaissance"
            name="lieuDeNaissance"
            placeholder="Votre lieu de naissance"
            maxlength="50"
            required>
        <br>
        <label for="numeroSociale">
            Numéro de Sécurité Sociale :
        </label><br>
        <input
            type="text"
            id="numeroSociale"
            name="numeroSociale"
            placeholder="15 chiffres"
            pattern="[0-9]{15}"
            maxlength="15"
            inputmode="numeric"
            required>
    </fieldset>
    <fieldset>
        <legend>02 — Coordonnées</legend>
        <label for="adressePostale">
            Adresse postale :
        </label><br>
        <input
            type="text"
            id="adressePostale"
            name="adressePostale"
            placeholder="Votre adresse postale"
            maxlength="100"
            required>
        <br>
        <label for="adresseMail">
            Adresse e-mail :
        </label><br>
        <input
            type="email"
            id="adresseMail"
            name="adresseMail"
            placeholder="Votre adresse e-mail"
            maxlength="100"
            required>
        <br>
        <label for="tel">
            Numéro de téléphone :
        </label><br>
        <input
            type="tel"
            id="tel"
            name="tel"
            placeholder="Votre numéro"
            pattern="[0-9+\s.-]{8,20}"
            required>
    </fieldset>
    <fieldset>
        <legend>03 — Parcours académique</legend>
        <label for="niveauEtude">
            Niveau d'études :
        </label><br>
        <select
            name="niveauEtude"
            id="niveauEtude"
            required>
            <option value="">
                Sélectionnez votre niveau
            </option>
            <option value="bac">
                Baccalauréat
            </option>
            <option value="bac+2">
                Bac +2
            </option>
            <option value="bac+3">
                Bac +3
            </option>
            <option value="bac+5">
                Bac +5
            </option>
            <option value="doctorat">
                Doctorat
            </option>
            <option value="autre">
                Autre
            </option>
        </select>
        <br>
        <label for="formation">
            Domaine de formation :
        </label><br>
        <input
            type="text"
            id="formation"
            name="formation"
            placeholder="Ex : Informatique, médecine..."
            maxlength="100"
            required>
        <br>
        <label for="etablissement">
            Établissement :
        </label><br>
        <input
            type="text"
            id="etablissement"
            name="etablissement"
            placeholder="Nom de votre établissement"
            maxlength="100"
            required>
        <br>
        <label for="anneeDiplome">
            Année d'obtention du diplôme :
        </label><br>
        <input
            type="number"
            id="anneeDiplome"
            name="anneeDiplome"
            min="1950"
            max="2026"
            placeholder="Ex : 2025">
    </fieldset>
    <fieldset>
        <legend>04 — Documents</legend>
        <label
            class="BoutonFichier"
            for="CVpdf">
            Choisir mon CV :
        </label>
        <br>
        <input
            class="fichier"
            type="file"
            id="CVpdf"
            name="CVpdf"
            accept="application/pdf,.pdf"
            required>
        <br>
        <button type="submit">
            Envoyer ma candidature
        </button>
        <br>
        <p>
            N.B. : Vos informations seront utilisées
            dans le cadre du traitement de votre
            candidature.
        </p>
    </fieldset>
</form>
</main>
<script>
document.querySelector("form").addEventListener("submit", function(event) {
    const cv = document.getElementById("CVpdf");
    if (cv.files.length === 0) {
        alert("Veuillez sélectionner un CV.");
        event.preventDefault();
        return;
    }
    const fichier = cv.files[0];
    const tailleMax = 5 * 1024 * 1024;
    if (
        fichier.type !== "application/pdf" &&
        !fichier.name.toLowerCase().endsWith(".pdf")
    ) {
        alert("Le fichier doit être un PDF.");
        event.preventDefault();
        return;
    }

    if (fichier.size > tailleMax) {
        alert("Le CV ne doit pas dépasser 5 Mo.");
        event.preventDefault();
    }
});
</script>
</body>
</html>