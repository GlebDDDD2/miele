<?php
$host = 'localhost';
$dbname = 'miele_shop';   // имя твоей БД
$user = 'root';           // пользователь
$pass = '';               // пароль
try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Ошибка: " . $e->getMessage());
}
?>