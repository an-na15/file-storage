<?php
$host = "mysql:host=localhost;dbname=file-storage;charset=utf8";
$user = "root";
$pass = "";
$errMode = [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION];
try{
    $conn = new PDO($host, $user, $pass, $errMode);
} catch(PDOException $e) {
    echo "Ошибка подключения к базе данных! ".$e->getMessage();
}
?>