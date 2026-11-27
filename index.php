<?php
require_once 'config.php';

// Lấy danh sách công việc
$stmt = $pdo->query("SELECT * FROM tasks ORDER BY han_hoan_thanh ASC");
$tasks = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Chuyển trạng thái sang tiếng Việt
function trangThai($status) {
    if ($status == 'chua_lam') {
        return 'Chưa làm';
    } elseif ($status == 'dang_lam') {
        return 'Đang làm';
    } else {
        return 'Hoàn thành';
    }
}

$today = date('Y-m-d');
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Quản lý công việc</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .qua-han {
            color: red;
            font-weight: bold;
        }
        .delete-form {
            display: inline;
        }
        .delete-btn {
            background: none;
            border: none;
            color: inherit;
            text-decoration: underline;
            cursor: pointer;
            padding: 0;
            font: inherit;
        }
    </style>
</head>
<body>

<div class="container">

    <h2>Quản lý công việc</h2>
    <?php if (isset($_GET['success'])): ?>
        <p style="background:#dcfce7;color:green;padding:12px;">
            Thêm công việc thành công!
        </p>
    <?php endif; ?>
    <?php if (isset($_GET['updated'])): ?>
        <p style="background:#dcfce7;color:green;padding:12px;">
            Cập nhật công việc thành công!
        </p>
    <?php endif; ?>
    <?php if (isset($_GET['deleted'])): ?>
        <p style="background:#dcfce7;color:green;padding:12px;">
            Xóa công việc thành công!
        </p>
    <?php endif; ?>

    <a href="add.php" class="btn-add">+ Thêm công việc</a>

    <table>
        <tr>
            <th>STT</th>
            <th>Tiêu đề</th>
            <th>Hạn hoàn thành</th>
            <th>Trạng thái</th>
            <th>Thao tác</th>
        </tr>

        <?php if (count($tasks) > 0): ?>

            <?php foreach ($tasks as $index => $task): ?>
                <?php
                // Quá hạn nếu chưa hoàn thành và hạn hoàn thành nhỏ hơn ngày hiện tại
                $isOverdue = ($task['trang_thai'] !== 'hoan_thanh') && ($task['han_hoan_thanh'] < $today);
                $overdueClass = $isOverdue ? 'qua-han' : '';
                ?>

            <tr>
                <td><?php echo $index + 1; ?></td>

                <td class="<?php echo $overdueClass; ?>">
                    <?php echo htmlspecialchars($task['tieu_de']); ?>
                </td>

                <td class="<?php echo $overdueClass; ?>">
                    <?php echo date('d/m/Y', strtotime($task['han_hoan_thanh'])); ?>
                </td>

                <td class="<?php echo $overdueClass; ?>">
                    <?php echo trangThai($task['trang_thai']); ?>
                </td>

                <td>
                    <a href="edit.php?id=<?php echo (int)$task['id']; ?>">Sửa</a>
                    |
                    <form method="POST" action="delete.php" class="delete-form"
                          onsubmit="return confirm('Bạn có chắc chắn muốn xóa công việc này không?');">
                        <input type="hidden" name="id" value="<?php echo (int)$task['id']; ?>">
                        <button type="submit" class="delete-btn">Xóa</button>
                    </form>
                </td>
            </tr>

            <?php endforeach; ?>

        <?php else: ?>

            <tr>
                <td colspan="5">Chưa có công việc nào</td>
            </tr>

        <?php endif; ?>

    </table>

</div>

</body>
</html>
