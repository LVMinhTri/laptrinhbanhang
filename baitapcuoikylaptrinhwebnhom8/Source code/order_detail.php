<?php

require_once 'config/db.php';
require_once 'header.php';

$order_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$show_success = isset($_GET['success']);

if ($order_id <= 0) {
    header("Location: index.php");
    exit;
}

// Lay thong tin don hang
$stmt = $pdo->prepare("SELECT * FROM orders WHERE id = ?");
$stmt->execute([$order_id]);
$order = $stmt->fetch();

// Kiem tra quyen xem
$allowed = false;
if ($order) {
    if (isset($_SESSION['user_id']) && (int)$order['user_id'] === (int)$_SESSION['user_id']) {
        // Da dang nhap va la chu don hang nay
        $allowed = true;
    } elseif (!isset($_SESSION['user_id'])
              && isset($_SESSION['last_order_id'])
              && (int)$_SESSION['last_order_id'] === $order_id
              && $order['user_id'] === null) {
        // Khach: dung don vua dat (user_id = NULL va khop session)
        $allowed = true;
    }
}

if (!$order || !$allowed) {
    echo '<main class="container mt-4"><div class="alert alert-danger">
            Không tìm thấy đơn hàng hoặc bạn không có quyền xem đơn hàng này.
            <a href="index.php">Về trang chủ</a>
          </div></main>';
    require_once 'footer.php';
    exit;
}

// Lay chi tiet san pham trong don hang
$stmt_items = $pdo->prepare(
    "SELECT od.quantity, od.price, p.product_name, p.image
     FROM order_details od
     LEFT JOIN products p ON od.product_id = p.id
     WHERE od.order_id = ?"
);
$stmt_items->execute([$order_id]);
$order_items = $stmt_items->fetchAll();

$status_config = [
    'pending'    => ['label' => 'Chờ xác nhận', 'class' => 'badge-pending',    'icon' => '⌛', 'step' => 1],
    'processing' => ['label' => 'Đang xử lý',   'class' => 'badge-processing', 'icon' => '⚙️', 'step' => 2],
    'shipping'   => ['label' => 'Đang giao',     'class' => 'badge-shipping',   'icon' => '🚚', 'step' => 3],
    'completed'  => ['label' => 'Hoàn thành',    'class' => 'badge-completed',  'icon' => '✅', 'step' => 4],
    'cancelled'  => ['label' => 'Đã hủy',        'class' => 'badge-cancelled',  'icon' => '❌', 'step' => 0],
];
$cfg = $status_config[$order['status']] ?? ['label' => $order['status'], 'class' => '', 'icon' => '📦', 'step' => 0];
?>

