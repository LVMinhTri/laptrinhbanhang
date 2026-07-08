<?php
require_once "../auth_check.php";
check_admin(); // Chỉ admin mới được truy cập trang quản trị

require_once "../config/db.php";

function h($value)
{
    return htmlspecialchars($value ?? "", ENT_QUOTES, "UTF-8");
}

/* ===========================
   XÓA NGƯỜI DÙNG
=========================== */

if (isset($_GET["delete"])) {

    $id = (int) $_GET["delete"];

    $stmt = $pdo->prepare("DELETE FROM users WHERE id = ?");
    $stmt->execute([$id]);

    header("Location: users.php");
    exit;
}

/* ===========================
   CẬP NHẬT VAI TRÒ
=========================== */

if (isset($_POST["save"])) {

    $id = (int) $_POST["id"];
    $role = $_POST["role"];

    $stmt = $pdo->prepare("UPDATE users SET role=? WHERE id=?");
    $stmt->execute([$role, $id]);

    header("Location: users.php");
    exit;
}

/* ===========================
   DANH SÁCH USER
=========================== */

$users = $pdo->query("
SELECT *
FROM users
ORDER BY id DESC
")->fetchAll();
?>

<!DOCTYPE html>
<html lang="vi">

<head>

<meta charset="UTF-8">

<title>Quản lý người dùng</title>

<link rel="stylesheet" href="../assets/css/style.css">

</head>

<body>

<div class="admin-layout">

    <!-- Sidebar -->

    <aside class="admin-sidebar">

        <div class="admin-sidebar__logo">
            Admin<span>.</span>
        </div>

        <nav class="admin-sidebar__menu">

            <div class="admin-menu-label">
                Quản lý
            </div>

            <a class="admin-menu-item"
               href="dashboard.php">
                Dashboard
            </a>

            <a class="admin-menu-item"
               href="products.php">
                Sản phẩm
            </a>

            <a class="admin-menu-item"
               href="categories.php">
                Danh mục
            </a>

            <a class="admin-menu-item"
               href="orders.php">
                Đơn hàng
            </a>

            <a class="admin-menu-item active"
               href="users.php">
                Quản lý tài khoản
            </a>

            <div class="admin-menu-label" style="margin-top: 16px;">
                Khác
            </div>

            <a class="admin-menu-item"
               href="../index.php">
                ← Trở về trang chủ
            </a>

            <a class="admin-menu-item"
               href="../logout.php">
                Đăng xuất
            </a>

        </nav>

    </aside>

    <!-- Content -->

    <div class="admin-content">

        <header class="admin-topbar">

            <div class="admin-topbar__title">
                Danh sách người dùng
            </div>

        </header>

        <main class="admin-main">

            <section class="admin-panel">

                <table class="data-table">

                    <thead>

                        <tr>

                            <th>ID</th>
                            <th>Họ tên</th>
                            <th>Email</th>
                            <th>Vai trò</th>
                            <th>Ngày đăng ký</th>
                            <th>Thao tác</th>

                        </tr>

                    </thead>

                    <tbody>

                        <?php foreach ($users as $row) { ?>

                        <tr>

                            <td>#<?php echo $row["id"]; ?></td>

                            <td><?php echo h($row["full_name"]); ?></td>

                            <td><?php echo h($row["email"]); ?></td>

                            <td>

                                <form method="post">

                                    <input
                                        type="hidden"
                                        name="id"
                                        value="<?php echo $row["id"]; ?>">

                                    <select name="role">

                                        <option value="customer"
                                            <?php if($row["role"]=="customer") echo "selected"; ?>>
                                            Customer
                                        </option>

                                        <option value="admin"
                                            <?php if($row["role"]=="admin") echo "selected"; ?>>
                                            Admin
                                        </option>

                                    </select>

                                    <button
                                        type="submit"
                                        name="save"
                                        class="btn btn-primary btn-sm">

                                        Lưu

                                    </button>

                                </form>

                            </td>

                            <td>

                                <?php echo $row["created_at"]; ?>

                            </td>

                            <td>

                                <div class="table-actions">

                                    <a
                                        href="users.php?delete=<?php echo $row["id"]; ?>"
                                        class="btn btn-danger btn-sm"
                                        onclick="return confirm('Bạn có chắc muốn xóa người dùng này?')">

                                        Xóa

                                    </a>

                                </div>

                            </td>

                        </tr>

                        <?php } ?>

                    </tbody>

                </table>

            </section>

        </main>

    </div>

</div>

</body>
</html>
