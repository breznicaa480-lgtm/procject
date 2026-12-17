<?php
declare(strict_types=1);

// Ndryshoni këto të dhëna sipas konfigurimit tuaj MySQL.
const DB_HOST = 'db.fr-roub1.bengt.wasmernet.com';
const DB_NAME = 'db_9bceeebc';
const DB_USER = 'user_689f556e';
const DB_PASS = 'pw_maPGBx94Z7Ab9WQVrlKKKNRfdTXsryUo';
const RESTAURANT_NAME = 'Restaurant';

try {
    $pdo = new PDO(
        'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4',
        DB_USER,
        DB_PASS,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]
    );
} catch (PDOException $exception) {
    http_response_code(500);
    exit('Lidhja me databazën dështoi. Kontrolloni config/database.php.');
}