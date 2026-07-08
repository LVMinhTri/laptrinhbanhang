<?php
require_once 'config/db.php';
require_once 'header.php';

$category_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

// 1. Lấy thông tin danh mục hiện tại
$stmt_current_cat = $pdo->prepare("SELECT * FROM categories WHERE id = ?");
$stmt_current_cat->execute([$category_id]);
$current_category = $stmt_current_cat->fetch();

if (!$current_category) {
    echo "<div class='container mt-4'><div class='alert alert-danger'>Danh mục không tồn tại!</div></div>";
    require_once 'footer.php';
    exit;
}

// 2. Lấy toàn bộ danh sách danh mục để đổ ra các Pills thanh chọn nhanh
$categories = $pdo->query("SELECT * FROM categories ORDER BY id ASC")->fetchAll();

// 3. Lấy sản phẩm thuộc danh mục này
$stmt_products = $pdo->prepare("SELECT p.*, c.category_name 
                               FROM products p 
                               LEFT JOIN categories c ON p.category_id = c.id 
                               WHERE p.category_id = ? AND p.status = 'active' 
                               ORDER BY p.id DESC");
$stmt_products->execute([$category_id]);
$products = $stmt_products->fetchAll();
?>

<main class="container mt-4 mb-4">
    <div class="category-pills">
        <span class="category-pill" onclick="location.href='index.php'">Tất cả</span>
        <?php foreach ($categories as $cat): ?>
            <span class="category-pill <?php echo ($cat['id'] == $category_id) ? 'active' : ''; ?>" onclick="location.href='category.php?id=<?php echo $cat['id']; ?>'">
                <?php echo htmlspecialchars($cat['category_name']); ?>
            </span>
        <?php endforeach; ?>
    </div>

    <div class="section-header">
        <div>
            <h2 class="section-title"><?php echo htmlspecialchars($current_category['category_name']); ?></h2>
            <p class="section-subtitle"><?php echo htmlspecialchars($current_category['description']); ?></p>
        </div>
    </div>

    <div class="product-grid mb-4">
        <?php if (count($products) > 0): ?>
            <?php foreach ($products as $prod): ?>
                <div class="product-card">
                    <img class="product-card__img" src="assets/images/<?php echo htmlspecialchars($prod['image']); ?>" alt="<?php echo htmlspecialchars($prod['product_name']); ?>">
                    <div class="product-card__body">
                        <div class="product-card__category"><?php echo htmlspecialchars($prod['category_name']); ?></div>
                        <h3 class="product-card__name"><?php echo htmlspecialchars($prod['product_name']); ?></h3>
                        <div class="product-card__price"><?php echo number_format($prod['price'], 0, ',', '.'); ?> VNĐ</div>
                    </div>
                    <div class="product-card__footer">
                        <a href="product_detail.php?id=<?php echo $prod['id']; ?>" class="btn btn-secondary btn-sm btn-block">Xem chi tiết</a>
                        <a href="add_to_cart.php?id=<?php echo $prod['id']; ?>" class="btn btn-primary btn-sm">🛒</a>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="empty-state w-full">
                <div class="empty-state__icon">📦</div>
                <div class="empty-state__title">Chưa có sản phẩm</div>
                <p>Danh mục này hiện chưa được đăng bán sản phẩm nào.</p>
            </div>
        <?php endif; ?>
    </div>
</main>

<?php require_once 'footer.php'; ?>