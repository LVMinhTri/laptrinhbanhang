<?php
require_once 'config/db.php'; // đã tự động session_start() và khởi tạo $pdo

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

$stmt = $pdo->prepare("
    SELECT 
        cart.id AS cart_id,
        cart.quantity,
        products.product_name AS name,
        products.price,
        products.image,
        products.stock_quantity
    FROM cart
    JOIN products ON cart.product_id = products.id
    WHERE cart.user_id = ?
    ORDER BY cart.id DESC
");
$stmt->execute([$user_id]);
$items = $stmt->fetchAll(PDO::FETCH_ASSOC);

$total = 0;
foreach ($items as $item) {
    $total += $item['price'] * $item['quantity'];
}

require_once 'header.php';
?>

<main class="container mt-4 mb-4">
    <div class="section-header">
        <div>
            <h2 class="section-title">Giỏ Hàng Của Bạn</h2>
            <p class="section-subtitle">Kiểm tra lại sản phẩm trước khi tiến hành thanh toán</p>
        </div>
    </div>

    <?php if (empty($items)): ?>
        <div class="empty-state">
            <div class="empty-state__icon">🛒</div>
            <div class="empty-state__title">Giỏ hàng đang trống</div>
            <p>Hãy chọn sản phẩm yêu thích và thêm vào giỏ hàng nhé.</p>
            <a href="products.php" class="btn btn-primary mt-3">Tiếp tục mua sắm</a>
        </div>
    <?php else: ?>

        <table class="data-table">
            <thead>
                <tr>
                    <th>Sản phẩm</th>
                    <th style="text-align:right;">Đơn giá</th>
                    <th style="text-align:center;">Số lượng</th>
                    <th style="text-align:right;">Thành tiền</th>
                    <th style="text-align:center;"></th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($items as $item): ?>
                    <?php $subtotal = $item['price'] * $item['quantity']; ?>
                    <tr>
                        <td>
                            <div style="display:flex; align-items:center; gap:12px;">
                                <img src="assets/images/<?= htmlspecialchars($item['image']) ?>"
                                     alt=""
                                     style="width:56px; height:56px; object-fit:cover; border-radius: var(--radius-sm); border:1px solid var(--clr-border); flex-shrink:0;"
                                     onerror="this.style.display='none'">
                                <span class="fw-600" style="color: var(--clr-navy);"><?= htmlspecialchars($item['name']) ?></span>
                            </div>
                        </td>
                        <td style="text-align:right; white-space:nowrap;">
                            <?= number_format($item['price'], 0, ',', '.') ?> VNĐ
                        </td>
                        <td style="text-align:center;">
                            <form action="update_cart.php" method="post" style="display:flex; align-items:center; justify-content:center; gap:6px;">
                                <input type="hidden" name="cart_id" value="<?= $item['cart_id'] ?>">
                                <input type="number" name="quantity" value="<?= $item['quantity'] ?>"
                                       min="1" max="<?= (int)$item['stock_quantity'] ?>"
                                       class="form-control" style="width:70px; text-align:center; padding:6px 8px;">
                                <button type="submit" class="btn btn-secondary btn-sm">Cập nhật</button>
                            </form>
                        </td>
                        <td style="text-align:right; font-weight:700; color: var(--clr-accent); white-space:nowrap;">
                            <?= number_format($subtotal, 0, ',', '.') ?> VNĐ
                        </td>
                        <td style="text-align:center;">
                            <a href="remove_cart.php?id=<?= $item['cart_id'] ?>"
                               class="btn btn-danger btn-sm"
                               onclick="return confirm('Bạn có chắc muốn xóa sản phẩm này khỏi giỏ hàng?')">
                                Xóa
                            </a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
            <tfoot>
                <tr style="background: var(--clr-bg-muted);">
                    <td colspan="3" style="text-align:right; font-weight:700; color: var(--clr-navy); padding:14px 16px;">
                        Tổng cộng:
                    </td>
                    <td colspan="2" style="text-align:right; font-weight:800; color: var(--clr-accent); font-size:1.15rem; font-family:'Manrope', sans-serif; padding:14px 16px; white-space:nowrap;">
                        <?= number_format($total, 0, ',', '.') ?> VNĐ
                    </td>
                </tr>
            </tfoot>
        </table>

        <div style="display:flex; justify-content:space-between; align-items:center; margin-top:20px; gap:12px; flex-wrap:wrap;">
            <a href="products.php" class="btn btn-ghost">← Tiếp tục mua sắm</a>
            <a href="checkout.php" class="btn btn-primary btn-lg">Tiến hành thanh toán →</a>
        </div>

    <?php endif; ?>
</main>

<?php require_once 'footer.php'; ?>
