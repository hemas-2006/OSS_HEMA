-- =========================================================
-- Eco Points Smart Recycling Reward System
-- Database Schema (schema.sql)
-- =========================================================
-- HOW TO USE:
-- 1. Open phpMyAdmin (or MySQL command line)
-- 2. Import this file, OR copy-paste this whole script and run it
-- This will create the database, 3 tables, and some sample rows
-- =========================================================

CREATE DATABASE IF NOT EXISTS eco_points_db;
USE eco_points_db;

-- ---------------------------------------------------------
-- Table 1: users
-- Stores every citizen who is registered in the reward system
-- ---------------------------------------------------------
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    phone VARCHAR(15) NOT NULL,
    join_date DATE NOT NULL DEFAULT (CURRENT_DATE)
);

-- ---------------------------------------------------------
-- Table 2: waste_categories
-- Stores the type of recyclable waste and how many eco points
-- are awarded per kg of that waste type. Admin can manage this.
-- ---------------------------------------------------------
CREATE TABLE waste_categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    category_name VARCHAR(50) NOT NULL UNIQUE,
    points_per_kg INT NOT NULL
);

-- ---------------------------------------------------------
-- Table 3: recycling_records
-- Every time a user drops off recyclable waste, one row is
-- created here. This is the MAIN table where full CRUD is
-- demonstrated. It links to users and waste_categories using
-- foreign keys (this is called a relational database design).
-- ---------------------------------------------------------
CREATE TABLE recycling_records (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    category_id INT NOT NULL,
    quantity_kg DECIMAL(6,2) NOT NULL,
    points_earned INT NOT NULL,
    date_submitted DATE NOT NULL DEFAULT (CURRENT_DATE),
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (category_id) REFERENCES waste_categories(id) ON DELETE CASCADE
);

-- ---------------------------------------------------------
-- Sample data so the project shows something the moment
-- you run it (useful for the demo / viva)
-- ---------------------------------------------------------
INSERT INTO waste_categories (category_name, points_per_kg) VALUES
('Plastic', 10),
('Paper', 5),
('Metal', 15),
('Glass', 8),
('E-Waste', 20);

INSERT INTO users (name, email, phone) VALUES
('Arun Kumar', 'arun@example.com', '9876543210'),
('Priya Sharma', 'priya@example.com', '9123456789'),
('Karthik Raja', 'karthik@example.com', '9345678123');

INSERT INTO recycling_records (user_id, category_id, quantity_kg, points_earned, date_submitted) VALUES
(1, 1, 2.5, 25, '2026-07-01'),
(2, 2, 5.0, 25, '2026-07-03'),
(1, 3, 1.0, 15, '2026-07-05'),
(3, 5, 0.5, 10, '2026-07-10');
