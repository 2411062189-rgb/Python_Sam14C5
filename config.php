
<?php

// Thông tin kết nối
$host = 'localhost';
$dbname = 'quanlicv';
$username = 'root';
$password = '';

// Tạo kết nối
try {
    $pdo = new PDO(
        "mysql:host=$host;dbname=$dbname;charset=utf8mb4",
        $username,
        $password
    );

    // Báo lỗi bằng exception
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

} catch (PDOException $e) {

    // Thông báo nếu kết nối thất bại
    die('Không thể kết nối cơ sở dữ liệu. Vui lòng kiểm tra lại cấu hình.');

}
