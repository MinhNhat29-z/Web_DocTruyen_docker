<?php
// Lấy từ biến môi trường Render
$host     = getenv('DB_HOST');
$port     = getenv('DB_PORT') ?: '4000';
$dbname   = getenv('DB_DATABASE') ?: 'test';
$username = getenv('DB_USERNAME');
$password = getenv('DB_PASSWORD');

$dsn = "mysql:host={$host};port={$port};dbname={$dbname};charset=utf8mb4";

$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::MYSQL_ATTR_SSL_CA      => '/etc/ssl/certs/ca-certificates.crt',   // Dùng CA có sẵn trên Render
    PDO::MYSQL_ATTR_SSL_VERIFY_SERVER_CERT => false   // Quan trọng: tắt verify để tránh lỗi SSL
];

try {
    $pdo = new PDO($dsn, $username, $password, $options);
    // echo "✅ Kết nối TiDB Cloud thành công!";
} catch (PDOException $e) {
    die("❌ Lỗi kết nối database: " . $e->getMessage());
}
?>