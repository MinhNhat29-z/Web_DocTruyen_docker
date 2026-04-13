<?php
// Điền trực tiếp thông số từ Railway của Nhật vào đây
$host = "monorail.proxy.rlwy.net";
$user = "root";
$pass = "bLjDgkueBaQwQyolJIWjlWRmKVGOZvpP";
$db   = "railway";
$port = 43165;

// Kết nối
$conn = new mysqli($host, $user, $pass, $db, $port);

// Kiểm tra
if ($conn->connect_error) {
    die("Kết nối thất bại: " . $conn->connect_error);
}

$conn->set_charset("utf8mb4");
?>