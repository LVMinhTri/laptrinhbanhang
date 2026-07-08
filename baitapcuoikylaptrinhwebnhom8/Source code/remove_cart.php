<?php
require_once 'config/db.php'; // đã session_start() và khởi tạo $pdo

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$cart_id = $_GET['id'] ?? 0;

$stmt = $pdo->prepare("
    DELETE FROM cart 
    WHERE id = ? AND user_id = ?
");
$stmt->execute([$cart_id, $user_id]);

header("Location: cart.php");
exit;