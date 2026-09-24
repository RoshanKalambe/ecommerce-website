-- ============================================================
-- E-Commerce Website — Enhanced Database Setup
-- Database: ecommerce_db
-- ============================================================

-- Step 1: Create the database
CREATE DATABASE IF NOT EXISTS ecommerce_db;

-- Step 2: Select the database
USE ecommerce_db;

-- ============================================================
-- Table 1: categories
-- Product categories for organization
-- ============================================================
CREATE TABLE IF NOT EXISTS categories (
    id          INT           AUTO_INCREMENT PRIMARY KEY,
    name        VARCHAR(50)  NOT NULL UNIQUE,
    description TEXT,
    icon        VARCHAR(50),
    created_at  TIMESTAMP     DEFAULT CURRENT_TIMESTAMP
);

-- ============================================================
-- Table 2: users
-- User accounts for authentication and order tracking
-- ============================================================
CREATE TABLE IF NOT EXISTS users (
    id          INT           AUTO_INCREMENT PRIMARY KEY,
    full_name   VARCHAR(100)  NOT NULL,
    email       VARCHAR(100)  NOT NULL UNIQUE,
    password    VARCHAR(255)  NOT NULL,
    phone       VARCHAR(20),
    address     TEXT,
    created_at  TIMESTAMP     DEFAULT CURRENT_TIMESTAMP,
    updated_at  TIMESTAMP     DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- ============================================================
-- Table 3: products (Enhanced)
-- Stores all products with category and stock management
-- ============================================================
CREATE TABLE IF NOT EXISTS products (
    id          INT           AUTO_INCREMENT PRIMARY KEY,
    name        VARCHAR(100)  NOT NULL,
    description TEXT          NOT NULL,
    price       DECIMAL(10,2) NOT NULL,
    category_id INT,
    stock       INT           DEFAULT 0,
    image       VARCHAR(255),
    featured    BOOLEAN       DEFAULT FALSE,
    created_at  TIMESTAMP     DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE SET NULL
);

-- ============================================================
-- Table 4: cart
-- Shopping cart items for logged-in users
-- ============================================================
CREATE TABLE IF NOT EXISTS cart (
    id          INT           AUTO_INCREMENT PRIMARY KEY,
    user_id     INT           NOT NULL,
    product_id  INT           NOT NULL,
    quantity    INT           DEFAULT 1,
    created_at  TIMESTAMP     DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE,
    UNIQUE KEY unique_cart_item (user_id, product_id)
);

-- ============================================================
-- Table 5: orders (Enhanced)
-- Stores customer orders with status tracking
-- ============================================================
CREATE TABLE IF NOT EXISTS orders (
    id              INT          AUTO_INCREMENT PRIMARY KEY,
    user_id         INT,
    order_number    VARCHAR(50)  NOT NULL UNIQUE,
    total_amount    DECIMAL(10,2) NOT NULL,
    status          ENUM('pending', 'processing', 'shipped', 'delivered', 'cancelled') DEFAULT 'pending',
    customer_name   VARCHAR(100) NOT NULL,
    email           VARCHAR(100) NOT NULL,
    phone           VARCHAR(20),
    shipping_address TEXT        NOT NULL,
    payment_method  VARCHAR(50)  DEFAULT 'cod',
    payment_status  ENUM('pending', 'paid', 'failed') DEFAULT 'pending',
    created_at      TIMESTAMP    DEFAULT CURRENT_TIMESTAMP,
    updated_at      TIMESTAMP    DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
);

-- ============================================================
-- Table 6: order_items
-- Individual items in each order
-- ============================================================
CREATE TABLE IF NOT EXISTS order_items (
    id          INT           AUTO_INCREMENT PRIMARY KEY,
    order_id    INT           NOT NULL,
    product_id  INT           NOT NULL,
    quantity    INT           NOT NULL,
    price       DECIMAL(10,2) NOT NULL,
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
);

-- ============================================================
-- Table 7: order_status_history
-- Track status changes for orders
-- ============================================================
CREATE TABLE IF NOT EXISTS order_status_history (
    id          INT           AUTO_INCREMENT PRIMARY KEY,
    order_id    INT           NOT NULL,
    status      VARCHAR(50)  NOT NULL,
    notes       TEXT,
    created_at  TIMESTAMP     DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE
);

-- ============================================================
-- Insert Categories
-- ============================================================
INSERT INTO categories (name, description, icon) VALUES
('Electronics', 'Latest gadgets and electronic devices', '📱'),
('Fashion', 'Trendy clothing and accessories', '👕'),
('Home & Living', 'Home decor and lifestyle products', '🏠'),
('Sports & Fitness', 'Sports equipment and fitness gear', '⚽'),
('Beauty & Personal Care', 'Skincare, makeup and personal care', '💄'),
('Books & Stationery', 'Books, notebooks and office supplies', '📚'),
('Automotive', 'Car accessories and automotive tools', '🚗'),
('Groceries', 'Daily essentials and food items', '🛒');

-- ============================================================
-- Insert 25+ Diverse Products
-- ============================================================

-- Electronics Products
INSERT INTO products (name, description, price, category_id, stock, image, featured) VALUES
('Wireless Bluetooth Headphones', 'Over-ear noise-cancelling headphones with 30-hour battery life and premium sound quality.', 1299.00, 1, 50, 'https://images.unsplash.com/photo-1505740420928-5e560c06d30e?w=500&q=80', TRUE),
('Mechanical Gaming Keyboard', 'RGB backlit mechanical keyboard with tactile switches, anti-ghosting and detachable wrist rest.', 2499.00, 1, 35, 'https://images.unsplash.com/photo-1541140532154-b024d705b90a?w=500&q=80', TRUE),
('Smart Fitness Watch', 'Tracks steps, heart rate, sleep, and notifications. Water-resistant with a 7-day battery.', 3999.00, 1, 40, 'https://images.unsplash.com/photo-1523275335684-37898b6baf30?w=500&q=80', TRUE),
('Portable Power Bank 20000mAh', 'Fast-charging power bank with dual USB-A and USB-C ports. Charges 3 devices simultaneously.', 1799.00, 1, 60, 'https://images.unsplash.com/photo-1609091839311-d5365f9ff1c5?w=500&q=80', FALSE),
('HD Webcam 1080p', 'Full HD webcam with built-in microphone, auto-focus, and plug-and-play USB setup.', 999.00, 1, 45, 'https://images.unsplash.com/photo-1593642632559-0c6d3fc62b89?w=500&q=80', FALSE),
('Wireless Earbuds Pro', 'True wireless earbuds with active noise cancellation, 24-hour battery life, and premium sound.', 2199.00, 1, 55, 'https://images.unsplash.com/photo-1590658268037-6bf12165a8df?w=500&q=80', TRUE),
('Smart TV 43-inch 4K', 'Ultra HD Smart TV with HDR support, built-in streaming apps, and voice control.', 24999.00, 1, 20, 'https://images.unsplash.com/photo-1593359677879-a4bb92f829d1?w=500&q=80', FALSE),
('Laptop Stand Aluminum', 'Ergonomic aluminum laptop stand with adjustable height and cooling ventilation.', 899.00, 1, 70, 'https://images.unsplash.com/photo-1527864550417-7fd91fc51a46?w=500&q=80', FALSE);

-- Fashion Products
INSERT INTO products (name, description, price, category_id, stock, image, featured) VALUES
('Classic Cotton T-Shirt', 'Premium cotton t-shirt with comfortable fit and durable fabric. Available in multiple colors.', 499.00, 2, 100, 'https://images.unsplash.com/photo-1521572163474-6864f9cf17ab?w=500&q=80', TRUE),
('Denim Jacket Slim Fit', 'Stylish slim-fit denim jacket with premium quality denim and modern design.', 1999.00, 2, 45, 'https://images.unsplash.com/photo-1576995853123-5a10305d93c0?w=500&q=80', FALSE),
('Running Shoes Pro', 'Lightweight running shoes with cushioned sole and breathable mesh upper.', 2499.00, 2, 60, 'https://images.unsplash.com/photo-1542291026-7eec264c27ff?w=500&q=80', TRUE),
('Leather Wallet Premium', 'Genuine leather wallet with multiple card slots and RFID protection.', 799.00, 2, 80, 'https://images.unsplash.com/photo-1627123424574-724758594e93?w=500&q=80', FALSE),
('Sunglasses Aviator', 'Classic aviator sunglasses with UV protection and polarized lenses.', 1299.00, 2, 55, 'https://images.unsplash.com/photo-1572635196237-14b3f281503f?w=500&q=80', FALSE);

-- Home & Living Products
INSERT INTO products (name, description, price, category_id, stock, image, featured) VALUES
('Memory Foam Pillow', 'Orthopedic memory foam pillow for better sleep and neck support.', 999.00, 3, 40, 'https://images.unsplash.com/photo-1592789705501-f9ae4278a9c9?w=500&q=80', TRUE),
('LED Desk Lamp', 'Adjustable LED desk lamp with multiple brightness levels and USB charging port.', 1299.00, 3, 50, 'https://images.unsplash.com/photo-1507473885765-e6ed057f782c?w=500&q=80', FALSE),
('Ceramic Plant Pot Set', 'Set of 3 ceramic plant pots with drainage holes and saucers.', 899.00, 3, 35, 'https://images.unsplash.com/photo-1485955900006-10f4d324d411?w=500&q=80', FALSE),
('Aroma Diffuser Essential', 'Ultrasonic aroma diffuser with LED lights and auto shut-off.', 1499.00, 3, 45, 'https://images.unsplash.com/photo-1602928321679-560bb453f190?w=500&q=80', FALSE);

-- Sports & Fitness Products
INSERT INTO products (name, description, price, category_id, stock, image, featured) VALUES
('Yoga Mat Premium', 'Extra thick yoga mat with non-slip surface and carrying strap.', 799.00, 4, 60, 'https://images.unsplash.com/photo-1601925260368-ae2f83cf8b7f?w=500&q=80', TRUE),
('Resistance Bands Set', 'Set of 5 resistance bands with different strength levels for home workouts.', 499.00, 4, 80, 'https://images.unsplash.com/photo-1598289431512-b97b0917affc?w=500&q=80', FALSE),
('Dumbbell Set 5kg', 'Pair of 5kg dumbbells with comfortable grip and durable coating.', 1499.00, 4, 40, 'https://images.unsplash.com/photo-1534438327276-14e5300c3a48?w=500&q=80', FALSE);

-- Beauty & Personal Care Products
INSERT INTO products (name, description, price, category_id, stock, image, featured) VALUES
('Face Serum Vitamin C', 'Brightening vitamin C serum with hyaluronic acid for glowing skin.', 899.00, 5, 50, 'https://images.unsplash.com/photo-1620916566398-39f1143ab7be?w=500&q=80', TRUE),
('Lipstick Matte Collection', 'Set of 3 matte lipsticks in popular shades with long-lasting formula.', 699.00, 5, 70, 'https://images.unsplash.com/photo-1586495777744-4413f21062fa?w=500&q=80', FALSE),
('Hair Dryer Professional', 'Professional hair dryer with ionic technology and multiple heat settings.', 1999.00, 5, 35, 'https://images.unsplash.com/photo-1522338140262-f46f5913618a?w=500&q=80', FALSE);

-- Books & Stationery Products
INSERT INTO products (name, description, price, category_id, stock, image, featured) VALUES
('Premium Notebook Set', 'Set of 3 premium notebooks with premium paper and elegant covers.', 599.00, 6, 90, 'https://images.unsplash.com/photo-1531346878377-a5be20888c57?w=500&q=80', TRUE),
('Fountain Pen Classic', 'Classic fountain pen with smooth nib and elegant design.', 1299.00, 6, 40, 'https://images.unsplash.com/photo-1585336261022-680e295ce3fe?w=500&q=80', FALSE);

-- Automotive Products
INSERT INTO products (name, description, price, category_id, stock, image, featured) VALUES
('Car Phone Mount', 'Universal car phone mount with 360-degree rotation and strong suction cup.', 499.00, 7, 100, 'https://images.unsplash.com/photo-1558618666-fcd25c85cd64?w=500&q=80', TRUE),
('LED Interior Lights', 'LED interior car lights with multiple colors and remote control.', 799.00, 7, 60, 'https://images.unsplash.com/photo-1552519507-da3b142c6e3d?w=500&q=80', FALSE);

-- Groceries Products
INSERT INTO products (name, description, price, category_id, stock, image, featured) VALUES
('Organic Green Tea', 'Premium organic green tea leaves with natural antioxidants.', 399.00, 8, 80, 'https://images.unsplash.com/photo-1556679343-c7306c1976bc?w=500&q=80', TRUE),
('Himalayan Pink Salt', 'Pure Himalayan pink salt with essential minerals for cooking.', 299.00, 8, 120, 'https://images.unsplash.com/photo-1599940824399-b87987ced72a?w=500&q=80', FALSE);
