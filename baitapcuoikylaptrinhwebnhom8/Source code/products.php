<?php
require_once 'config/db.php';
require_once 'header.php';

$category_id = isset($_GET['category_id']) ? intval($_GET['category_id']) : 0;

$stmt_categories = $pdo->query("SELECT * FROM categories ORDER BY id ASC");
$categories = $stmt_categories->fetchAll();

if ($category_id > 0) {
    $stmt_products = $pdo->prepare("SELECT p.*, c.category_name 
                                    FROM products p 
                                    LEFT JOIN categories c ON p.category_id = c.id 
                                    WHERE p.category_id = ? AND p.status = 'active' 
                                    ORDER BY p.id DESC");
    $stmt_products->execute([$category_id]);
} else {
    $stmt_products = $pdo->query("SELECT p.*, c.category_name 
                                  FROM products p 
                                  LEFT JOIN categories c ON p.category_id = c.id 
                                  WHERE p.status = 'active' 
                                  ORDER BY p.id DESC");
}
$products = $stmt_products->fetchAll();
?>

<main class="container mt-4 mb-4">
    <div class="category-pills">
        <a href="products.php" class="category-pill <?php echo ($category_id == 0) ? 'active' : ''; ?>">Tất cả</a>
        <?php foreach ($categories as $cat): ?>
            <a href="products.php?category_id=<?php echo $cat['id']; ?>" 
               class="category-pill <?php echo ($cat['id'] == $category_id) ? 'active' : ''; ?>">
                <?php echo htmlspecialchars($cat['category_name']); ?>
            </a>
        <?php endforeach; ?>
    </div>

    <div class="section-header">
        <div>
            <h2 class="section-title"><?php echo ($category_id > 0) ? "Sản phẩm theo danh mục" : "Tất Cả Sản Phẩm"; ?></h2>
            <p class="section-subtitle">Đang hiển thị <?php echo count($products); ?> sản phẩm</p>
        </div>
    </div>

    <div class="product-grid mb-4">
        <?php if (count($products) > 0): ?>
            <?php foreach ($products as $prod): ?>
                <div class="product-card">
                    <img class="product-card__img" 
                         src="assets/images/<?php echo htmlspecialchars($prod['image'] ? $prod['image'] : 'default.jpg'); ?>"
                         alt="<?php echo htmlspecialchars($prod['product_name']); ?>"
                         onerror="this.src='https://via.placeholder.com/300x300?text=No+Image'">
                    
                    <div class="product-card__body">
                        <div class="product-card__category"><?php echo htmlspecialchars($prod['category_name'] ?? 'Chưa phân loại'); ?></div>
                        <h3 class="product-card__name"><?php echo htmlspecialchars($prod['product_name']); ?></h3>
                        
                        <div class="product-card__price">
                            <?php 
                                if ($prod['price'] > 0) {
                                    echo number_format($prod['price'], 0, ',', '.') . ' VNĐ';
                                } else {
                                    echo '<span style="color: #d32f2f; font-weight: bold;">Liên hệ</span>';
                                }
                            ?>
                        </div>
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
                <div class="empty-state__title">Không có sản phẩm nào</div>
                <p>Danh mục này hiện chưa có sản phẩm, vui lòng chọn danh mục khác.</p>
            </div>
        <?php endif; ?>
    </div>
</main>

<?php require_once 'footer.php'; ?>