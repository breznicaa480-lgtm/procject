<?php

declare(strict_types=1);

const RESTAURANT_NAME = 'Restaurant';

try {
    $host = getenv('db.fr-roub1.bengt.wasmernet.com');
    $port = getenv('20184');
    $dbname = getenv('db_9bceeebc');
    $username = getenv('user_689f556e');
    $password = getenv('pw_maPGBx94Z7Ab9WQVrlKKKNRfdTXsryUo');

    if (!$host || !$port || !$dbname || !$username || $password === false) {
        throw new RuntimeException('Mungojnë variablat e databazës.');
    }

    $pdo = new PDO(
        "mysql:host=$host;port=$port;dbname=$dbname;charset=utf8mb4",
        $username,
        $password,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]
    );

} catch (Throwable $exception) {
    error_log('Database error: ' . $exception->getMessage());

    http_response_code(500);
    exit('Lidhja me databazën dështoi. Kontrolloni konfigurimin.');
}



