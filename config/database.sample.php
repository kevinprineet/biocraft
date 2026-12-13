<?php
try {
    $pdo = new PDO(
        'mysql:host=localhost;dbname=biocraft;charset=utf8mb4',
        'root', '',   // change to your MySQL username and password
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]
    );
} catch (PDOException $e) {
    exit('Database connection failed.');
}