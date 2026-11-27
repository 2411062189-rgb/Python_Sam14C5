
<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
require_once 'config.php';

// Lấy ID từ URL
$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);

// Kiểm tra ID
if (!$id || $id <= 0) {
    die('ID công việc không hợp lệ.');
}

// Kiểm tra công việc có tồn tại không
$stmt = $pdo->prepare("SELECT id FROM tasks WHERE id = ?");
$stmt->execute([$id]);

$task = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$task) {
    die('Không tìm thấy công việc cần xóa.');
}

// Thực hiện xóa
$stmt = $pdo->prepare("DELETE FROM tasks WHERE id = ?");
$stmt->execute([$id]);

// Quay về danh sách
header('Location: index.php?deleted=1');
exit;
?>
