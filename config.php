<?php
/* config.php - koneksi database tanpa batasan (PDO) - HANYA UNTUK LOCAL TESTING */
$DB_HOST = 'localhost';
$DB_NAME = 'db_evoting';
$DB_USER = 'root';  // Ubah ke root untuk akses full
$DB_PASS = 'adiek';      // Password kosong untuk XAMPP default
$DSN = "mysql:host=$DB_HOST;dbname=$DB_NAME;charset=utf8mb4";

$options = array(
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES => false,
);

try {
    $pdo = new PDO($DSN, $DB_USER, $DB_PASS, $options);
} catch (PDOException $e) {
    die('Database connection failed: ' . htmlspecialchars($e->getMessage()));
}
?>
