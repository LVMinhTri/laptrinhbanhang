<?php
require_once "../auth_check.php";
check_admin(); // Chỉ admin mới được truy cập trang quản trị

require_once "../config/db.php";

function h($value)
{
    return htmlspecialchars($value ?? "", ENT_QUOTES, "UTF-8");
}

/* ===========================
   XÓA DANH MỤC
=========================== */

if (isset($_GET["delete"])) {

    $id = (int) $_GET["delete"];

    $stmt = $pdo->prepare("
        DELETE FROM categories
        WHERE id = ?
    ");

    $stmt->execute([$id]);

    header("Location: categories.php");
    exit;
}

/* ===========================
   THÊM / CẬP NHẬT
=========================== */

if (isset($_POST["save"])) {

    $id = (int) ($_POST["id"] ?? 0);

    $category_name = trim($_POST["category_name"]);
    $description = trim($_POST["description"]);

    if ($id > 0) {

        $stmt = $pdo->prepare("
            UPDATE categories
            SET category_name = ?, description = ?
            WHERE id = ?
        ");

        $stmt->execute([
            $category_name,
            $description,
            $id
        ]);

    } else {

        $stmt = $pdo->prepare("
            INSERT INTO categories
            (
                category_name,
                description
            )
            VALUES
            (
                ?,
                ?
            )
        ");

        $stmt->execute([
            $category_name,
            $description
        ]);
    }

    header("Location: categories.php");
    exit;
}

/* ===========================
   LẤY DỮ LIỆU SỬA
=========================== */

$edit = null;

if (isset($_GET["edit"])) {

    $id = (int) $_GET["edit"];

    $stmt = $pdo->prepare("
        SELECT *
        FROM categories
        WHERE id = ?
    ");

    $stmt->execute([$id]);

    $edit = $stmt->fetch();
}

/* ===========================
   DANH SÁCH DANH MỤC
=========================== */

$categories = $pdo->query("
    SELECT *
    FROM categories
    ORDER BY id DESC
")->fetchAll();
?>

<!DOCTYPE html>
<html lang="vi">

<head>

    <meta charset="UTF-8">

    <title>Quản lý danh mục</title>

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

            <a href="dashboard.php"
               class="admin-menu-item <?= basename($_SERVER['PHP_SELF'])=='dashboard.php'?'active':''; ?>">
                Dashboard
            </a>

            <a href="products.php"
               class="admin-menu-item <?= basename($_SERVER['PHP_SELF'])=='products.php'?'active':''; ?>">
                Sản phẩm
            </a>

            <a href="categories.php"
               class="admin-menu-item <?= basename($_SERVER['PHP_SELF'])=='categories.php'?'active':''; ?>">
                Danh mục
            </a>

            <a href="orders.php"
               class="admin-menu-item <?= basename($_SERVER['PHP_SELF'])=='orders.php'?'active':''; ?>">
                Đơn hàng
            </a>

            <a href="users.php"
               class="admin-menu-item <?= basename($_SERVER['PHP_SELF'])=='users.php'?'active':''; ?>">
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
                Quản lý danh mục
            </div>

        </header>

        <main class="admin-main">

            <section class="admin-panel">

                <div class="admin-panel__header">

                    <h2 class="admin-panel__title">

                        <?= $edit ? "Sửa danh mục" : "Thêm danh mục"; ?>

                    </h2>

                </div>

                <form method="post">

                    <input
                        type="hidden"
                        name="id"
                        value="<?= h($edit["id"] ?? "") ?>">

                    <div class="form-group">

                        <label>
                            Tên danh mục
                        </label>

                        <input
                            type="text"
                            name="category_name"
                            required
                            value="<?= h($edit["category_name"] ?? "") ?>">

                    </div>

                    <div class="form-group">

                        <label>
                            Mô tả
                        </label>

                        <textarea
                            name="description"
                            rows="4"><?= h($edit["description"] ?? "") ?></textarea>

                    </div>                    <button
                        type="submit"
                        name="save"
                        class="btn btn-primary">

                        <?= $edit ? "Cập nhật" : "Thêm danh mục"; ?>

                    </button>

                    <?php if ($edit) { ?>

                        <a
                            href="categories.php"
                            class="btn btn-secondary">

                            Hủy

                        </a>

                    <?php } ?>

                </form>

            </section>

            <!-- Danh sách danh mục -->

            <section class="admin-panel">

                <div class="admin-panel__header">

                    <h2 class="admin-panel__title">

                        Danh sách danh mục

                    </h2>

                </div>

                <table class="data-table">

                    <thead>

                        <tr>

                            <th>ID</th>

                            <th>Tên danh mục</th>

                            <th>Mô tả</th>

                            <th>Ngày tạo</th>

                            <th>Thao tác</th>

                        </tr>

                    </thead>

                    <tbody>

                    <?php foreach ($categories as $row) { ?>

                        <tr>

                            <td><?= $row["id"] ?></td>

                            <td><?= h($row["category_name"]) ?></td>

                            <td><?= h($row["description"]) ?></td>

                            <td><?= $row["created_at"] ?></td>

                            <td>

                                <div class="table-actions">

                                    <a
                                        href="categories.php?edit=<?= $row["id"] ?>"
                                        class="btn btn-secondary btn-sm">

                                        Sửa

                                    </a>

                                    <a
                                        href="categories.php?delete=<?= $row["id"] ?>"
                                        class="btn btn-danger btn-sm"
                                        onclick="return confirm('Bạn có chắc muốn xóa danh mục này?')">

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
