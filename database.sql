-- Gift Shop Database Schema
-- Run this in phpMyAdmin or MySQL CLI

CREATE DATABASE IF NOT EXISTS giftshop CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE giftshop;

DROP TABLE IF EXISTS order_items;
DROP TABLE IF EXISTS orders;
DROP TABLE IF EXISTS cart;
DROP TABLE IF EXISTS products;
DROP TABLE IF EXISTS categories;
DROP TABLE IF EXISTS coupons;
DROP TABLE IF EXISTS users;

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    phone VARCHAR(30),
    address TEXT,
    city VARCHAR(80),
    country VARCHAR(80),
    role ENUM('customer','admin') DEFAULT 'customer',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    slug VARCHAR(120) NOT NULL UNIQUE,
    parent_id INT NULL,
    image VARCHAR(255),
    FOREIGN KEY (parent_id) REFERENCES categories(id) ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(200) NOT NULL,
    slug VARCHAR(220) NOT NULL UNIQUE,
    description TEXT,
    price DECIMAL(10,2) NOT NULL,
    sale_price DECIMAL(10,2) NULL,
    stock INT DEFAULT 0,
    category_id INT,
    image VARCHAR(255),
    occasion VARCHAR(60),
    gender ENUM('male','female','unisex') DEFAULT 'unisex',
    featured TINYINT(1) DEFAULT 0,
    meta_title VARCHAR(200),
    meta_description VARCHAR(300),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE SET NULL,
    INDEX idx_category (category_id),
    INDEX idx_featured (featured)
) ENGINE=InnoDB;

CREATE TABLE coupons (
    id INT AUTO_INCREMENT PRIMARY KEY,
    code VARCHAR(50) NOT NULL UNIQUE,
    discount_percent INT NOT NULL,
    expires_at DATE,
    active TINYINT(1) DEFAULT 1
) ENGINE=InnoDB;

CREATE TABLE orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NULL,
    order_number VARCHAR(40) NOT NULL UNIQUE,
    subtotal DECIMAL(10,2) NOT NULL,
    discount DECIMAL(10,2) DEFAULT 0,
    shipping DECIMAL(10,2) DEFAULT 0,
    total DECIMAL(10,2) NOT NULL,
    status ENUM('pending','processing','shipped','delivered','cancelled') DEFAULT 'pending',
    billing_name VARCHAR(150),
    billing_email VARCHAR(150),
    billing_phone VARCHAR(30),
    billing_address TEXT,
    shipping_address TEXT,
    city VARCHAR(80),
    country VARCHAR(80),
    postal_code VARCHAR(20),
    payment_method ENUM('stripe','paypal','cod') DEFAULT 'cod',
    payment_status ENUM('pending','paid','failed','refunded') DEFAULT 'pending',
    payment_ref VARCHAR(150),
    notes TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE order_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT NOT NULL,
    product_id INT,
    product_name VARCHAR(200),
    quantity INT NOT NULL,
    price DECIMAL(10,2) NOT NULL,
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE SET NULL
) ENGINE=InnoDB;

-- Seed categories
INSERT INTO categories (name, slug, parent_id) VALUES
('Gifts & Surprises', 'gifts', NULL),
('Jewelry', 'jewelry', NULL),
('Fashion Accessories', 'accessories', NULL),
('Footwear', 'footwear', NULL),
('Anniversary Gifts', 'anniversary-gifts', 1),
('Birthday Gifts', 'birthday-gifts', 1),
('Love Gifts', 'love-gifts', 1),
('Necklaces', 'necklaces', 2),
('Rings', 'rings', 2),
('Earrings', 'earrings', 2),
('Bracelets', 'bracelets', 2),
('Watches', 'watches', 3),
('Handbags', 'handbags', 3),
('Men Shoes', 'men-shoes', 4),
('Women Shoes', 'women-shoes', 4);

-- NOTE: Run install.php after importing this file to create the admin user with a valid password hash.

-- Sample products
INSERT INTO products (name, slug, description, price, sale_price, stock, category_id, image, occasion, gender, featured) VALUES
('Rose Gold Heart Necklace', 'rose-gold-heart-necklace', 'Elegant rose gold plated heart pendant necklace, perfect for anniversaries and special moments.', 89.99, 69.99, 25, 8, 'necklace1.jpg', 'anniversary', 'female', 1),
('Diamond Engagement Ring', 'diamond-engagement-ring', 'Classic solitaire ring with brilliant cut stone in 925 silver setting.', 299.00, NULL, 10, 9, 'ring1.jpg', 'love', 'female', 1),
('Pearl Drop Earrings', 'pearl-drop-earrings', 'Freshwater pearl drop earrings with sterling silver hooks.', 45.00, 35.00, 40, 10, 'earrings1.jpg', 'birthday', 'female', 0),
('Silver Charm Bracelet', 'silver-charm-bracelet', 'Adjustable silver bracelet with assorted charms.', 55.00, NULL, 30, 11, 'bracelet1.jpg', 'birthday', 'female', 1),
('Mens Classic Leather Watch', 'mens-classic-leather-watch', 'Genuine leather strap, stainless steel case, water resistant.', 129.99, 99.99, 20, 12, 'watch1.jpg', 'anniversary', 'male', 1),
('Ladies Rose Gold Watch', 'ladies-rose-gold-watch', 'Slim profile rose gold watch with mesh band.', 149.00, NULL, 18, 12, 'watch2.jpg', 'birthday', 'female', 1),
('Designer Leather Handbag', 'designer-leather-handbag', 'Premium PU leather tote with detachable strap.', 79.99, 59.99, 35, 13, 'bag1.jpg', NULL, 'female', 1),
('Mens Formal Oxford Shoes', 'mens-formal-oxford', 'Genuine leather formal shoes with rubber sole.', 119.00, NULL, 22, 14, 'shoe1.jpg', NULL, 'male', 0),
('Women Heel Sandals', 'women-heel-sandals', 'Comfortable 3-inch block heel sandals.', 65.00, 49.00, 28, 15, 'shoe2.jpg', NULL, 'female', 0),
('Anniversary Gift Hamper', 'anniversary-gift-hamper', 'Curated hamper with chocolates, candle, and greeting card.', 89.00, 75.00, 15, 5, 'hamper1.jpg', 'anniversary', 'unisex', 1),
('Birthday Surprise Box', 'birthday-surprise-box', 'Themed box with assorted gifts and personalized note.', 65.00, NULL, 20, 6, 'box1.jpg', 'birthday', 'unisex', 0),
('Love Photo Frame Set', 'love-photo-frame-set', 'Set of 3 wooden photo frames with love-themed engraving.', 39.99, 29.99, 50, 7, 'frame1.jpg', 'love', 'unisex', 0);

INSERT INTO coupons (code, discount_percent, expires_at, active) VALUES
('WELCOME10', 10, '2026-12-31', 1),
('LOVE20', 20, '2026-12-31', 1);
