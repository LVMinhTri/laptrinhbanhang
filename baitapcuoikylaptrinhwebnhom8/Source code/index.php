<?php
require_once 'config/db.php';
require_once 'header.php';


$stmt_categories = $pdo->query("SELECT * FROM categories ORDER BY id ASC");
$categories = $stmt_categories->fetchAll();


$category_id = isset($_GET['category_id']) ? intval($_GET['category_id']) : 0;

$query_products = "SELECT p.*, c.category_name 
                   FROM products p 
                   LEFT JOIN categories c ON p.category_id = c.id 
                   WHERE p.status = 'active'";


if ($category_id > 0) {
    $query_products .= " AND p.category_id = :category_id";
}

$query_products .= " ORDER BY p.id DESC";

$stmt_products = $pdo->prepare($query_products);
if ($category_id > 0) {
    $stmt_products->execute(['category_id' => $category_id]);
} else {
    $stmt_products->execute();
}
$products = $stmt_products->fetchAll();
?>

<section class="banner" style="
    background: linear-gradient(rgba(10,20,40,.68), rgba(10,20,40,.75)),
                url('http://localhost/webbanhang_fixed/assets/images/herder.jpg') center/cover no-repeat;
    min-height: 420px;
    display: flex;
    align-items: center;
">
    <div class="container">
        <div class="banner-content" style="max-width: 600px;">
            <h1>Thế Giới Công Nghệ <span> UTH SHOP</span></h1>
            <p>Sở hữu ngay các sản phẩm Smartphone, Laptop và Phụ kiện cao cấp với mức giá ưu đãi độc quyền dành riêng cho học viên và sinh viên.</p>
            <a href="#product-section" class="btn btn-primary btn-lg">Khám phá ngay</a>
        </div>
    </div>
</section>

<main class="container mt-4" id="product-section">
    
    <div class="category-pills">
        <span class="category-pill <?php echo ($category_id === 0) ? 'active' : ''; ?>" onclick="location.href='index.php#product-section'">
            Tất cả
        </span>
        
        <?php foreach ($categories as $cat): ?>
            <span class="category-pill <?php echo ($category_id === (int)$cat['id']) ? 'active' : ''; ?>" 
                  onclick="location.href='index.php?category_id=<?php echo $cat['id']; ?>#product-section'">
                <?php echo htmlspecialchars($cat['category_name']); ?>
            </span>
        <?php endforeach; ?>
    </div>

    <div class="section-header">
        <div>
            <h2 class="section-title">
                <?php 
                    if ($category_id > 0 && count($products) > 0) {
                        echo htmlspecialchars($products[0]['category_name']);
                    } else {
                        echo 'Sản Phẩm Công Nghệ Mới Nhất';
                    }
                ?>
            </h2>
            <p class="section-subtitle">Hàng chính hãng 100%, bảo hành chính hãng toàn quốc</p>
        </div>
    </div>

    <div class="product-grid mb-4">
        <?php if (count($products) > 0): ?>
            <?php foreach ($products as $prod): ?>
                <div class="product-card">
                    <img class="product-card__img" 
                    src="assets/images/<?php echo htmlspecialchars($prod['image'] ? $prod['image'] : 'default.jpg'); ?>" alt="<?php echo htmlspecialchars($prod['product_name']); ?>">
                    
                    <div class="product-card__body">
                        <div class="product-card__category"><?php echo htmlspecialchars($prod['category_name'] ?? 'Chưa phân loại'); ?></div>
                        <h3 class="product-card__name"><?php echo htmlspecialchars($prod['product_name']); ?></h3>
                        <div class="product-card__price">
                            <?php 
                                if ($prod['price'] > 0) {
                                    echo number_format($prod['price'], 0, ',', '.') . ' VNĐ';
                                } else {
                                    echo '<span class="text-contact">Liên hệ</span>';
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
                <div class="empty-state__title">Không tìm thấy sản phẩm phù hợp</div>
                <p>Vui lòng chọn danh mục khác hoặc quay lại sau để cập nhật sản phẩm mới.</p>
            </div>
        <?php endif; ?>
    </div>
</main>

<?php require_once 'footer.php'; ?>
