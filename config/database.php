
<?php


const RESTAURANT_NAME = 'Restaurant';

$host = getenv('db.fr-roub1.bengt.wasmernet.com');
$port = getenv('20184');
$dbname = getenv('db_9bceeebc');
$username = getenv('user_689f556e');
$password = getenv('pw_maPGBx94Z7Ab9WQVrlKKKNRfdTXsryUo');

try {
    if (!$host || !$port || !$dbname || !$username || $password === false) {
        throw new RuntimeException('Database environment variables are missing.');
    }

    $pdo = new PDO(
        "mysql:host={$host};port={$port};dbname={$dbname};charset=utf8mb4",
        $username,
        $password,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
            PDO::ATTR_TIMEOUT => 10
        ]
    );

} catch (Throwable $exception) {
    error_log('Database connection error: ' . $exception->getMessage());

    http_response_code(500);
    exit('Lidhja me databazën dështoi. Kontrolloni konfigurimin.');
}


error_log('HOST: ' . ($host !== false && $host !== '' ? 'FOUND' : 'MISSING'));
error_log('PORT: ' . ($port !== false && $port !== '' ? 'FOUND' : 'MISSING'));
error_log('NAME: ' . ($dbname !== false && $dbname !== '' ? 'FOUND' : 'MISSING'));
error_log('USER: ' . ($username !== false && $username !== '' ? 'FOUND' : 'MISSING'));
error_log('PASS: ' . ($password !== false ? 'FOUND' : 'MISSING'));
