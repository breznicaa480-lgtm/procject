
<?php

error_log("DATABASE CONNECTION TEST");

// Merr të dhënat nga environment variables të Wasmer
$host = getenv('db.fr-roub1.bengt.wasmernet.com');
$port = getenv('20184');
$dbname = getenv('db_9bceeebc');
$username = getenv('user_689f556e');
$password = getenv('pw_maPGBx94Z7Ab9WQVrlKKKNRfdTXsryUo');

// Kontrollo nëse të gjitha variablat ekzistojnë
if (
    !$host ||
    !$port ||
    !$dbname ||
    !$username ||
    !$password
) {
    error_log("DATABASE ERROR: Missing environment variables");
    exit("Mungojnë të dhënat e databazës në Wasmer.");
}

try {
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

    error_log("MYSQL CONNECTION: SUCCESS");

} catch (PDOException $e) {
    error_log("MYSQL CONNECTION FAILED: " . $e->getMessage());

    http_response_code(500);
    exit("Gabim gjatë lidhjes me MySQL.");
}

const RESTAURANT_NAME = 'Restaurant';
