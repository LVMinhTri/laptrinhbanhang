<?php

require_once 'config/db.php';
require_once 'auth_check.php';
check_login();

require_once 'header.php';

$user_id = (int)$_SESSION['user_id'];

// Lay danh sach don hang cua user (moi nhat hien truoc)
// Dung order_date (ten cot dung trong schema) thay vi created_at
$stmt = $pdo->prepare(
    "SELECT id, order_date, total_amount, status, receiver_name, shipping_address, payment_method
     FROM orders WHERE user_id = ? ORDER BY order_date DESC"
);
$stmt->execute([$user_id]);
$orders = $stmt->fetchAll();

$status_config = [
    'pending'    => ['label' => 'Chờ xác nhận', 'class' => 'badge-pending',    'icon' => '⌛'],
    'processing' => ['label' => 'Đang xử lý',   'class' => 'badge-processing', 'icon' => '⚙️'],
    'shipping'   => ['label' => 'Đang giao',     'class' => 'badge-shipping',   'icon' => '🚚'],
    'completed'  => ['label' => 'Hoàn thành',    'class' => 'badge-completed',  'icon' => '✅'],
    'cancelled'  => ['label' => 'Đã hủy',        'class' => 'badge-cancelled',  'icon' => '❌'],
];
?>

<main class="container mt-4 mb-4">
    <div class="section-header">
        <div>
            <h2 class="section-title">Lịch Sử Đơn Hàng</h2>
            <p class="section-subtitle">Danh sách tất cả đơn hàng bạn đã đặt tại UTH SHOP</p>
        </div>
        <a href="index.php" class="btn btn-secondary btn-sm">← Tiếp tục mua sắm</a>
    </div>

    <?php if (count($orders) > 0): ?>
        <table class="data-table">
            <thead>
                <tr>
                    <th>Mã đơn</th>
                    <th>Ngày đặt</th>
                    <th>Người nhận</th>
                    <th>Tổng tiền</th>
                    <th>Thanh toán</th>
                    <th>Trạng thái</th>
                    <th>Thao tác</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($orders as $order):
                    $cfg = $status_config[$order['status']] ?? ['label' => $order['status'], 'class' => '', 'icon' => ''];
                ?>
                    <tr>
                        <td>
                            <span class="fw-bold" style="color: var(--clr-navy);">#UTH-<?php echo $order['id']; ?></span>
                        </td>
                        <td style="white-space: nowrap; color: var(--clr-text-muted); font-size: 0.88rem;">
                            <?php echo date('d/m/Y', strtotime($order['order_date'])); ?><br>
                            <span style="font-size:0.8rem;"><?php echo date('H:i', strtotime($order['order_date'])); ?></span>
                        </td>
                        <td>
                            <div class="fw-600"><?php echo htmlspecialchars($order['receiver_name']); ?></div>
                            <div style="font-size:0.82rem; color: var(--clr-text-muted);"><?php echo htmlspecialchars($order['shipping_address']); ?></div>
                        </td>
                        <td>
                            <span class="fw-bold text-accent">
                                <?php echo number_format($order['total_amount'], 0, ',', '.'); ?> VNĐ
                            </span>
                        </td>
                        <td style="font-size: 0.88rem;">
                            <?php echo $order['payment_method'] === 'cod' ? '💵 COD' : '🏦 Chuyển khoản'; ?>
                        </td>
                        <td>
                            <span class="badge <?php echo $cfg['class']; ?>">
                                <?php echo $cfg['icon'] . ' ' . $cfg['label']; ?>
                            </span>
                        </td>
                        <td>
                            <a href="order_detail.php?id=<?php echo $order['id']; ?>" class="btn btn-secondary btn-sm">
                                Xem chi tiết
                            </a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

    <?php else: ?>
        <div class="empty-state">
            <div class="empty-state__icon">📄</div>
            <div class="empty-state__title">Bạn chưa có đơn hàng nào</div>
            <p>Hãy trải nghiệm mua sắm các thiết bị công nghệ chính hãng tại UTH SHOP ngay!</p>
            <a href="index.php" class="btn btn-primary mt-3">Mua sắm ngay</a>
        </div>
    <?php endif; ?>
</main>

<?php require_once 'footer.php'; ?>
