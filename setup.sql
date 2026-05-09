-- ============================================================
-- Cozy Boba — Complete Database Setup
-- Run this in phpMyAdmin or MySQL CLI before launching the app
-- ============================================================

CREATE DATABASE IF NOT EXISTS cozyboba
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE cozyboba;

-- ── ORDERS TEMP (Queue / Pending Orders) ──────────────────────
CREATE TABLE IF NOT EXISTS orders_temp (
    id            INT AUTO_INCREMENT PRIMARY KEY,
    invoice_no    VARCHAR(25) NOT NULL,
    customer_name VARCHAR(100) NOT NULL,
    status        ENUM('Pending','Making','Ready','Served','Cancelled') DEFAULT 'Pending',
    notes         TEXT,
    created_at    TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at    TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    UNIQUE KEY uq_invoice (invoice_no)
);

-- ── ORDER ITEMS (Multiple items per invoice) ───────────────────
CREATE TABLE IF NOT EXISTS order_items (
    id            INT AUTO_INCREMENT PRIMARY KEY,
    invoice_no    VARCHAR(25) NOT NULL,
    category      VARCHAR(50) NOT NULL DEFAULT 'Milk Tea',
    item_name     VARCHAR(100) NOT NULL,
    size          VARCHAR(20),
    toppings      VARCHAR(200),
    addons        VARCHAR(200),
    unit_price    DECIMAL(10,2) NOT NULL DEFAULT 0,
    quantity      INT NOT NULL DEFAULT 1,
    item_total    DECIMAL(10,2) NOT NULL DEFAULT 0,
    INDEX (invoice_no)
);

-- ── ORDER LOGS (Completed Transactions) ───────────────────────
CREATE TABLE IF NOT EXISTS order_logs (
    id            INT AUTO_INCREMENT PRIMARY KEY,
    invoice_no    VARCHAR(25) NOT NULL,
    customer_name VARCHAR(100) NOT NULL,
    grand_total   DECIMAL(10,2) NOT NULL DEFAULT 0,
    final_status  ENUM('Served','Cancelled') DEFAULT 'Served',
    items_summary TEXT,
    created_at    TIMESTAMP,
    completed_at  TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- ── INVENTORY ─────────────────────────────────────────────────
CREATE TABLE IF NOT EXISTS inventory (
    id            INT AUTO_INCREMENT PRIMARY KEY,
    ingredient    VARCHAR(100) NOT NULL,
    unit          VARCHAR(20) DEFAULT 'pcs',
    stock_level   DECIMAL(10,2) DEFAULT 0,
    min_stock     DECIMAL(10,2) DEFAULT 10,
    cost_per_unit DECIMAL(10,2) DEFAULT 0,
    last_updated  TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- ── SEED INVENTORY ────────────────────────────────────────────
INSERT IGNORE INTO inventory (ingredient, unit, stock_level, min_stock, cost_per_unit) VALUES
('Tapioca Pearls',      'cups',    50,  10, 5.00),
('Fresh Milk',          'liters',  20,  5,  45.00),
('Black Tea Base',      'liters',  15,  3,  30.00),
('Matcha Powder',       'grams',   500, 50, 2.50),
('Taro Powder',         'grams',   500, 50, 2.00),
('Chocolate Syrup',     'bottles', 10,  2,  120.00),
('Strawberry Syrup',    'bottles', 10,  2,  110.00),
('Mango Puree',         'liters',  8,   2,  90.00),
('Caramel Syrup',       'bottles', 8,   2,  100.00),
('Cheese Powder',       'grams',   300, 30, 3.50),
('Coconut Jelly',       'cups',    30,  5,  8.00),
('Pudding Mix',         'grams',   400, 50, 4.00),
('Grass Jelly',         'cups',    25,  5,  7.00),
('Lychee Popping Boba', 'cups',    20,  5,  12.00),
('Sugar',               'kg',      10,  2,  55.00),
('Ice',                 'kg',      30,  5,  8.00),
('Pizza Dough',         'pcs',     20,  5,  35.00),
('Pizza Sauce',         'liters',  5,   1,  80.00),
('Mozzarella Cheese',   'kg',      8,   2,  250.00),
('Tortilla Chips',      'bags',    15,  3,  60.00),
('Nacho Cheese Sauce',  'cans',    10,  2,  90.00),
('Donut Mix',           'kg',      5,   1,  120.00),
('Donut Glaze',         'liters',  3,   1,  80.00);
