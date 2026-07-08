<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>UTH SHOP - Thiết Bị Công Nghệ Chính Hãng</title>
    
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<header style="background: var(--clr-navy); color: white; padding: 16px 0; box-shadow: 0 2px 10px rgba(0,0,0,0.1);">
    <div class="container" style="display: flex; justify-content: space-between; align-items: center; gap: 20px;">
        
        <a href="index.php" style="color: white; text-decoration: none; font-size: 1.5rem; font-weight: 800; font-family: 'Manrope'; text-transform: uppercase; letter-spacing: 0.5px;">
            UTH <span style="color: var(--clr-accent);">SHOP</span>
        </a>

        <form action="search.php" method="GET" style="display: flex; flex: 1; max-width: 450px; gap: 8px;">
            <input type="text" name="keyword" placeholder="Tìm kiếm laptop, điện thoại, phụ kiện..." 
                   style="width: 100%; padding: 8px 16px; border-radius: var(--br-sm); border: 1px solid transparent; outline: none; font-family: 'Inter';" 
                   value="<?php echo htmlspecialchars($_GET['keyword'] ?? ''); ?>" required>
            <button type="submit" class="btn btn-primary" style="padding: 8px 16px; font-weight: 600;">Tìm</button>
        </form>

        <nav style="display: flex; align-items: center; gap: 20px; font-weight: 500;">
            <a href="products.php" style="color: white; text-decoration: none; transition: color 0.2s;">Sản phẩm</a>
            <a href="cart.php" style="color: white; text-decoration: none; position: relative;">
                🛒 Giỏ hàng
            </a>
            
            <span style="color: rgba(255,255,255,0.3);">|</span>

            <?php if (isset($_SESSION['user_id'])): ?>
                <a href="order_history.php" style="color: white; text-decoration: none;">Đơn mua</a>
                
                <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin'): ?>
                    <a href="admin/dashboard.php" style="color: #90caf9; font-weight: bold; text-decoration: none;">Trang Quản Trị</a>
                <?php endif; ?>
                
                <div style="color: rgba(255,255,255,0.8); font-size: 0.9rem;">
                    Hi, <strong style="color: var(--clr-accent);"><?php echo htmlspecialchars($_SESSION['full_name'] ?? $_SESSION['username']); ?></strong>
                </div>
                <a href="logout.php" style="color: #ff8a80; text-decoration: none; font-size: 0.9rem;">[Thoát]</a>
            <?php else: ?>
                <a href="login.php" style="color: white; text-decoration: none;">Đăng nhập</a>
                <a href="register.php" class="btn btn-secondary" style="padding: 6px 14px; font-size: 0.9rem;">Đăng ký</a>
            <?php endif; ?>
        </nav>
    </div>
</header>