<?php
// Using A new Approach Today

$host = "localhost";
$username = "root";
$password = "";
$charset = "utf8mb4";
$dbname = "foodie_db";

try {
    $dsn = "mysql:host=$host;dbname=$dbname;charset=$charset";
    $pdo = new PDO($dsn, $username, $password, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_PERSISTENT => false
    ]);
} catch(PDOException $e){
    die("Connection failed " .$e->getMessage());
}