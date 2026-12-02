<?php
// Shared database connection for every page.
$host = 'localhost';
$dbname = 'student_information_system';
$username = 'root';
$password = ''; // Default XAMPP MySQL password is usually blank.

try {
    $pdo = new PDO(
        "mysql:host={$host};dbname={$dbname};charset=utf8mb4",
        $username,
        $password,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]
    );
} catch (PDOException $e) {
    // Avoid exposing database credentials or technical details to visitors.
    http_response_code(500);
    exit('Database connection failed. Check your XAMPP MySQL service and db.php settings.');
}
