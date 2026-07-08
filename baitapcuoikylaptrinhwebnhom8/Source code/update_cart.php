<?php
require_once 'config/db.php'; // đã session_start() và khởi tạo $pdo

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$cart_id = $_POST['cart_id'] ?? 0;
$quantity = $_POST['quantity'] ?? 1;

if ($cart_id <= 0 || $quantity <= 0) {
    header("Location: cart.php");
    exit;
}

$stmt = $pdo->prepare("
    UPDATE cart 
    SET quantity = ? 
    WHERE id = ? AND user_id = ?
");
$stmt->execute([$quantity, $cart_id, $user_id]);

header("Location: cart.php");
exit;