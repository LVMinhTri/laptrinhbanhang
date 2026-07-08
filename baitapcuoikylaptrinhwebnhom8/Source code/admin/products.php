<?php
require_once "../auth_check.php";
check_admin(); // Chỉ admin mới được truy cập trang quản trị

require_once "../config/db.php";

function h($value)
{
    return htmlspecialchars($value ?? "", ENT_QUOTES, "UTF-8");
}

/* ===========================
   XÓA SẢN PHẨM
=========================== */

if (isset($_GET["delete"])) {

    $id = (int) $_GET["delete"];

    $stmt = $pdo->prepare("
        DELETE FROM products
        WHERE id = ?
    ");

    $stmt->execute([$id]);

    header("Location: products.php");
    exit;
}

/* ===========================
   THÊM / CẬP NHẬT
=========================== */

$error = '';

if (isset($_POST["save"])) {

    $id = (int) ($_POST["id"] ?? 0);

    $category_id = (int) $_POST["category_id"];
    $product_name = trim($_POST["product_name"]);
    $description = trim($_POST["description"]);
    $price = (float) $_POST["price"];
    $stock_quantity = (int) $_POST["stock_quantity"];
    $status = $_POST["status"];

    // Mặc định giữ nguyên ảnh cũ (khi sửa sản phẩm mà không chọn ảnh mới)
    $image = trim($_POST["current_image"] ?? "");

    // Nếu admin có chọn file ảnh để tải lên -> lưu file thật vào assets/images/
    if (!empty($_FILES["image_file"]["name"]) && $_FILES["image_file"]["error"] === UPLOAD_ERR_OK) {

        $allowed_ext = ["jpg", "jpeg", "png", "webp", "gif"];
        $original_name = $_FILES["image_file"]["name"];
        $ext = strtolower(pathinfo($original_name, PATHINFO_EXTENSION));

        if (!in_array($ext, $allowed_ext, true)) {
            $error = "Định dạng ảnh không hợp lệ. Chỉ chấp nhận: " . implode(", ", $allowed_ext);
        } elseif ($_FILES["image_file"]["size"] > 5 * 1024 * 1024) {
            $error = "Ảnh quá lớn, vui lòng chọn ảnh dưới 5MB.";
        } else {
            // Đặt tên file mới duy nhất để tránh trùng / ghi đè ảnh khác
            $base_name = pathinfo($original_name, PATHINFO_FILENAME);
            $safe_name = preg_replace('/[^a-z0-9_-]/', '', strtolower(str_replace(' ', '_', $base_name)));
            if ($safe_name === '') {
                $safe_name = 'product';
            }
            $new_filename = $safe_name . '_' . uniqid() . '.' . $ext;

            $upload_dir  = __DIR__ . '/../assets/images/';
            $upload_path = $upload_dir . $new_filename;

            if (!is_dir($upload_dir) || !is_writable($upload_dir)) {
                $error = "Thư mục assets/images/ không tồn tại hoặc không có quyền ghi trên server.";
            } elseif (move_uploaded_file($_FILES["image_file"]["tmp_name"], $upload_path)) {
                $image = $new_filename;
            } else {
                $error = "Tải ảnh lên thất bại, vui lòng thử lại.";
            }
        }
    }

    if ($error === '') {

        if ($id > 0) {

            $stmt = $pdo->prepare("
                UPDATE products
                SET category_id=?,
                    product_name=?,
                    description=?,
                    price=?,
                    stock_quantity=?,
                    image=?,
                    status=?
                WHERE id=?
            ");

            $stmt->execute([
                $category_id,
                $product_name,
                $description,
                $price,
                $stock_quantity,
                $image,
                $status,
                $id
            ]);

        } else {

            $stmt = $pdo->prepare("
                INSERT INTO products
                (
                    category_id,
                    product_name,
                    description,
                    price,
                    stock_quantity,
                    image,
                    status
                )
                VALUES
                (
                    ?,?,?,?,?,?,?
                )
            ");

            $stmt->execute([
                $category_id,
                $product_name,
                $description,
                $price,
                $stock_quantity,
                $image,
                $status
            ]);
        }

        header("Location: products.php");
        exit;
    }
    // Nếu có lỗi ($error != ''), không redirect - để hiện lỗi và giữ lại dữ liệu vừa nhập bên dưới
    $edit_error_data = [
        "id" => $id,
        "category_id" => $category_id,
        "product_name" => $product_name,
        "description" => $description,
        "price" => $price,
        "stock_quantity" => $stock_quantity,
        "image" => $image,
        "status" => $status,
    ];
}

/* ===========================
   LẤY DỮ LIỆU SỬA
=========================== */

$edit = null;

if (!empty($edit_error_data)) {
    // Vừa submit form nhưng bị lỗi -> hiển thị lại đúng dữ liệu vừa nhập
    $edit = $edit_error_data;
} elseif (isset($_GET["edit"])) {

    $id = (int) $_GET["edit"];

    $stmt = $pdo->prepare("
        SELECT *
        FROM products
        WHERE id = ?
    ");

    $stmt->execute([$id]);

    $edit = $stmt->fetch();
}

/* ===========================
   DANH MỤC
=========================== */

$categories = $pdo->query("
    SELECT *
    FROM categories
    ORDER BY category_name ASC
")->fetchAll();

/* ===========================
   DANH SÁCH SẢN PHẨM
=========================== */

$products = $pdo->query("
SELECT
    p.*,
    c.category_name
FROM products p
LEFT JOIN categories c
ON p.category_id = c.id
ORDER BY p.id DESC
")->fetchAll();
?>

<!DOCTYPE html>
<html lang="vi">

<head>

<meta charset="UTF-8">

<title>Quản lý sản phẩm</title>

<link rel="stylesheet" href="../assets/css/style.css">

</head>

<body>

<div class="admin-layout">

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

<div class="admin-content">

<header class="admin-topbar">

    <div class="admin-topbar__title">
        Quản lý sản phẩm
    </div>

</header>

<main class="admin-main">

<section class="admin-panel">

<div class="admin-panel__header">

<h2 class="admin-panel__title">

<?= $edit ? "Sửa sản phẩm" : "Thêm sản phẩm"; ?>

</h2>

</div>

<?php if (!empty($error)): ?>
<div class="alert alert-danger" style="margin: 0 20px 16px;"><?= h($error) ?></div>
<?php endif; ?>

<form method="post" enctype="multipart/form-data">

<input
type="hidden"
name="id"
value="<?= h($edit["id"] ?? "") ?>">

<!-- tiếp đến phần nhập Tên sản phẩm, Danh mục, Mô tả, Giá... --><div class="form-group">

    <label>Tên sản phẩm</label>

    <input
        type="text"
        name="product_name"
        required
        value="<?= h($edit["product_name"] ?? "") ?>">

</div>

<div class="form-group">

    <label>Danh mục</label>

    <select name="category_id" required>

        <option value="">-- Chọn danh mục --</option>

        <?php foreach ($categories as $cat) { ?>

            <option
                value="<?= $cat["id"] ?>"
                <?= (($edit["category_id"] ?? "") == $cat["id"]) ? "selected" : "" ?>>

                <?= h($cat["category_name"]) ?>

            </option>

        <?php } ?>

    </select>

</div>

<div class="form-group">

    <label>Mô tả</label>

    <textarea
        name="description"
        rows="4"><?= h($edit["description"] ?? "") ?></textarea>

</div>

<div class="form-group">

    <label>Giá</label>

    <input
        type="number"
        name="price"
        min="0"
        required
        value="<?= h($edit["price"] ?? "") ?>">

</div>

<div class="form-group">

    <label>Số lượng tồn kho</label>

    <input
        type="number"
        name="stock_quantity"
        min="0"
        required
        value="<?= h($edit["stock_quantity"] ?? "") ?>">

</div>

<div class="form-group">

    <label>Ảnh sản phẩm</label>

    <?php if (!empty($edit["image"])): ?>
        <div style="margin-bottom: 10px;">
            <img src="../assets/images/<?= h($edit["image"]) ?>"
                 alt="Ảnh hiện tại"
                 style="width: 90px; height: 90px; object-fit: cover; border-radius: 6px; border: 1px solid #ddd;"
                 onerror="this.style.display='none'">
            <div style="font-size: 0.8rem; color: #888; margin-top: 4px;">Ảnh hiện tại (chọn ảnh mới bên dưới nếu muốn thay)</div>
        </div>
    <?php endif; ?>

    <input
        type="hidden"
        name="current_image"
        value="<?= h($edit["image"] ?? "") ?>">

    <input
        type="file"
        name="image_file"
        accept=".jpg,.jpeg,.png,.webp,.gif">

    <div style="font-size: 0.8rem; color: #888; margin-top: 4px;">Chấp nhận JPG, PNG, WEBP, GIF - tối đa 5MB. Bỏ trống nếu không đổi ảnh.</div>

</div>

<div class="form-group">

    <label>Trạng thái</label>

    <select name="status">

        <option
            value="active"
            <?= (($edit["status"] ?? "") == "active") ? "selected" : "" ?>>
            Hiển thị
        </option>

        <option
            value="hidden"
            <?= (($edit["status"] ?? "") == "hidden") ? "selected" : "" ?>>
            Ẩn
        </option>

    </select>

</div>

<button
    type="submit"
    name="save"
    class="btn btn-primary">

    <?= $edit ? "Cập nhật" : "Thêm sản phẩm"; ?>

</button>

<?php if ($edit) { ?>

<a
    href="products.php"
    class="btn btn-secondary">

    Hủy

</a>

<?php } ?>

</form>

</section>

<section class="admin-panel">

<div class="admin-panel__header">

<h2 class="admin-panel__title">

Danh sách sản phẩm

</h2>

</div>

<table class="data-table">

<thead>

<tr>

<th>ID</th>

<th>Ảnh</th>

<th>Tên sản phẩm</th>

<th>Danh mục</th>

<th>Giá</th>

<th>Tồn kho</th>

<th>Trạng thái</th>

<th>Thao tác</th>

</tr>

</thead>

<tbody>

<?php foreach ($products as $row) { ?>

<tr>

<td><?= $row["id"] ?></td>

<td>
    <img src="../assets/images/<?= h($row["image"]) ?>"
         alt=""
         style="width: 44px; height: 44px; object-fit: cover; border-radius: 4px; border: 1px solid #ddd;"
         onerror="this.src='https://via.placeholder.com/44?text=%3F'">
</td>

<td><?= h($row["product_name"]) ?></td>

<td><?= h($row["category_name"]) ?></td>

<td><?= number_format($row["price"]) ?>đ</td>

<td><?= $row["stock_quantity"] ?></td>

<td>

<?= $row["status"] == "active" ? "Hiển thị" : "Ẩn" ?>

</td>

<td>

<div class="table-actions">

<a
class="btn btn-secondary btn-sm"
href="products.php?edit=<?= $row["id"] ?>">

Sửa

</a>

<a
class="btn btn-danger btn-sm"
href="products.php?delete=<?= $row["id"] ?>"
onclick="return confirm('Xóa sản phẩm này?')">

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
