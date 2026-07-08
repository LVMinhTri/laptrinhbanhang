<?php
require_once 'config/db.php';
require_once 'header.php';

$product_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

$stmt = $pdo->prepare(
    "SELECT p.*, c.category_name FROM products p
     LEFT JOIN categories c ON p.category_id = c.id
     WHERE p.id = ? AND p.status = 'active'"
);
$stmt->execute([$product_id]);
$product = $stmt->fetch();

if (!$product) {
    echo "<div class='container mt-4'><div class='alert alert-danger'>Sản phẩm không tồn tại hoặc đã ngừng kinh doanh!</div></div>";
    require_once 'footer.php';
    exit;
}
?>

<main class="container mt-4 mb-4">

    <!-- Breadcrumb -->
    <div class="breadcrumb">
        <a href="index.php">Trang chủ</a>
        <span class="sep"></span>
        <a href="products.php">Sản phẩm</a>
        <span class="sep"></span>
        <a href="products.php?category_id=<?php echo $product['category_id']; ?>">
            <?php echo htmlspecialchars($product['category_name'] ?? 'Danh mục'); ?>
        </a>
        <span class="sep"></span>
        <span><?php echo htmlspecialchars($product['product_name']); ?></span>
    </div>

    <div class="product-detail">

        <!-- Ảnh sản phẩm -->
        <div class="product-detail__gallery">
            <img src="assets/images/<?php echo htmlspecialchars($product['image'] ?: 'default.jpg'); ?>"
                 alt="<?php echo htmlspecialchars($product['product_name']); ?>"
                 onerror="this.src='assets/images/default.jpg'">
        </div>

        <!-- Thông tin sản phẩm -->
        <div class="product-detail__info">

            <span class="product-card__category">
                <?php echo htmlspecialchars($product['category_name'] ?? 'Chưa phân loại'); ?>
            </span>

            <h1 class="product-detail__name" style="margin-top: 10px;">
                <?php echo htmlspecialchars($product['product_name']); ?>
            </h1>

            <!-- Giá -->
            <div class="product-detail__price">
                <?php if ($product['price'] > 0): ?>
                    <?php echo number_format($product['price'], 0, ',', '.'); ?> VNĐ
                <?php else: ?>
                    <span style="color: var(--clr-cancelled);">Liên hệ</span>
                <?php endif; ?>
            </div>

            <!-- Trạng thái kho -->
            <div style="margin-bottom: 20px;">
                <?php if ($product['stock_quantity'] > 0): ?>
                    <span class="badge badge-completed">
                        ✅ Còn hàng (<?php echo (int)$product['stock_quantity']; ?> sản phẩm)
                    </span>
                <?php else: ?>
                    <span class="badge badge-cancelled">❌ Hết hàng tạm thời</span>
                <?php endif; ?>
            </div>

            <!-- Mô tả -->
            <div style="margin-bottom: 28px; padding: 18px 20px;
                        background: var(--clr-bg-muted); border-radius: var(--radius-md);
                        border-left: 3px solid var(--clr-accent);">
                <strong style="color: var(--clr-navy); font-size: .88rem;
                               text-transform: uppercase; letter-spacing: .5px;">
                    Mô tả sản phẩm
                </strong>
                <p style="margin-top: 8px; line-height: 1.7; color: var(--clr-text); font-size: .93rem;">
                    <?php echo nl2br(htmlspecialchars($product['description'])); ?>
                </p>
            </div>

            <!-- Form thêm vào giỏ -->
            <?php if ($product['stock_quantity'] > 0): ?>
                <form action="add_to_cart.php" method="POST">
                    <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">

                    <div style="display: flex; gap: 14px; align-items: flex-end;">
                        <div style="width: 110px;">
                            <label class="form-label">Số lượng</label>
                            <input type="number" name="quantity" class="form-control"
                                   value="1" min="1"
                                   max="<?php echo (int)$product['stock_quantity']; ?>"
                                   required>
                        </div>
                        <div style="flex: 1;">
                            <button type="submit" class="btn btn-primary btn-block btn-lg">
                                🛒 Thêm vào giỏ hàng
                            </button>
                        </div>
                    </div>
                </form>
            <?php else: ?>
                <button class="btn btn-secondary btn-block btn-lg" disabled style="opacity:.5;cursor:not-allowed;">
                    ❌ Sản phẩm tạm hết hàng
                </button>
            <?php endif; ?>

            <!-- Thông tin bổ sung -->
            <div style="margin-top: 24px; display: flex; flex-direction: column; gap: 10px;
                        padding: 18px 20px; background: var(--clr-bg-card);
                        border-radius: var(--radius-md); border: 1px solid var(--clr-border);">
                <div style="display: flex; gap: 10px; font-size: .88rem;">
                    <span>🛡️</span>
                    <span style="color: var(--clr-text-muted);">Bảo hành chính hãng toàn quốc</span>
                </div>
                <div style="display: flex; gap: 10px; font-size: .88rem;">
                    <span>🚚</span>
                    <span style="color: var(--clr-text-muted);">Giao hàng nhanh toàn quốc</span>
                </div>
                <div style="display: flex; gap: 10px; font-size: .88rem;">
                    <span>↩️</span>
                    <span style="color: var(--clr-text-muted);">Đổi trả trong 7 ngày nếu lỗi nhà sản xuất</span>
                </div>
            </div>

        </div>
    </div>
</main>

<?php require_once 'footer.php'; ?>