<?php
// === KẾT NỐI DATABASE VỚI TiDB CLOUD ===
$host     = getenv('DB_HOST')     ?: 'localhost';
$port     = getenv('DB_PORT')     ?: '4000';
$dbname   = getenv('DB_DATABASE') ?: 'test';
$username = getenv('DB_USERNAME');
$password = getenv('DB_PASSWORD');

$conn = mysqli_init();

// Tắt kiểm tra SSL certificate (quan trọng với TiDB Cloud)
mysqli_options($conn, MYSQLI_OPT_SSL_VERIFY_SERVER_CERT, false);

$conn->real_connect($host, $username, $password, $dbname, $port);

if ($conn->connect_error) {
    error_log("DATABASE CONNECTION FAILED: " . $conn->connect_error);
    die("Lỗi kết nối database: " . $conn->connect_error);
}

$conn->set_charset("utf8mb4");

error_log("=== DATABASE CONNECTED SUCCESSFULLY to TiDB Cloud ===");
?>