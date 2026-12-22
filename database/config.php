<?php
// ============================================================
// DATABASE CONNECTION
// Ito lang ang file na binabago paglipat ng environment
// (Local / InfinityFree / Hostinger)
// ============================================================

$dbHost = 'localhost';
$dbName = 'ourgreathome';
$dbUser = 'root';
$dbPass = '';

try {
    $pdo = new PDO(
        "mysql:host={$dbHost};dbname={$dbName};charset=utf8mb4",
        $dbUser,
        $dbPass,
        [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ]
    );
} catch (PDOException $e) {
    error_log('DB connection failed: ' . $e->getMessage());
    die('Database connection failed. Please check database/config.php.');
}