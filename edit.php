
<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
require_once 'config.php';

// Lấy ID từ URL
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$id || $id <= 0) {
    die('ID công việc không hợp lệ.');
}

// Lấy thông tin công việc hiện tại
$stmt = $pdo->prepare("SELECT * FROM tasks WHERE id = ?");
$stmt->execute([$id]);

$task = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$task) {
    die('Không tìm thấy công việc.');
}

// Khởi tạo dữ liệu
$errors = [];

$tieu_de = $task['tieu_de'];
$mo_ta = $task['mo_ta'];
$han_hoan_thanh = $task['han_hoan_thanh'];
$trang_thai = $task['trang_thai'];

// Khi người dùng nhấn nút cập nhật
if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $tieu_de = trim($_POST['tieu_de'] ?? '');
    $mo_ta = trim($_POST['mo_ta'] ?? '');
    $han_hoan_thanh = $_POST['han_hoan_thanh'] ?? '';
    $trang_thai = $_POST['trang_thai'] ?? '';

    // Kiểm tra tiêu đề
    if ($tieu_de == '') {
        $errors[] = 'Tiêu đề không được để trống.';
    } elseif (mb_strlen($tieu_de, 'UTF-8') > 150) {
        $errors[] = 'Tiêu đề không được vượt quá 150 ký tự.';
    }

    // Kiểm tra ngày
    $date = DateTime::createFromFormat('!Y-m-d', $han_hoan_thanh);
    $validDate = $date && $date->format('Y-m-d') === $han_hoan_thanh;

    if (!$validDate) {
        $errors[] = 'Hạn hoàn thành không hợp lệ.';
    } elseif ($han_hoan_thanh < date('Y-m-d')) {
        $errors[] = 'Hạn hoàn thành không được nhỏ hơn ngày hiện tại.';
    }

    // Kiểm tra trạng thái
    $validStatuses = ['chua_lam', 'dang_lam', 'hoan_thanh'];

    if (!in_array($trang_thai, $validStatuses, true)) {
        $errors[] = 'Trạng thái không hợp lệ.';
    }

    // Nếu dữ liệu hợp lệ thì cập nhật
    if (empty($errors)) {

        $sql = "UPDATE tasks
                SET tieu_de = ?,
                    mo_ta = ?,
                    han_hoan_thanh = ?,
                    trang_thai = ?
                WHERE id = ?";

        $stmt = $pdo->prepare($sql);

        $stmt->execute([
            $tieu_de,
            $mo_ta,
            $han_hoan_thanh,
            $trang_thai,
            $id
        ]);

        header('Location: index.php?updated=1');
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Sửa công việc</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">

    <h2>Sửa công việc</h2>

    <?php if (!empty($errors)): ?>
        <div class="error">
            <?php foreach ($errors as $error): ?>
                <p><?php echo htmlspecialchars($error); ?></p>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <form method="POST">

        <label>Tiêu đề *</label>
        <input type="text"
               name="tieu_de"
               maxlength="150"
               value="<?php echo htmlspecialchars($tieu_de); ?>">

        <label>Mô tả</label>
        <textarea name="mo_ta"><?php
            echo htmlspecialchars($mo_ta);
        ?></textarea>

        <label>Hạn hoàn thành *</label>
        <input type="date"
               name="han_hoan_thanh"
               value="<?php echo htmlspecialchars($han_hoan_thanh); ?>">

        <label>Trạng thái</label>
        <select name="trang_thai">

            <option value="chua_lam"
                <?php if ($trang_thai == 'chua_lam') echo 'selected'; ?>>
                Chưa làm
            </option>

            <option value="dang_lam"
                <?php if ($trang_thai == 'dang_lam') echo 'selected'; ?>>
                Đang làm
            </option>

            <option value="hoan_thanh"
                <?php if ($trang_thai == 'hoan_thanh') echo 'selected'; ?>>
                Hoàn thành
            </option>

        </select>

        <button type="submit" class="btn-add">
            Cập nhật công việc
        </button>

        <a href="index.php">Hủy</a>

    </form>

</div>

</body>
</html>
