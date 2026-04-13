<?php
// Kết nối TiDB Cloud Serverless (bắt buộc SSL)
$host     = getenv('DB_HOST')     ?: 'localhost';
$port     = getenv('DB_PORT')     ?: '4000';
$dbname   = getenv('DB_DATABASE') ?: 'test';
$username = getenv('DB_USERNAME');
$password = getenv('DB_PASSWORD');

$conn = mysqli_init();

// Bật SSL bắt buộc (quan trọng nhất)
mysqli_ssl_set($conn, NULL, NULL, NULL, NULL, NULL);   // Dùng SSL mà không cần file cert

// Kết nối với SSL
$success = $conn->real_connect(
    $host, 
    $username, 
    $password, 
    $dbname, 
    $port,
    NULL, 
    MYSQLI_CLIENT_SSL   // Flag này bắt buộc SSL
);

if (!$success) {
    error_log("DATABASE CONNECTION FAILED: " . $conn->connect_error);
    die("Lỗi kết nối database: " . $conn->connect_error);
}

$conn->set_charset("utf8mb4");

error_log("=== KẾT NỐI TiDB CLOUD THÀNH CÔNG ===");
?>