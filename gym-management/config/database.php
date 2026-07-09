<?php
$host = '127.0.0.1';
$db   = 'gym_db';
$user = 'root';
$pass = '';
$charset = 'utf8mb4';

$dsn = "mysql:host=$host;dbname=$db;charset=$charset";
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
];

try {
    $pdo = new PDO($dsn, $user, $pass, $options);
} catch (\PDOException $e) {
    // If gym_db doesn't exist yet, we will just connect without it to not break the page instantly,
    // though the application requires it to work properly.
    if ($e->getCode() == 1049) {
        $dsn_no_db = "mysql:host=$host;charset=$charset";
        try {
            $pdo = new PDO($dsn_no_db, $user, $pass, $options);
        } catch (\PDOException $ex) {
             throw new \PDOException($ex->getMessage(), (int)$ex->getCode());
        }
    } else {
        throw new \PDOException($e->getMessage(), (int)$e->getCode());
    }
}
?>
