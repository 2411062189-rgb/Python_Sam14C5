
<?php
require_once 'config.php';

$errors = [];

$tieu_de = '';
$mo_ta = '';
$han_hoan_thanh = '';
$trang_thai = 'chua_lam';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    // Lấy dữ liệu từ form
    $tieu_de = trim($_POST['tieu_de'] ?? '');
    $mo_ta = trim($_POST['mo_ta'] ?? '');
    $han_hoan_thanh = $_POST['han_hoan_thanh'] ?? '';
    $trang_thai = $_POST['trang_thai'] ?? 'chua_lam';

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

    // Nếu không có lỗi thì lưu vào database
    if (empty($errors)) {

        $sql = "INSERT INTO tasks
                (tieu_de, mo_ta, han_hoan_thanh, trang_thai)
                VALUES (?, ?, ?, ?)";

        $stmt = $pdo->prepare($sql);

        $stmt->execute([
            $tieu_de,
            $mo_ta,
            $han_hoan_thanh,
            $trang_thai
        ]);

        header('Location: index.php?success=1');
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Thêm công việc</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">

    <h2>Thêm công việc mới</h2>

    <?php if (!empty($errors)): ?>
        <div class="error">
            <?php foreach ($errors as $error): ?>
                <p><?php echo htmlspecialchars($error); ?></p>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <form method="POST" action="">

        <label>Tiêu đề *</label>
        <input type="text" name="tieu_de"
            maxlength="150"
            value="<?php echo htmlspecialchars($tieu_de); ?>">

        <label>Mô tả</label>
        <textarea name="mo_ta"><?php
            echo htmlspecialchars($mo_ta);
        ?></textarea>

        <label>Hạn hoàn thành *</label>
        <input type="date" name="han_hoan_thanh"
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

        <button type="submit" class="btn-add">Lưu công việc</button>

        <a href="index.php">Hủy</a>

    </form>

</div>

</body>
</html>
