<?php
// Salin file ini menjadi database.php, lalu sesuaikan dengan XAMPP lokal.
$host = 'localhost';
$port = '3306';
$dbname = 'smart_recipe_db';
$username = 'root';
$password = '';

try {
    $conn = new PDO(
        "mysql:host={$host};port={$port};dbname={$dbname};charset=utf8mb4",
        $username,
        $password,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]
    );
} catch (PDOException $error) {
    error_log($error->getMessage());
    http_response_code(500);
    exit('Koneksi database gagal. Periksa pengaturan config/database.php.');
}
