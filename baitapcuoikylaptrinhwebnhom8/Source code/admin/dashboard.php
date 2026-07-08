<?php
require_once "../auth_check.php";
check_admin(); // Chỉ admin mới được truy cập trang quản trị

require_once "../config/db.php";

function h($value)
{
    return htmlspecialchars($value ?? "", ENT_QUOTES, "UTF-8");
}

/* ===========================
   THỐNG KÊ
=========================== */

$totalOrders = (int)$pdo->query("SELECT COUNT(*) AS total FROM orders")->fetch()["total"];

$totalRevenue = $pdo->query("
    SELECT SUM(total_amount) AS revenue
    FROM orders
    WHERE status='completed'
")->fetch()["revenue"] ?? 0;

$totalUsers = (int)$pdo->query("
    SELECT COUNT(*) AS total
    FROM users
    WHERE role='customer'
")->fetch()["total"];

/* ===========================
   5 ĐƠN HÀNG MỚI NHẤT
=========================== */

$orders = $pdo->query("
SELECT
    orders.id,
    users.full_name,
    orders.order_date,
    orders.total_amount,
    orders.status
FROM orders
INNER JOIN users
ON orders.user_id = users.id
ORDER BY orders.id DESC
LIMIT 5
")->fetchAll();
?>

<!DOCTYPE html>
<html lang="vi">

<head>

    <meta charset="UTF-8">

    <title>Dashboard Admin</title>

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

            <a class="admin-menu-item active"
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

            <a class="admin-menu-item"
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
                Dashboard
            </div>

        </header>

        <main class="admin-main">

            <section class="admin-panel">

                <div class="admin-panel__header">

                    <h2 class="admin-panel__title">
                        Tổng quan hệ thống
                    </h2>

                </div>

                <div class="stats-grid">

                    <div class="stat-card stat-card--blue">

                        <div class="stat-card__label">
                            Tổng đơn hàng
                        </div>

                        <div class="stat-card__value">
                            <?= number_format($totalOrders) ?>
                        </div>

                        <div class="stat-card__sub">
                            Tất cả đơn hàng
                        </div>

                    </div>

                    <div class="stat-card stat-card--green">

                        <div class="stat-card__label">
                            Doanh thu
                        </div>

                        <div class="stat-card__value">
                            <?= number_format($totalRevenue,0,",",".") ?> ₫
                        </div>

                        <div class="stat-card__sub">
                            Đơn hoàn thành
                        </div>

                    </div>

                    <div class="stat-card stat-card--purple">

                        <div class="stat-card__label">
                            Khách hàng
                        </div>

                        <div class="stat-card__value">
                            <?= number_format($totalUsers) ?>
                        </div>

                        <div class="stat-card__sub">
                            Thành viên
                        </div>

                    </div>

                </div>

            </section>
                        <section class="admin-panel">

                <div class="admin-panel__header">

                    <h2 class="admin-panel__title">
                        5 đơn hàng mới nhất
                    </h2>

                </div>

                <table class="data-table">

                    <thead>

                        <tr>

                            <th>ID</th>

                            <th>Khách hàng</th>

                            <th>Ngày đặt</th>

                            <th>Tổng tiền</th>

                            <th>Trạng thái</th>

                        </tr>

                    </thead>

                    <tbody>

                    <?php if (count($orders) > 0) { ?>

                        <?php foreach ($orders as $row) { ?>

                        <tr>

                            <td>
                                #<?php echo $row["id"]; ?>
                            </td>

                            <td>
                                <?php echo h($row["full_name"]); ?>
                            </td>

                            <td>
                                <?php echo $row["order_date"]; ?>
                            </td>

                            <td>
                                <?php echo number_format($row["total_amount"],0,",","."); ?> ₫
                            </td>

                            <td>

                                <span class="badge badge-<?php echo $row["status"]; ?>">

                                    <?php echo ucfirst($row["status"]); ?>

                                </span>

                            </td>

                        </tr>

                        <?php } // endforeach ?>

                    <?php } else { ?>

                        <tr>

                            <td colspan="5" class="text-center">

                                Chưa có đơn hàng nào.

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
