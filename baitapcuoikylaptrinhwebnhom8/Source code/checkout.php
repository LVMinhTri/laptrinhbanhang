<?php

require_once 'config/db.php';
require_once 'header.php';

$is_guest = !isset($_SESSION['user_id']);


$user_info = ['full_name' => '', 'phone' => '', 'email' => '', 'address' => ''];
if (!$is_guest) {
    $stmt_user = $pdo->prepare("SELECT full_name, phone, email, address FROM users WHERE id = ?");
    $stmt_user->execute([$_SESSION['user_id']]);
    $row = $stmt_user->fetch();
    if ($row) $user_info = $row;
}


$cart_items = [];
if (!$is_guest) {
    $stmt_cart = $pdo->prepare(
        "SELECT c.quantity, p.id, p.product_name, p.price
         FROM cart c JOIN products p ON c.product_id = p.id
         WHERE c.user_id = ?"
    );
    $stmt_cart->execute([$_SESSION['user_id']]);
    $cart_items = $stmt_cart->fetchAll();
} else {
    if (!empty($_SESSION['temp_cart'])) {
        foreach ($_SESSION['temp_cart'] as $p_id => $qty) {
            $stmt = $pdo->prepare("SELECT id, product_name, price FROM products WHERE id = ? AND status = 'active'");
            $stmt->execute([$p_id]);
            $p_info = $stmt->fetch();
            if ($p_info) {
                $p_info['quantity'] = $qty;
                $cart_items[] = $p_info;
            }
        }
    }
}


if (empty($cart_items)) {
    header("Location: cart.php");
    exit;
}

$total_money = 0;
?>

<main class="container mt-4 mb-4">
    <div class="section-header">
        <div>
            <h2 class="section-title">Tiến Hành Thanh Toán</h2>
            <p class="section-subtitle">Vui lòng kiểm tra kỹ thông tin nhận hàng và phương thức thanh toán</p>
        </div>
    </div>

    <?php if ($is_guest): ?>
        <div class="alert alert-info" style="margin-bottom: 20px;">
            📦 Bạn đang đặt hàng với tư cách <strong>khách vãng lai</strong> (không cần đăng nhập).
            Vui lòng điền đầy đủ thông tin nhận hàng bên dưới.
            Muốn xem lại lịch sử đơn hàng? <a href="register.php" class="fw-bold">Tạo tài khoản miễn phí</a>.
        </div>
    <?php endif; ?>

    <div class="checkout-grid">

        <!-- CỘT TRÁI: Form thông tin giao hàng -->
        <form action="place_order.php" method="POST" id="checkout-form">
            <div style="background: var(--clr-bg-card); padding: 28px; border-radius: var(--radius-md); border: 1px solid var(--clr-border); margin-bottom: 20px;">
                <h3 class="checkout-card__title">📍 Thông tin nhận hàng</h3>

                <div class="form-group">
                    <label class="form-label">Họ và tên người nhận *</label>
                    <input type="text" name="receiver_name" class="form-control"
                           value="<?php echo htmlspecialchars($user_info['full_name']); ?>"
                           placeholder="Nhập họ tên người nhận hàng" required>
                </div>

                <div class="form-group">
                    <label class="form-label">Số điện thoại nhận hàng *</label>
                    <input type="text" name="shipping_phone" class="form-control"
                           value="<?php echo htmlspecialchars($user_info['phone']); ?>"
                           placeholder="VD: 0901234567" required>
                </div>

                <div class="form-group">
                    <label class="form-label">Email thông báo đơn hàng</label>
                    <input type="email" name="email" class="form-control"
                           value="<?php echo htmlspecialchars($user_info['email']); ?>"
                           placeholder="example@gmail.com">
                </div>

                <div class="form-group">
                    <label class="form-label">Địa chỉ nhận hàng *</label>
                    <input type="text" name="shipping_address" class="form-control"
                           value="<?php echo htmlspecialchars($user_info['address']); ?>"
                           placeholder="Số nhà, tên đường, phường/xã, quận/huyện, tỉnh/thành..." required>
                </div>

                <div class="form-group">
                    <label class="form-label">Ghi chú thêm (không bắt buộc)</label>
                    <textarea name="note" class="form-control" rows="3"
                              placeholder="VD: Giao giờ hành chính, gọi trước khi giao..."></textarea>
                </div>
            </div>

            <!-- Phương thức thanh toán -->
            <div style="background: var(--clr-bg-card); padding: 28px; border-radius: var(--radius-md); border: 1px solid var(--clr-border);">
                <h3 class="checkout-card__title">💳 Phương thức thanh toán</h3>

                <div class="payment-method">
                    <label class="payment-option">
                        <input type="radio" name="payment_method" value="cod" checked>
                        <div>
                            <strong>💵 Thanh toán COD</strong>
                            <div style="font-size: 0.82rem; color: var(--clr-text-muted); margin-top:2px;">Trả tiền mặt khi nhận hàng tại nhà</div>
                        </div>
                    </label>
                    <label class="payment-option">
                        <input type="radio" name="payment_method" value="bank_transfer">
                        <div>
                            <strong>🏦 Chuyển khoản</strong>
                            <div style="font-size: 0.82rem; color: var(--clr-text-muted); margin-top:2px;">Qua mã QR hoặc tài khoản ngân hàng</div>
                        </div>
                    </label>
                </div>
            </div>
        </form>

        <!-- CỘT PHẢI: Tóm tắt đơn hàng + nút xác nhận -->
        <div>
            <div style="background: var(--clr-bg-card); padding: 28px; border-radius: var(--radius-md); border: 1px solid var(--clr-border); position: sticky; top: 80px;">
                <h3 class="checkout-card__title">🛒 Tóm tắt đơn hàng</h3>

                <div style="display: flex; flex-direction: column; gap: 14px; margin-bottom: 20px;">
                    <?php foreach ($cart_items as $item):
                        $subtotal = $item['price'] * $item['quantity'];
                        $total_money += $subtotal;
                    ?>
                        <div style="display: flex; justify-content: space-between; align-items: center; font-size: 0.93rem;">
                            <span style="color: var(--clr-text); flex: 1; padding-right: 12px;">
                                <?php echo htmlspecialchars($item['product_name']); ?>
                                <span style="color: var(--clr-text-muted);"> x<?php echo (int)$item['quantity']; ?></span>
                            </span>
                            <span style="font-weight: 600; white-space: nowrap; color: var(--clr-navy);">
                                <?php echo number_format($subtotal, 0, ',', '.'); ?> VNĐ
                            </span>
                        </div>
                    <?php endforeach; ?>
                </div>

                <hr style="border: none; border-top: 1.5px dashed var(--clr-border); margin: 16px 0;">

                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px;">
                    <strong style="color: var(--clr-navy); font-size: 1rem;">Tổng cộng:</strong>
                    <strong style="color: var(--clr-accent); font-size: 1.5rem; font-family: 'Manrope', sans-serif;">
                        <?php echo number_format($total_money, 0, ',', '.'); ?> VNĐ
                    </strong>
                </div>

                <button type="submit" form="checkout-form" class="btn btn-primary btn-block btn-lg">
                    ✅ XÁC NHẬN ĐẶT HÀNG
                </button>

                <a href="cart.php" class="btn btn-ghost btn-block mt-2" style="text-align:center;">
                    ← Quay lại giỏ hàng
                </a>
            </div>
        </div>

    </div>
</main>

<?php require_once 'footer.php'; ?>
