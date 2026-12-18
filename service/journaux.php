
<?php

// 1. Vérification des droits
if (
    !isset($_SESSION['role']) ||
    $_SESSION['role'] !== 'ADMIN'
) {
    http_response_code(403);
    exit("Accès interdit.");
}

try {
    $sql = "SELECT
                id,
                utilisateur_id,
                role,
                action,
                details,
                ip,
                created_at
            FROM journal
            ORDER BY created_at DESC
            LIMIT 100";

    $requete = $pdo->query($sql);

    // 3. Récupération des résultats
    $journaux = $requete->fetchAll(PDO::FETCH_ASSOC);

} catch (PDOException $e) {
    error_log($e->getMessage());
    echo $e->getMessage();
    http_response_code(500);
    $erreur = "Impossible de récupérer les journaux.";
}

?>

<h1>Journalisation des activités</h1>

<?php if (isset($erreur)): ?>

    <p><?= htmlspecialchars($erreur, ENT_QUOTES, 'UTF-8') ?></p>

<?php elseif (empty($journaux)): ?>

    <p>Aucune activité enregistrée.</p>

<?php else: ?>

    <table>
        <thead>
            <tr>
                <th>Date</th>
                <th>Utilisateur ID</th>
                <th>Rôle</th>
                <th>Action</th>
                <th>Détails</th>
                <th>Adresse IP</th>
            </tr>
        </thead>

        <tbody>

            <?php foreach ($journaux as $journal): ?>

                <tr>
                    <td>
                        <?= htmlspecialchars($journal['created_at'], ENT_QUOTES, 'UTF-8') ?>
                    </td>

                    <td>
                        <?= htmlspecialchars((string)($journal['utilisateur_id'] ?? 'Inconnu'), ENT_QUOTES, 'UTF-8') ?>
                    </td>

                    <td>
                        <?= htmlspecialchars($journal['role'], ENT_QUOTES, 'UTF-8') ?>
                    </td>

                    <td>
                        <?= htmlspecialchars($journal['action'], ENT_QUOTES, 'UTF-8') ?>
                    </td>

                    <td>
                        <?= htmlspecialchars($journal['details'] ?? '', ENT_QUOTES, 'UTF-8') ?>
                    </td>

                    <td>
                        <?= htmlspecialchars($journal['ip'] ?? '', ENT_QUOTES, 'UTF-8') ?>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
<?php endif; ?>
