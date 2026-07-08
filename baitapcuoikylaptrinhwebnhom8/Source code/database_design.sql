-- =====================================================
-- DATABASE: website_banhang
-- Thiet ke CSDL cho Website ban hang co ban
-- PHP + MySQL
-- =====================================================

CREATE DATABASE IF NOT EXISTS website_banhang CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE website_banhang;

-- ----------------------------
-- Bang: users (tai khoan nguoi dung)
-- ----------------------------
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,        -- luu password_hash(), khong luu plain text
    full_name VARCHAR(100),
    email VARCHAR(100) NOT NULL UNIQUE,
    phone VARCHAR(15),
    address VARCHAR(255),
    role ENUM('customer','admin') NOT NULL DEFAULT 'customer',
    status ENUM('active','locked') NOT NULL DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ----------------------------
-- Bang: categories (danh muc san pham)
-- ----------------------------
CREATE TABLE categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    category_name VARCHAR(100) NOT NULL,
    description TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ----------------------------
-- Bang: products (san pham)
-- ----------------------------
CREATE TABLE products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    category_id INT,
    product_name VARCHAR(150) NOT NULL,
    description TEXT,
    price DECIMAL(12,2) NOT NULL DEFAULT 0,
    stock_quantity INT NOT NULL DEFAULT 0,
    image VARCHAR(255),
    status ENUM('active','hidden') NOT NULL DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE SET NULL
) ENGINE=InnoDB;

-- ----------------------------
-- Bang: cart (gio hang)
-- ----------------------------
CREATE TABLE cart (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    product_id INT NOT NULL,
    quantity INT NOT NULL DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY unique_cart_item (user_id, product_id), -- 1 user + 1 product chi co 1 dong, tang quantity khi them lai
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ----------------------------
-- Bang: orders (don hang)
-- ----------------------------
CREATE TABLE orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NULL,                      -- NULL = don hang cua khach (khong dang nhap)
    order_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    total_amount DECIMAL(12,2) NOT NULL DEFAULT 0,
    status ENUM('pending','processing','shipping','completed','cancelled') NOT NULL DEFAULT 'pending',
    receiver_name VARCHAR(100),
    shipping_address VARCHAR(255),
    shipping_phone VARCHAR(15),
    payment_method ENUM('cod','bank_transfer') NOT NULL DEFAULT 'cod',
    note TEXT,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB;

-- ----------------------------
-- Bang: order_details (chi tiet don hang)
-- ----------------------------
CREATE TABLE order_details (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT NOT NULL,
    product_id INT NOT NULL,
    quantity INT NOT NULL,
    price DECIMAL(12,2) NOT NULL,          -- gia tai thoi diem mua, khong lay gia hien tai cua product
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id)
) ENGINE=InnoDB;

-- ----------------------------
-- Bang: reviews (danh gia san pham) - bo sung, KHONG bat buoc
-- Co the bo qua neu nhom muon lam don gian, chi can xoa bang nay
-- ----------------------------
CREATE TABLE reviews (
    id INT AUTO_INCREMENT PRIMARY KEY,
    product_id INT NOT NULL,
    user_id INT NOT NULL,
    rating TINYINT NOT NULL CHECK (rating BETWEEN 1 AND 5),
    comment TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- =====================================================
-- DU LIEU MAU
-- =====================================================

-- Tai khoan admin: KHONG duoc dien password thuong vao day.
-- Chay doan PHP sau de tao hash roi paste vao cho '<PASTE_HASH_HERE>':
--   <?php echo password_hash('admin123', PASSWORD_DEFAULT); ?>
INSERT INTO users (username, password, full_name, email, role) VALUES
('admin', '<PASTE_HASH_HERE>', 'Quan tri vien', 'admin@example.com', 'admin');

-- Danh muc mau
INSERT INTO categories (category_name, description) VALUES
('Dien thoai', 'Cac loai dien thoai di dong'),
('Laptop', 'May tinh xach tay'),
('Phu kien', 'Phu kien cong nghe');

-- San pham mau
INSERT INTO products (category_id, product_name, description, price, stock_quantity, image) VALUES
(1, 'OPPO Reno16F 5G 8GB/128GB', 'Điện thoại OPPO Reno16F 5G chính hãng', 11499000, 50, 'oppo_reno16f.jpg'),
(1, 'iPhone 15 128GB', 'Điện thoại Apple iPhone 15 128GB', 17990000, 50, 'iphone15.jpg'),
(1, 'Vivo V70 FE 5G 8GB/256GB', 'Điện thoại Vivo V70 FE 5G', 13990000, 50, 'vivo_v70_fe.jpg'),
(1, 'Samsung Galaxy S26 Ultra 5G 12GB/256GB', 'Điện thoại Samsung Galaxy S26 Ultra 5G', 24099000, 50, 'samsung_s26_ultra.jpg'),
(1, 'Xiaomi 17T 5G 12GB/256GB', 'Điện thoại Xiaomi 17T 5G', 18090000, 50, 'xiaomi_17t.jpg'),
(2, 'MacBook Air M2', 'Laptop Apple MacBook Air chip M2', 19990000, 30, 'macbook_air_m2.jpg'),
(2, 'Laptop Acer Aspire Lite 14 AI AL14-53P-5387', 'Laptop Acer Aspire Lite 14 AI Ultra5 115U', 21090000, 20, 'acer_aspire_lite.jpg'), 
(2, 'Laptop Lenovo Gaming LOQ Essential 15ARP10E', 'Laptop Lenovo Gaming LOQ Essential Ryzen 7', 28190000, 10, 'lenovo_loq.jpg'),
(2, 'Laptop Asus Vivobook X1607CA-MB980W', 'Laptop Asus Vivobook Ultra 5', 21290000, 20, 'asus_vivobook.jpg'),
(2, 'Laptop HP OmniBook 5 AI 16-af1048TU', 'Laptop HP OmniBook 5 AI Ultra 5', 25390000, 15, 'hp_omnibook.jpg'),
(3, 'Củ sạc nhanh Samsung 60W Type C - T6010', 'Củ sạc nhanh Samsung 60W', 450000, 100, 'sac_samsung_60w.jpg'), 
(3, 'Chuột không dây Logitech M196', 'Chuột không dây Logitech M196', 200000, 150, 'logitech_m196.jpg'),
(3, 'Tai nghe Bluetooth choàng đầu JBL Tune 520BT', 'Tai nghe Bluetooth JBL Tune 520BT', 999000, 80, 'jbl_tune_520bt.jpg'),
(3, 'Pin sạc dự phòng 20000mAh Devia 10.5W', 'Pin sạc dự phòng Devia 20000mAh', 299000, 100, 'pin_devia.jpg'),
(3, 'Camera hành động DJI Osmo Pocket 3 Creator Combo', 'Camera hành động DJI Osmo Pocket 3', 12800000, 10, 'dji_osmo_pocket3.jpg');
