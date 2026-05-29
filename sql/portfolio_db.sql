-- ============================================================
--  portfolio_db.sql
--
--  LOCAL (XAMPP):
--    1. Open phpMyAdmin → create database: portfolio_db
--    2. Select it → Import → upload this file
--
--  LIVE (InfinityFree):
--    1. Log in to InfinityFree → MySQL Databases
--    2. Your database is already created: if0_42024932_portfolio_db
--    3. Click phpMyAdmin next to it → Import → upload this file
--    (The CREATE DATABASE / USE lines are commented out for hosting import)
-- ============================================================

-- Local only — InfinityFree does not allow CREATE DATABASE via SQL
-- CREATE DATABASE IF NOT EXISTS portfolio_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
-- USE portfolio_db;

-- ----------------------------------------------------------
-- TABLE: Customer  (Activity 11 — MySQL Integration)
-- ----------------------------------------------------------
CREATE TABLE IF NOT EXISTS Customer (
    CustomerID   INT AUTO_INCREMENT PRIMARY KEY,
    CustomerName VARCHAR(100)  NOT NULL,
    Email        VARCHAR(150)  NOT NULL,
    Phone        VARCHAR(20)   NOT NULL,
    Address      VARCHAR(200)  NOT NULL
);

-- Your actual data from Activity 11
INSERT INTO Customer (CustomerID, CustomerName, Email, Phone, Address) VALUES
(1, 'Alice Johnson', 'alice.johnson@example.com', '09171234567', '123 Maple Street'),
(2, 'Brian Cruz',    'brian.cruz@example.com',    '09987654321', '456 Oak Avenue'),
(3, 'Sakura Tanaka', 'sakura.tanaka@example.com', '09175551234', '789 Cherry Lane');

-- ----------------------------------------------------------
-- TABLE: users  (Activity 12 — Session Management)
-- username stores the Student ID (e.g. 2023-00898)
-- ----------------------------------------------------------
CREATE TABLE IF NOT EXISTS users (
    id         INT AUTO_INCREMENT PRIMARY KEY,
    username   VARCHAR(50)  NOT NULL UNIQUE,
    password   VARCHAR(255) NOT NULL,
    created_at TIMESTAMP    DEFAULT CURRENT_TIMESTAMP
);

-- Default user: Student ID = 2023-00898 / Password = password
INSERT IGNORE INTO users (username, password) VALUES
('2023-00898', '$2y$12$z9vcCqhiX96FxHtbF9XQcuYyuJ9T2e7Y/DCF6lALMfa6l7n.wNKYW');
