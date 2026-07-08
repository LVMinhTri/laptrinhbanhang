<?php
require_once 'auth_check.php';

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username  = trim($_POST['username']);
    $password  = trim($_POST['password']);
    $full_name = trim($_POST['full_name']);
    $email     = trim($_POST['email']);
    $phone     = trim($_POST['phone']);
    $address   = trim($_POST['address']);

    if (empty($username) || empty($password) || empty($email)) {
        $error = 'Vui lòng điền đầy đủ các thông tin bắt buộc (*).';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Định dạng Email không hợp lệ.';
    } else {
        $pdo = get_db_connection();
        
        // Kiểm tra xem username hoặc email đã tồn tại chưa
        $stmt = $pdo->prepare('SELECT id FROM users WHERE username = ? OR email = ?');
        $stmt->execute([$username, $email]);
        if ($stmt->fetch()) {
            $error = 'Tên đăng nhập hoặc Email này đã được sử dụng.';
        } else {
            // Mã hóa mật khẩu bảo mật băm
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);

            // Thêm user mới vào bảng (mặc định role = customer, status = active)
            $stmt = $pdo->prepare('INSERT INTO users (username, password, full_name, email, phone, address, role, status) VALUES (?, ?, ?, ?, ?, ?, "customer", "active")');
            
            if ($stmt->execute([$username, $hashed_password, $full_name, $email, $phone, $address])) {
                $success = 'Đăng ký thành công! Bạn có thể đăng nhập ngay bây giờ.';
            } else {
                $error = 'Đã có lỗi xảy ra trong quá trình đăng ký.';
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đăng ký tài khoản - Website Bán Hàng</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="form-page">

    <div class="form-box" style="max-width: 500px;"> <div class="form-box__logo">
            <h2 class="logo">WEBSITE<span>BANHANG</span></h2>
        </div>
        
        <h1 class="form-box__title">Tạo Tài Khoản</h1>
        <p class="form-box__subtitle">Đăng ký thành viên mua sắm nhanh chóng</p>

        <?php if (!empty($error)): ?>
            <div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>

        <?php if (!empty($success)): ?>
            <div class="alert alert-success"><?php echo htmlspecialchars($success); ?></div>
        <?php endif; ?>

        <form action="register.php" method="POST">
            <div class="form-group">
                <label class="form-label" for="username">Tên đăng nhập *</label>
                <input type="text" id="username" name="username" class="form-control" placeholder="Tên dùng để đăng nhập..." required value="<?php echo isset($_POST['username']) ? htmlspecialchars($_POST['username']) : ''; ?>">
            </div>

            <div class="form-group">
                <label class="form-label" for="password">Mật khẩu *</label>
                <input type="password" id="password" name="password" class="form-control" placeholder="Tối thiểu 6 ký tự..." required>
            </div>

            <div class="form-group">
                <label class="form-label" for="full_name">Họ và tên</label>
                <input type="text" id="full_name" name="full_name" class="form-control" placeholder="Nhập họ và tên..." value="<?php echo isset($_POST['full_name']) ? htmlspecialchars($_POST['full_name']) : ''; ?>">
            </div>

            <div class="form-group">
                <label class="form-label" for="email">Email *</label>
                <input type="email" id="email" name="email" class="form-control" placeholder="example@gmail.com" required value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>">
            </div>

            <div class="form-group">
                <label class="form-label" for="phone">Số điện thoại</label>
                <input type="text" id="phone" name="phone" class="form-control" placeholder="Nhập số điện thoại..." value="<?php echo isset($_POST['phone']) ? htmlspecialchars($_POST['phone']) : ''; ?>">
            </div>

            <div class="form-group">
                <label class="form-label" for="address">Địa chỉ giao hàng</label>
                <input type="text" id="address" name="address" class="form-control" placeholder="Số nhà, tên đường, tỉnh/thành phố..." value="<?php echo isset($_POST['address']) ? htmlspecialchars($_POST['address']) : ''; ?>">
            </div>

            <button type="submit" class="btn btn-primary btn-block mt-2">Đăng ký</button>
        </form>

        <div class="text-center mt-3">
            <p class="text-muted">Đã có tài khoản? <a href="login.php">Đăng nhập ngay</a></p>
        </div>
    </div>

</body>
</html>