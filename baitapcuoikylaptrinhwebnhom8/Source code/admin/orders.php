<?php
require_once "../auth_check.php";
check_admin(); // Chỉ admin mới được truy cập trang quản trị

require_once "../config/db.php";

function h($value)
{
    return htmlspecialchars($value ?? "", ENT_QUOTES, "UTF-8");
}

/* ===========================
   CẬP NHẬT TRẠNG THÁI
=========================== */

if (isset($_POST["update_status"])) {

    $id = (int)$_POST["id"];
    $status = $_POST["status"];

    $stmt = $pdo->prepare("
        UPDATE orders
        SET status = ?
        WHERE id = ?
    ");

    $stmt->execute([$status, $id]);

    header("Location: orders.php");
    exit;
}

/* ===========================
   DANH SÁCH ĐƠN HÀNG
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
")->fetchAll();
?>

<!DOCTYPE html>
<html lang="vi">

<head>

<meta charset="UTF-8">

<title>Quản lý đơn hàng</title>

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

            <a class="admin-menu-item active"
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
                Quản lý đơn hàng
            </div>

        </header>

        <main class="admin-main">

            <section class="admin-panel">

                <div class="admin-panel__header">

                    <h2 class="admin-panel__title">

                        Danh sách đơn hàng

                    </h2>

                </div>                <table class="data-table">

                    <thead>

                        <tr>

                            <th>ID</th>
                            <th>Khách hàng</th>
                            <th>Ngày đặt</th>
                            <th>Tổng tiền</th>
                            <th>Trạng thái</th>
                            <th>Thao tác</th>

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

                            <td>

                                <form method="post" class="d-flex gap-1">

                                    <input
                                        type="hidden"
                                        name="id"
                                        value="<?php echo $row["id"]; ?>">

                                    <select
                                        name="status"
                                        class="form-control">

                                        <option value="pending"
                                            <?php if($row["status"]=="pending") echo "selected"; ?>>
                                            Pending
                                        </option>

                                        <option value="processing"
                                            <?php if($row["status"]=="processing") echo "selected"; ?>>
                                            Processing
                                        </option>

                                        <option value="shipping"
                                            <?php if($row["status"]=="shipping") echo "selected"; ?>>
                                            Shipping
                                        </option>

                                        <option value="completed"
                                            <?php if($row["status"]=="completed") echo "selected"; ?>>
                                            Completed
                                        </option>

                                        <option value="cancelled"
                                            <?php if($row["status"]=="cancelled") echo "selected"; ?>>
                                            Cancelled
                                        </option>

                                    </select>

                                    <button
                                        type="submit"
                                        name="update_status"
                                        class="btn btn-primary btn-sm">

                                        Cập nhật

                                    </button>

                                </form>

                            </td>

                        </tr>

                        <?php } // endforeach ?>

                    <?php } else { ?>

                        <tr>

                            <td colspan="6" class="text-center">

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
