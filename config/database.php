<?php
$conn = pg_connect("
    host=dpg-d7ehgq28qa3s73aikb3g-a.singapore-postgres.render.com
    port=5432
    dbname=doc_truyentranh
    user=truyentranh
    password=tt9VZrgVob0WXRhBKhbGb0wxp1GdBV3w
");

if (!$conn) {
    die("Lỗi kết nối PostgreSQL");
}

echo "Kết nối thành công!";
?>