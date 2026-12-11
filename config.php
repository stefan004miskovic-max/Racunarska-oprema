<?php
// Podešavanja za povezivanje sa MySQL bazom.
$host = 'localhost';
$dbname = 'racunarska_oprema';
$username = 'root';
$password = '';

try {
    $pdo = new PDO(
        "mysql:host=$host;dbname=$dbname;charset=utf8mb4",
        $username,
        $password,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
        ]
    );
} catch (PDOException $e) {
    die('Greška pri povezivanju sa bazom. Proverite podešavanja u config.php.');
}

require_once __DIR__ . '/Oprema.php';
$oprema = new Oprema($pdo);
