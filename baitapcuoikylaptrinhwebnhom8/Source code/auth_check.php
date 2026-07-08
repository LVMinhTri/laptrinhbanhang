<?php
// Nạp cấu hình chung (session_start, BASE_URL, thông số DB...)
// Dùng __DIR__ để luôn đúng đường dẫn dù file này được gọi từ /admin hay từ gốc.
require_once __DIR__ . '/config.php';


function check_login() {
    if (!isset($_SESSION['user_id'])) {
        header("Location: " . BASE_URL . "login.php");
        exit();
    }
}


function check_admin() {
    check_login();
    if ($_SESSION['role'] !== 'admin') {
        
        header("Location: " . BASE_URL . "index.php");
        exit();
    }
}


function get_db_connection() {
    global $pdo;
    if (!isset($pdo)) {
        require_once __DIR__ . '/config/db.php';
    }
    return $pdo;
}
?>