<main class="container mt-4 mb-4">

    <?php if ($show_success): ?>
        <div class="alert alert-success" style="margin-bottom: 24px;">
            🎉 <strong>Đặt hàng thành công!</strong> Cảm ơn bạn đã mua sắm tại UTH SHOP.
            <?php if (!isset($_SESSION['user_id'])): ?>
                Vui lòng lưu lại mã đơn hàng <strong>#UTH-<?php echo $order['id']; ?></strong> để tra cứu khi cần.
            <?php endif; ?>
        </div>
    <?php endif; ?>

    <!-- Tiêu đề + trạng thái -->
    <div class="section-header" style="margin-bottom: 24px;">
        <div>
            <h2 class="section-title">Chi Tiết Đơn Hàng #UTH-<?php echo $order['id']; ?></h2>
            <p class="section-subtitle">
                Đặt lúc <?php echo date('H:i - d/m/Y', strtotime($order['order_date'])); ?>
            </p>
        </div>
        <span class="badge <?php echo $cfg['class']; ?>" style="font-size: 0.9rem; padding: 8px 16px;">
            <?php echo $cfg['icon'] . ' ' . $cfg['label']; ?>
        </span>
    </div>

    <!-- Thanh tiến trình đơn hàng (ẩn nếu bị hủy) -->
    <?php if ($order['status'] !== 'cancelled'): ?>
        <?php
        $steps = [
            1 => ['label' => 'Đã đặt hàng', 'icon' => '📋'],
            2 => ['label' => 'Đang xử lý',  'icon' => '⚙️'],
            3 => ['label' => 'Đang giao',   'icon' => '🚚'],
            4 => ['label' => 'Hoàn thành',  'icon' => '✅'],
        ];
        $current_step = $cfg['step'];
        ?>
        <div style="background: var(--clr-bg-card); border-radius: var(--radius-md); padding: 24px; border: 1px solid var(--clr-border); margin-bottom: 24px;">
            <div style="display: flex; justify-content: space-between; align-items: center; position: relative;">
                <div style="position: absolute; top: 20px; left: 10%; width: 80%; height: 3px; background: var(--clr-border); z-index: 0;"></div>
                <div style="position: absolute; top: 20px; left: 10%; width: <?php echo min(($current_step - 1) * 33.33, 80); ?>%; height: 3px; background: var(--clr-accent); z-index: 1; transition: width 0.3s;"></div>
                <?php foreach ($steps as $step => $info): ?>
                    <div style="flex: 1; text-align: center; position: relative; z-index: 2;">
                        <div style="width: 40px; height: 40px; border-radius: 50%; margin: 0 auto 8px;
                                    display: flex; align-items: center; justify-content: center; font-size: 1rem;
                                    background: <?php echo $step <= $current_step ? 'var(--clr-accent)' : 'var(--clr-bg-muted)'; ?>;
                                    border: 2px solid <?php echo $step <= $current_step ? 'var(--clr-accent)' : 'var(--clr-border)'; ?>;">
                            <?php echo $info['icon']; ?>
                        </div>
                        <div style="font-size: 0.78rem; font-weight: 600;
                                    color: <?php echo $step <= $current_step ? 'var(--clr-accent)' : 'var(--clr-text-muted)'; ?>;">
                            <?php echo $info['label']; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    <?php endif; ?>

    <div style="display: grid; grid-template-columns: 1fr 360px; gap: 24px; align-items: start;">

        <!-- CỘT TRÁI: Sản phẩm trong đơn -->
        <div>
            <div style="background: var(--clr-bg-card); border-radius: var(--radius-md); border: 1px solid var(--clr-border); overflow: hidden; margin-bottom: 20px;">
                <div style="padding: 18px 24px; border-bottom: 1px solid var(--clr-border);">
                    <h3 style="font-size: 1rem; font-weight: 700; color: var(--clr-navy);">
                        📦 Sản phẩm đã đặt (<?php echo count($order_items); ?> sản phẩm)
                    </h3>
                </div>
                <table class="data-table" style="border-radius: 0; box-shadow: none;">
                    <thead>
                        <tr>
                            <th>Sản phẩm</th>
                            <th style="text-align:right;">Đơn giá</th>
                            <th style="text-align:center;">SL</th>
                            <th style="text-align:right;">Thành tiền</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($order_items as $item): ?>
                            <tr>
                                <td>
                                    <div style="display: flex; align-items: center; gap: 12px;">
                                        <img src="assets/images/<?php echo htmlspecialchars($item['image'] ?? ''); ?>"
                                             alt="" style="width: 50px; height: 50px; object-fit: cover;
                                             border-radius: var(--radius-sm); border: 1px solid var(--clr-border);"
                                             onerror="this.style.display='none'">
                                        <span class="fw-600" style="color: var(--clr-navy);">
                                            <?php echo htmlspecialchars($item['product_name']); ?>
                                        </span>
                                    </div>
                                </td>
                                <td style="text-align:right; white-space: nowrap;">
                                    <?php echo number_format($item['price'], 0, ',', '.'); ?> VNĐ
                                </td>
                                <td style="text-align:center; font-weight: 600;">
                                    x<?php echo (int)$item['quantity']; ?>
                                </td>
                                <td style="text-align:right; font-weight: 700; color: var(--clr-accent); white-space: nowrap;">
                                    <?php echo number_format($item['price'] * $item['quantity'], 0, ',', '.'); ?> VNĐ
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                    <tfoot>
                        <tr style="background: var(--clr-bg-muted);">
                            <td colspan="3" style="text-align: right; font-weight: 700; color: var(--clr-navy); padding: 14px 16px;">
                                Tổng cộng:
                            </td>
                            <td style="text-align: right; font-weight: 800; color: var(--clr-accent);
                                       font-size: 1.15rem; font-family: 'Manrope', sans-serif; padding: 14px 16px; white-space: nowrap;">
                                <?php echo number_format($order['total_amount'], 0, ',', '.'); ?> VNĐ
                            </td>
                        </tr>
                    </tfoot>
                </table>
            </div>

            <!-- Ghi chú -->
            <?php if (!empty($order['note'])): ?>
                <div style="background: #FFFBEB; border: 1px solid #FDE68A; border-radius: var(--radius-md); padding: 16px 20px;">
                    <strong style="color: #92400E;">📝 Ghi chú:</strong>
                    <span style="color: #78350F; margin-left: 8px;"><?php echo htmlspecialchars($order['note']); ?></span>
                </div>
            <?php endif; ?>
        </div>

        <!-- CỘT PHẢI: Thông tin giao hàng & thanh toán -->
        <div style="display: flex; flex-direction: column; gap: 16px;">

            <div style="background: var(--clr-bg-card); border-radius: var(--radius-md); border: 1px solid var(--clr-border); padding: 22px;">
                <h3 style="font-size: 0.95rem; font-weight: 700; color: var(--clr-navy); margin-bottom: 16px; padding-bottom: 10px; border-bottom: 1px solid var(--clr-border);">
                    📍 Thông tin giao hàng
                </h3>
                <div style="display: flex; flex-direction: column; gap: 10px; font-size: 0.9rem;">
                    <div style="display: flex; gap: 8px;">
                        <span style="color: var(--clr-text-muted); min-width: 90px;">Người nhận:</span>
                        <span class="fw-600"><?php echo htmlspecialchars($order['receiver_name']); ?></span>
                    </div>
                    <div style="display: flex; gap: 8px;">
                        <span style="color: var(--clr-text-muted); min-width: 90px;">Điện thoại:</span>
                        <span class="fw-600"><?php echo htmlspecialchars($order['shipping_phone']); ?></span>
                    </div>
                    <div style="display: flex; gap: 8px;">
                        <span style="color: var(--clr-text-muted); min-width: 90px;">Địa chỉ:</span>
                        <span><?php echo htmlspecialchars($order['shipping_address']); ?></span>
                    </div>
                </div>
            </div>

            <div style="background: var(--clr-bg-card); border-radius: var(--radius-md); border: 1px solid var(--clr-border); padding: 22px;">
                <h3 style="font-size: 0.95rem; font-weight: 700; color: var(--clr-navy); margin-bottom: 16px; padding-bottom: 10px; border-bottom: 1px solid var(--clr-border);">
                    💳 Thanh toán
                </h3>
                <div style="display: flex; flex-direction: column; gap: 10px; font-size: 0.9rem;">
                    <div style="display: flex; gap: 8px;">
                        <span style="color: var(--clr-text-muted); min-width: 90px;">Phương thức:</span>
                        <span class="fw-600">
                            <?php echo $order['payment_method'] === 'cod' ? '💵 Thanh toán COD' : '🏦 Chuyển khoản'; ?>
                        </span>
                    </div>
                    <div style="display: flex; gap: 8px;">
                        <span style="color: var(--clr-text-muted); min-width: 90px;">Trạng thái:</span>
                        <span class="badge <?php echo $cfg['class']; ?>">
                            <?php echo $cfg['icon'] . ' ' . $cfg['label']; ?>
                        </span>
                    </div>
                    <div style="display: flex; gap: 8px; margin-top: 4px; padding-top: 12px; border-top: 1px dashed var(--clr-border);">
                        <span style="color: var(--clr-text-muted); min-width: 90px;">Tổng tiền:</span>
                        <span style="font-weight: 800; color: var(--clr-accent); font-size: 1.1rem; font-family: 'Manrope';">
                            <?php echo number_format($order['total_amount'], 0, ',', '.'); ?> VNĐ
                        </span>
                    </div>
                </div>
            </div>

            <!-- Nut hanh dong -->
            <div style="display: flex; flex-direction: column; gap: 10px;">
                <?php if (isset($_SESSION['user_id'])): ?>
                    <a href="order_history.php" class="btn btn-secondary btn-block" style="text-align:center;">
                        ← Xem tất cả đơn hàng
                    </a>
                <?php endif; ?>
                <a href="index.php" class="btn btn-primary btn-block" style="text-align:center;">
                    🛍️ Tiếp tục mua sắm
                </a>
            </div>

        </div>
    </div>

</main>

<style>
@media (max-width: 768px) {
    main .container > div[style*="grid-template-columns"] {
        grid-template-columns: 1fr !important;
    }
}
</style>

<?php require_once 'footer.php'; ?>
