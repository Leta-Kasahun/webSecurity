CREATE DATABASE IF NOT EXISTS web_security_lab CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

USE web_security_lab;

-- Users table for SQL Injection demonstration
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Comments table for XSS demonstration
CREATE TABLE IF NOT EXISTS comments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL,
    comment TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Sample accounts for local testing
INSERT INTO
    users (username, password)
VALUES ('student1', 'student123'),
    ('admin', 'admin123');