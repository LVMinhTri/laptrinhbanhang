<?php
require_once 'config/db.php'; // đã session_start() và khởi tạo $pdo

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id    = (int)$_SESSION['user_id'];
$product_id = (int)($_POST['product_id'] ?? $_GET['id'] ?? 0);
$quantity   = (int)($_POST['quantity'] ?? 1);

if ($product_id <= 0 || $quantity <= 0) {
    header("Location: index.php");
    exit;
}

$stmt = $pdo->prepare("SELECT * FROM cart WHERE user_id = ? AND product_id = ?");
$stmt->execute([$user_id, $product_id]);
$item = $stmt->fetch(PDO::FETCH_ASSOC);

if ($item) {
    $stmt = $pdo->prepare("
        UPDATE cart 
        SET quantity = quantity + ? 
        WHERE user_id = ? AND product_id = ?
    ");
    $stmt->execute([$quantity, $user_id, $product_id]);
} else {
    $stmt = $pdo->prepare("
        INSERT INTO cart(user_id, product_id, quantity) 
        VALUES (?, ?, ?)
    ");
    $stmt->execute([$user_id, $product_id, $quantity]);
}

header("Location: cart.php");
exit;
