<?php
declare(strict_types=1);

// Ndryshoni këto të dhëna sipas konfigurimit tuaj MySQL.
const DB_HOST = 'localhost';
const DB_NAME = 'ademdb';
const DB_USER = 'root';
const DB_PASS = '';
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