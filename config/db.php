<?php
// Establish a unified timezone for both PHP and MySQL to prevent date logic mismatch
date_default_timezone_set('Asia/Ho_Chi_Minh');

$host = "localhost";
$user = "root";
$pass = "";
$dbname = "modern_gent_pos";

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
    $pdo->setAttribute(PDO::ATTR_EMULATE_PREPARES, false);
    
    // Explicitly set the MySQL connection time zone to Southeast Asia time
    $pdo->exec("SET time_zone = '+07:00'");
} catch (PDOException $e) {
    die("Database connection failed: " . $e->getMessage());
}

return $pdo;
?>
