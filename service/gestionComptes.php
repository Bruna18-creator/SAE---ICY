
<?php

// Vérification des droits
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'ADMIN') {
    http_response_code(403);
    exit("Accès interdit.");
}

try {
    $sql = "SELECT id, identifiant, role
            FROM UTILISATEURS
            ORDER BY id DESC";

    $requete = $pdo->query($sql);
    $utilisateurs = $requete->fetchAll(PDO::FETCH_ASSOC);

} catch (PDOException $e) {
    error_log($e->getMessage());
    $erreur = "Impossible de récupérer les utilisateurs.";
}

?>

<h1>Gestion des comptes</h1>

<?php if (isset($erreur)): ?>
    <p><?= htmlspecialchars($erreur, ENT_QUOTES, 'UTF-8') ?></p>
<?php else: ?>

    <h2>Utilisateurs existants</h2>

    <table>
        <thead>
            <tr>
                <th>Identifiant</th>
                <th>Rôle</th>
                <th>Action</th>
            </tr>
        </thead>

        <tbody>
            <?php foreach ($utilisateurs as $utilisateur): ?>
                <tr>
                    <td>
                        <?= htmlspecialchars($utilisateur['identifiant'], ENT_QUOTES, 'UTF-8') ?>
                    </td>

                    <td>
                        <?= htmlspecialchars($utilisateur['role'], ENT_QUOTES, 'UTF-8') ?>
                    </td>

                    <td>
                        <?php if ((int)$utilisateur['id'] !== (int)$_SESSION['user_id']): ?>
                            <form method="POST" action="/index.php?page=supprimerComptes">
                                <input type="hidden" name="id"
                                       value="<?= (int)$utilisateur['id'] ?>">

                                <input type="hidden" name="csrf_token"
                                       value="<?= htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8') ?>">

                                <button type="submit"
                                    onclick="return confirm('Supprimer cet utilisateur ?')">
                                    Supprimer
                                </button>
                            </form>
                        <?php else: ?>
                            <em>Compte actuel</em>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

<?php endif; ?>


<h2>Créer un utilisateur</h2>

<form method="POST" action="/index.php?page=creerComptes">

    <input type="hidden" name="csrf_token"
           value="<?= htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8') ?>">

    <label for="identifiant">Identifiant :</label>
    <input type="text" name="identifiant" id="identifiant"
           required maxlength="50">

    <label for="mot_de_passe">Mot de passe :</label>
    <input type="password" name="mot_de_passe" id="mot_de_passe"
           required minlength="12">

    <label for="role">Rôle :</label>
    <select name="role" id="role" required>
        <option value="RH">RH</option>
        <option value="ADMIN">ADMIN</option>
    </select>

    <button type="submit">Créer le compte</button>

</form>
