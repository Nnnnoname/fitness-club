<?php
$host    = 'localhost';
$dbname  = 'fitness_club';
$user    = 'root';        // поменяй под своё окружение
$pass    = '';            // в XAMPP по умолчанию пусто
$charset = 'utf8mb4';

$dsn = "mysql:host=$host;dbname=$dbname;charset=$charset";

$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false, // настоящие预处理 statements MySQL
];

try {
    $pdo = new PDO($dsn, $user, $pass, $options);
} catch (PDOException $e) {
    die('Ошибка подключения к базе данных. Проверьте config/db.php');
}