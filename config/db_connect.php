<?php
$dsn = 'mysql:host=localhost;dbname=bd_bibliotheque;charset=utf8mb4';
$user = 'root';
$psw = '';   // no password in XAMPP by default

try {
    $db = new PDO($dsn, $user, $psw);
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $db->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("Erreur de connexion : " . $e->getMessage());
}