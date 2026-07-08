<?php
require_once 'config/db.php';
require_once 'header.php';

// Lấy từ khóa tìm kiếm từ thanh địa chỉ (GET)
$keyword = isset($_GET['keyword']) ? trim($_GET['keyword']) : '';

$products = [];
if (!empty($keyword)) {
    // Tìm kiếm sản phẩm theo tên hoặc mô tả có chứa từ khóa và đang active
    $stmt = $pdo->prepare("SELECT p.*, c.category_name 
                           FROM products p 
                           LEFT JOIN categories c ON p.category_id = c.id 
                           WHERE (p.product_name LIKE ? OR p.description LIKE ?) AND p.status = 'active'
                           ORDER BY p.id DESC");
    $search_param = "%" . $keyword . "%";
    $stmt->execute([$search_param, $search_param]);
    $products = $stmt->fetchAll();
}
?>

<main class="container mt-4 mb-4">
    <div class="section-header">
        <div>
            <h2 class="section-title">Kết quả tìm kiếm</h2>
            <p class="section-subtitle">Tìm thấy <?php echo count($products); ?> sản phẩm cho từ khóa: "<strong style="color: var(--clr-accent);"><?php echo htmlspecialchars($keyword); ?></strong>"</p>
        </div>
    </div>

    <div class="product-grid mb-4">
        <?php if (count($products) > 0): ?>
            <?php foreach ($products as $prod): ?>
                <div class="product-card">
                    <img class="product-card__img" src="assets/images/<?php echo htmlspecialchars($prod['image']); ?>" alt="<?php echo htmlspecialchars($prod['product_name']); ?>">
                    <div class="product-card__body">
                        <div class="product-card__category"><?php echo htmlspecialchars($prod['category_name'] ?? 'Chưa phân loại'); ?></div>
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
                <div class="empty-state__icon">🔍</div>
                <div class="empty-state__title">Không tìm thấy sản phẩm phù hợp</div>
                <p>Vui lòng thử lại với một từ khóa khác hoặc quay lại trang chủ.</p>
                <a href="index.php" class="btn btn-secondary mt-3">Quay lại trang chủ</a>
            </div>
        <?php endif; ?>
    </div>
</main>

<?php require_once 'footer.php'; ?>