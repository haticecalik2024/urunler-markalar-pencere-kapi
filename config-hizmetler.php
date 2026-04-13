<?php
$host = 'localhost';
$db = 'database';
$user = 'root';
$pass = '';
$charset = 'utf8mb4';

$dsn = "mysql:host=$host;dbname=$db;charset=$charset";

try {
    $pdo = new PDO($dsn, $user, $pass, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,		
    ]); /* echo "bağlandı"; */
} catch (PDOException $e) {
    die('Veritabanı Bağlantı Hatası: ' . $e->getMessage());
}
?>