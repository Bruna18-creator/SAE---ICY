
<?php

// Vérification des droits d'accès
if (
    !isset($_SESSION['role']) ||
    ($_SESSION['role'] !== 'RH' && $_SESSION['role'] !== 'ADMIN')
) {
    http_response_code(403);
    exit("Accès interdit.");
}

// Vérification de l'identifiant
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if ($id === false || $id === null || $id <= 0) {
    http_response_code(400);
    exit("Identifiant invalide.");
}

try {

    $sql = "SELECT
        id,
        nom,
        prenom,
        dateDeNaissance,
        lieuDeNaissance,
        niveauEtude,
        adressePostale,
        adresseMail,
        numeroSociale
        tel,
        anneeDiplome,
        etablissement,
        formation,
        cv_chemin
    FROM candidatures
    WHERE id = :id";

    $requete = $pdo->prepare($sql);

    $requete->execute([":id" => $id]);

    $candidature = $requete->fetch(PDO::FETCH_ASSOC);

    if (!$candidature) {
        http_response_code(404);
        exit("Candidature introuvable.");
    }

} catch (PDOException $e) {
    echo $e->getMessage();
    error_log($e->getMessage());
    http_response_code(500);
    exit("Impossible de récupérer la candidature.");
}

?>

<h1>Dossier du candidat</h1>

<table>
    <tbody>
        <tr>
            <th>Nom</th>
            <td><?= htmlspecialchars($candidature['nom'], ENT_QUOTES, 'UTF-8') ?></td>
        </tr>
        <tr>
            <th>Prénom</th>
            <td><?= htmlspecialchars($candidature['prenom'], ENT_QUOTES, 'UTF-8') ?></td>
        </tr>
        <tr>
            <th>Date de naissance</th>
            <td><?= htmlspecialchars($candidature['dateDeNaissance'], ENT_QUOTES, 'UTF-8') ?></td>
        </tr>
        <tr>
            <th>Lieu de naissance</th>
            <td><?= htmlspecialchars($candidature['lieuDeNaissance'], ENT_QUOTES, 'UTF-8') ?></td>
        </tr>
        <tr>
            <th>Adresse</th>
            <td><?= htmlspecialchars($candidature['adressePostale'] ?? '', ENT_QUOTES, 'UTF-8') ?></td>
        </tr>
        <tr>
            <th>Email</th>
            <td><?= htmlspecialchars($candidature['adresseMail'], ENT_QUOTES, 'UTF-8') ?></td>
        </tr>
        <tr>
            <th>Numéro de Sécurité Sociale</th>
            <td><?= htmlspecialchars($candidature['numeroSociale'], ENT_QUOTES, 'UTF-8') ?></td>
        </tr>
        <tr>
            <th>Téléphone</th>
            <td><?= htmlspecialchars($candidature['tel'], ENT_QUOTES, 'UTF-8') ?></td>
        </tr>
        <tr>
            <th>Année du diplôme</th>
            <td><?= htmlspecialchars((string)($candidature['anneeDiplome'] ?? ''), ENT_QUOTES, 'UTF-8') ?></td>
        </tr>
        <tr>
            <th>Établissement</th>
            <td><?= htmlspecialchars($candidature['etablissement'], ENT_QUOTES, 'UTF-8') ?></td>
        </tr>
        <tr>
            <th>Formation</th>
            <td><?= htmlspecialchars($candidature['formation'], ENT_QUOTES, 'UTF-8') ?></td>
        </tr>
        <tr>
            <th>Niveau d'étude</th>
            <td><?= htmlspecialchars($candidature['niveauEtude'], ENT_QUOTES, 'UTF-8') ?></td>
        </tr>
    </tbody>
</table>

<a href="index.php?page=consulterCV&id=<?= (int)$candidature['id'] ?>">
    Consulter le CV
</a>
