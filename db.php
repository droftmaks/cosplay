<?php
$host = 'localhost'; // Хост базы данных
$db = 'a0951673_cosplay';     // Имя базы данных
$user = 'a0951673_cosplay';      // Пользователь базы данных
$pass = 'coolcosplay';          // Пароль базы данных

try {
    $pdo = new PDO("mysql:host=$host;dbname=$db;charset=utf8", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Ошибка подключения к базе данных: " . $e->getMessage());
}
?>