
<?php
// Vérification des droits d'accès
require_once __DIR__ . '/../config/database.php';
if (!isset($_SESSION['role']) ||( $_SESSION['role'] !== 'RH' && $_SESSION['role'] !== 'ADMIN')) {
    http_response_code(403);
    exit("Accès interdit.");
}
try {
    $sql = "SELECT
        id,
        nom,
        prenom,
        niveauEtude,
        adresseMail,
        tel,
        formation
    FROM candidatures";
    $requete = $pdo->query($sql);
    $candidatures = $requete->fetchAll(PDO::FETCH_ASSOC);

} catch (PDOException $e) {
    error_log($e->getMessage());
}
?>
<h1>Gestion des candidatures</h1>
<?php if (isset($erreur)): ?>
    <p><?= htmlspecialchars($erreur, ENT_QUOTES, 'UTF-8') ?></p>
<?php elseif (empty($candidatures)): ?>
    <p>Aucune candidature n'a été déposée pour le moment.</p>
<?php else: ?>
    <table>
        <thead>
            <tr>
                <th>Nom</th>
                <th>Prénom</th>
                <th>Email</th>
                <th>Téléphone</th>
                <th>Formation</th>
                <th>Diplôme</th>
                <th>CV</th>
                <th>Actions</th>
            </tr>
        </thead>

        <tbody>

            <?php foreach ($candidatures as $candidature): ?>

                <tr>
                    <td>
                        <?= htmlspecialchars($candidature['nom'], ENT_QUOTES, 'UTF-8') ?>
                    </td>

                    <td>
                        <?= htmlspecialchars($candidature['prenom'], ENT_QUOTES, 'UTF-8') ?>
                    </td>

                    <td>
                        <?= htmlspecialchars($candidature['adresseMail'], ENT_QUOTES, 'UTF-8') ?>
                    </td>

                    <td>
                        <?= htmlspecialchars($candidature['tel'], ENT_QUOTES, 'UTF-8') ?>
                    </td>

                    <td>
                        <?= htmlspecialchars($candidature['formation'], ENT_QUOTES, 'UTF-8') ?>
                    </td>

                    <td>
                        <?= htmlspecialchars($candidature['niveauEtude'], ENT_QUOTES, 'UTF-8') ?>
                    </td>
                    <td>
                        <a href="/index.php?page=consulterCV&id=<?= (int) $candidature['id'] ?>">
                            Consulter le CV 
                        </a>
                    </td>
                    <td>
                        <a href="/index.php?page=details&id=<?= (int) $candidature['id'] ?>">
                            Voir les détails de la candidature 
                        </a>
                        |
                        <a href="/index.php?page=exporter&id=<?= (int) $candidature['id'] ?>">
                            Exporter la candidature ( CV et formulaire )
                        </a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
<?php endif;?>
