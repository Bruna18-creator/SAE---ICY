
<?php
ini_set('session.use_strict_mode', '1');
session_set_cookie_params([
    'lifetime' => 0,
    'path' => '/',
    'secure' => true,
    'httponly' => true,
    'samesite' => 'Lax'
]);
session_start();
function verifierConnexion(): void {

    if (!isset($_SESSION['id'])) {
        header("Location: /login.php");
        exit;
    }
}
function verifierRole(string $role): void {

    verifierConnexion();

    if ($_SESSION['role'] !== $role) {
        http_response_code(403);
        exit("Accès interdit.");
    }
}
