
<?php
if (PHP_SAPI !== 'cli') {
    http_response_code(403);
    exit("Accès interdit.");
}
require_once __DIR__ . '/../config/database.php';
$identifiant = readline("Identifiant : ");
$motDePasse = readline("Mot de passe : ");
$role = strtoupper(readline("Rôle (RH/ADMIN) : "));

if (!in_array($role, ['RH', 'ADMIN'], true)) {
    exit("Rôle invalide.\n");
}
$hash = password_hash($motDePasse, PASSWORD_DEFAULT);


$requete = $pdo->prepare(
    "INSERT INTO UTILISATEURS
     (identifiant, mot_de_passe, role)
     VALUES (:identifiant, :mot_de_passe, :role)"
);
$requete->execute([
    'identifiant' => $identifiant,
    'mot_de_passe' => $hash,
    'role' => $role
]);
journaliser($pdo, $_SESSION["user_id"] ?? null,$_SESSION["role"] ?? null, "Création d'un utilisateur ", $role);
echo "Utilisateur créé avec succès.\n";
?>

