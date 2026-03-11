-- Database Schema for Admin Panel
-- Week 3: Back-End Development - MySQL Database Setup

-- Create Database
CREATE DATABASE IF NOT EXISTS admin_panel;
USE admin_panel;

-- Create Users Table with authentication support
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    full_name VARCHAR(100),
    profile_image VARCHAR(255),
    phone VARCHAR(20),
    address TEXT,
    user_type ENUM('admin', 'user') DEFAULT 'user',
    status ENUM('active', 'inactive') DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Create sample admin user (password: admin123)
INSERT INTO users (username, email, password, full_name, user_type) VALUES 
('admin', 'admin@example.com', '$2y$10$SlFQZYFVsqytr0OxPNb9KuXDrKx8qf.mBfCRLr0jQH8H2Q2Q2Q2Qq', 'Administrator', 'admin');

-- Create audit log table for tracking operations
CREATE TABLE audit_logs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    action VARCHAR(100),
    description TEXT,
    ip_address VARCHAR(45),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
);

-- Create indexes for better query performance
CREATE INDEX idx_username ON users(username);
CREATE INDEX idx_email ON users(email);
CREATE INDEX idx_user_type ON users(user_type);
CREATE INDEX idx_created_at ON users(created_at);

