<?php

require_once 'config/db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: index.php");
    exit;
}

// 1. Lay thong tin giao hang tu form
$receiver_name    = trim($_POST['receiver_name']    ?? '');
$shipping_phone   = trim($_POST['shipping_phone']   ?? '');
$shipping_address = trim($_POST['shipping_address'] ?? '');
$payment_method   = $_POST['payment_method'] ?? 'cod';
$note             = trim($_POST['note']             ?? '');

// Bat buoc phai co du thong tin nhan hang
if (empty($receiver_name) || empty($shipping_phone) || empty($shipping_address)) {
    header("Location: checkout.php?error=missing_info");
    exit;
}

// Chi chap nhan gia tri hop le cho payment_method
if (!in_array($payment_method, ['cod', 'bank_transfer'])) {
    $payment_method = 'cod';
}

// 2. Xac dinh la khach hay da dang nhap
$is_guest = !isset($_SESSION['user_id']);
$user_id  = $is_guest ? null : (int)$_SESSION['user_id'];

// 3. Lay gio hang theo dung nguon
$cart_items = [];
if (!$is_guest) {
    // Da dang nhap -> lay tu bang cart
    $stmt = $pdo->prepare(
        "SELECT c.quantity, p.id AS product_id, p.price, p.stock_quantity
         FROM cart c JOIN products p ON c.product_id = p.id
         WHERE c.user_id = ?"
    );
    $stmt->execute([$user_id]);
    $cart_items = $stmt->fetchAll();
} else {
    // Khach -> lay tu SESSION, sau do tra du lieu gia/ton kho tu DB de tranh gian lan gia
    if (!empty($_SESSION['temp_cart'])) {
        foreach ($_SESSION['temp_cart'] as $p_id => $qty) {
            $stmt = $pdo->prepare(
                "SELECT id AS product_id, price, stock_quantity FROM products
                 WHERE id = ? AND status = 'active'"
            );
            $stmt->execute([$p_id]);
            $prod = $stmt->fetch();
            if ($prod) {
                $prod['quantity'] = (int)$qty;
                $cart_items[] = $prod;
            }
        }
    }
}

if (empty($cart_items)) {
    header("Location: cart.php");
    exit;
}

// 4. Kiem tra ton kho va tinh tong tien (lay gia tu DB, khong tin form)
$total_amount = 0;
foreach ($cart_items as $item) {
    if ((int)$item['quantity'] > (int)$item['stock_quantity']) {
        header("Location: checkout.php?error=out_of_stock");
        exit;
    }
    $total_amount += $item['price'] * $item['quantity'];
}

// 5. Luu don hang vao CSDL bang TRANSACTION dam bao toan ven du lieu
try {
    $pdo->beginTransaction();

    // INSERT vao bang orders - user_id co the la NULL neu la khach
    $stmt_order = $pdo->prepare(
        "INSERT INTO orders
            (user_id, total_amount, status, receiver_name, shipping_address, shipping_phone, payment_method, note)
         VALUES (?, ?, 'pending', ?, ?, ?, ?, ?)"
    );
    $stmt_order->execute([
        $user_id,
        $total_amount,
        $receiver_name,
        $shipping_address,
        $shipping_phone,
        $payment_method,
        $note
    ]);
    $order_id = (int)$pdo->lastInsertId();

    // INSERT tung san pham vao bang order_details va tru ton kho
    $stmt_detail = $pdo->prepare(
        "INSERT INTO order_details (order_id, product_id, quantity, price) VALUES (?, ?, ?, ?)"
    );
    $stmt_stock = $pdo->prepare(
        "UPDATE products SET stock_quantity = stock_quantity - ? WHERE id = ? AND stock_quantity >= ?"
    );

    foreach ($cart_items as $item) {
        $stmt_detail->execute([$order_id, $item['product_id'], $item['quantity'], $item['price']]);
        $stmt_stock->execute([$item['quantity'], $item['product_id'], $item['quantity']]);
    }

    // Xoa gio hang sau khi dat hang thanh cong
    if (!$is_guest) {
        $stmt_clear = $pdo->prepare("DELETE FROM cart WHERE user_id = ?");
        $stmt_clear->execute([$user_id]);
    } else {
        $_SESSION['temp_cart'] = [];
        // Luu order_id vao session de khach xem lai duoc trang chi tiet don hang
        $_SESSION['last_order_id'] = $order_id;
    }

    $pdo->commit();

    // Chuyen den trang chi tiet don hang vua dat
    header("Location: order_detail.php?id=" . $order_id . "&success=1");
    exit;

} catch (Exception $e) {
    $pdo->rollBack();
    die("Đặt hàng không thành công, vui lòng thử lại. Lỗi: " . htmlspecialchars($e->getMessage()));
}
?>
