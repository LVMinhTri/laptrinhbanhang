<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Cấu hình URL tuyệt đối giúp nạp file CSS/ảnh chính xác ở mọi cấp thư mục
define('BASE_URL', 'http://localhost/website_banhang/');

// Thông số kết nối cơ sở dữ liệu
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', ''); 
define('DB_NAME', 'website_banhang');
?>