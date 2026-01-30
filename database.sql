-- ========================================
-- SMARTSHOP DATABASE STRUCTURE
-- Full E-Commerce Schema (Portfolio Level)
-- ========================================

CREATE DATABASE IF NOT EXISTS smartshop_db;
USE smartshop_db;

-- ================= USERS TABLE =================
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('user', 'admin') DEFAULT 'user',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- ================= CATEGORIES TABLE =================
CREATE TABLE categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL
);

-- ================= PRODUCTS TABLE =================
CREATE TABLE products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(150) NOT NULL,
    description TEXT,
    price DECIMAL(10,2) NOT NULL,
    image VARCHAR(255),
    category_id INT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE SET NULL
);

-- ================= CART TABLE =================
CREATE TABLE cart (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    product_id INT NOT NULL,
    quantity INT DEFAULT 1,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
);

-- ================= ORDERS TABLE =================
CREATE TABLE orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    total_price DECIMAL(10,2),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- ================= SAMPLE DATA (για demo) =================

INSERT INTO categories (name) VALUES
('Electronics'),
('Gaming'),
('Accessories');

INSERT INTO products (name, description, price, category_id) VALUES
('Gaming Mouse', 'High precision RGB mouse', 29.99, 2),
('Mechanical Keyboard', 'Blue switch mechanical keyboard', 79.99, 2),
('USB-C Charger', 'Fast charging adapter', 19.99, 1),
('Headphones', 'Noise cancelling headphones', 59.99, 3);
