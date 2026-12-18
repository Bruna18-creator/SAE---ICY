<?php
function journaliser(PDO $pdo, ?int $userId, string $role,string $action, string $details = ""): void {
    $stmt = $pdo->prepare(
        "INSERT INTO journal (utilisateur_id,role,action, details, ip) 
         VALUES (:uid, :role,:action, :details, :ip)"
    );
    $stmt->execute([
        "uid"     => $userId,
        "role" => $$role,
        "action"  => $action,
        "details" => $details,
        "ip"      => $_SERVER["REMOTE_ADDR"] ?? "",
    ]);
}