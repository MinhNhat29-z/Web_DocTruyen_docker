<?php
// Kết nối với TiDB Cloud (MySQL compatible) trên Render
$host     = getenv('DB_HOST') ?: 'localhost';
$port     = getenv('DB_PORT') ?: '4000';
$dbname   = getenv('DB_DATABASE') ?: 'test';
$username = getenv('DB_USERNAME');
$password = getenv('DB_PASSWORD');

$conn = new mysqli($host, $username, $password, $dbname, $port);

// Fix SSL (rất quan trọng với TiDB Cloud)
mysqli_options($conn, MYSQLI_OPT_SSL_VERIFY_SERVER_CERT, false);

// Kiểm tra kết nối
if ($conn->connect_error) {
    die("Lỗi kết nối database: " . $conn->connect_error);
}

// Set charset
$conn->set_charset("utf8mb4");

// echo "Kết nối TiDB Cloud thành công!";  // Tạm comment dòng này

// Để debug sau này nếu cần
// error_log("Database connected successfully");
?>