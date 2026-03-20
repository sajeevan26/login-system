-- ============================================
-- Admin & User Login System - Database Setup
-- ============================================

CREATE DATABASE IF NOT EXISTS login_system;
USE login_system;

-- Users table
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin', 'user') DEFAULT 'user',
    full_name VARCHAR(100),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    last_login TIMESTAMP NULL,
    is_active TINYINT(1) DEFAULT 1
);

-- Insert default admin user (password: Admin@123)
INSERT INTO users (username, email, password, role, full_name) VALUES
('admin', 'admin@example.com', '$2y$12$eImiTXuWVxfM37uY4JANjO3KxF8DHmWJzBd3YGPw3NKQIL0eWFyy2', 'admin', 'System Administrator');

-- Insert default regular user (password: User@123)
INSERT INTO users (username, email, password, role, full_name) VALUES
('john_doe', 'john@example.com', '$2y$12$XzxfhWiCd5YqH7YCNRXm0OoIwfRV0CeQ8fX4bZFiC2NqZJkHkxf3O', 'user', 'John Doe');

-- Note: Generate proper hashes using PHP:
-- Admin: password_hash('Admin@123', PASSWORD_BCRYPT, ['cost' => 12])
-- User:  password_hash('User@123',  PASSWORD_BCRYPT, ['cost' => 12])
