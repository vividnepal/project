-- E-Commerce Database Schema
-- Run: mysql -u root -p < init_db.sql

CREATE DATABASE IF NOT EXISTS ecommerce CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE ecommerce;

-- ============================================================
-- USERS
-- ============================================================
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    reset_token VARCHAR(64) DEFAULT NULL,
    reset_expires DATETIME DEFAULT NULL,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ============================================================
-- CATEGORIES
-- ============================================================
CREATE TABLE IF NOT EXISTS categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ============================================================
-- PRODUCTS
-- ============================================================
CREATE TABLE IF NOT EXISTS products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    category_id INT DEFAULT NULL,
    name VARCHAR(200) NOT NULL,
    description TEXT,
    price DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    stock INT NOT NULL DEFAULT 0,
    image VARCHAR(255) DEFAULT 'https://via.placeholder.com/400x300?text=Product',
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE SET NULL
) ENGINE=InnoDB;

-- ============================================================
-- ORDERS
-- ============================================================
CREATE TABLE IF NOT EXISTS orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT DEFAULT NULL,
    user_name VARCHAR(100) NOT NULL,
    user_email VARCHAR(150) NOT NULL,
    total DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    status ENUM('pending','processing','shipped','delivered','cancelled') DEFAULT 'pending',
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB;

-- ============================================================
-- ORDER ITEMS
-- ============================================================
CREATE TABLE IF NOT EXISTS order_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT NOT NULL,
    product_id INT NOT NULL,
    price DECIMAL(10,2) NOT NULL,
    qty INT NOT NULL DEFAULT 1,
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ============================================================
-- SEED DATA
-- ============================================================
INSERT INTO categories (name) VALUES
('Electronics'),
('Clothing'),
('Books'),
('Home & Kitchen');

INSERT INTO products (category_id, name, description, price, stock, image) VALUES
(1, 'Wireless Bluetooth Headphones', 'Premium noise-cancelling wireless headphones with 30-hour battery life.', 79.99, 25, 'assets/images/products/headphones.jpg'),
(1, 'Smartphone Stand', 'Adjustable aluminum phone stand for desk use.', 19.99, 50, 'assets/images/products/phone-stand.jpg'),
(1, 'USB-C Hub 7-in-1', 'Multi-port USB-C hub with HDMI, USB 3.0, SD card reader.', 34.99, 40, 'assets/images/products/usb-hub.jpg'),
(2, 'Classic White T-Shirt', '100% organic cotton crew-neck t-shirt.', 14.99, 100, 'assets/images/products/tshirt.jpg'),
(2, 'Denim Jacket', 'Vintage-wash denim jacket with button closure.', 49.99, 30, 'assets/images/products/denim-jacket.jpg'),
(2, 'Running Sneakers', 'Lightweight breathable running shoes.', 64.99, 3, 'assets/images/products/sneakers.jpg'),
(3, 'PHP & MySQL Web Development', 'Comprehensive guide to building web apps with PHP and MySQL.', 29.99, 15, 'assets/images/products/php-book.jpg'),
(3, 'JavaScript: The Good Parts', 'A deep dive into the elegant parts of JavaScript.', 24.99, 20, 'assets/images/products/js-book.jpg'),
(4, 'Stainless Steel Water Bottle', 'Double-wall insulated 750 ml water bottle.', 22.99, 60, 'assets/images/products/water-bottle.jpg'),
(4, 'Ceramic Coffee Mug', 'Hand-crafted 350 ml ceramic mug.', 12.99, 4, 'assets/images/products/coffee-mug.jpg'),
(4, 'LED Desk Lamp', 'Adjustable LED desk lamp with USB charging port.', 39.99, 18, 'assets/images/products/desk-lam.jpg'),
(1, 'Portable Bluetooth Speaker', 'Waterproof speaker with 12-hour battery.', 44.99, 2, 'assets/images/products/speaker.jpg');

-- Demo admin user (password: admin123)
INSERT INTO users (name, email, password) VALUES
('Admin User', 'admin@example.com', '$2y$12$8LHyEgTCt9dFQ12wSu4JgOAEcSnb1Hi7mbdgF7O4.gCOxNfzuE5Ce');
