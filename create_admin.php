<?php
// Ekzekutojeni vetëm nga terminali: php create_admin.php username password
// Fshini këtë skedar nga hosting-u pasi të krijoni llogarinë.
if (PHP_SAPI !== 'cli') {
    http_response_code(403);
    exit("Ky skript mund të ekzekutohet vetëm nga terminali.");
}
require_once __DIR__ . '/config/database.php';

if ($argc !== 3) {
    exit("Përdorimi: php create_admin.php username password\n");
}
$username = trim($argv[1]);
$password = $argv[2];
if ($username === '' || strlen($password) < 10) {
    exit("Username duhet të plotësohet dhe password duhet të ketë së paku 10 karaktere.\n");
}
$hash = password_hash($password, PASSWORD_DEFAULT);
$stmt = $pdo->prepare('INSERT INTO admins (username, password_hash) VALUES (?, ?)');
$stmt->execute([$username, $hash]);
echo "Llogaria e administratorit u krijua.\n";