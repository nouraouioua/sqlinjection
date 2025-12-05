-- ================================================
-- VULNERABLE DATABASE SETUP - FOR EDUCATIONAL PURPOSES ONLY
-- SQL Injection Demonstration Database
-- ================================================

-- Create database
CREATE DATABASE IF NOT EXISTS vulnerable_db;
USE vulnerable_db;

-- Drop existing table if it exists
DROP TABLE IF EXISTS users;

-- Create users table
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    email VARCHAR(100),
    role VARCHAR(20) DEFAULT 'user',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Insert sample users with plain text passwords (INSECURE - for demonstration only)
INSERT INTO users (username, password, email, role) VALUES
('admin', 'super_secret_password_123', 'admin@example.com', 'admin'),
('john', 'password123', 'john@example.com', 'user'),
('alice', 'alice2023', 'alice@example.com', 'user'),
('bob', 'bobsecure', 'bob@example.com', 'user'),
('sarah', 'sarah456', 'sarah@example.com', 'moderator');

-- Create additional table for demonstration of UNION attacks
DROP TABLE IF EXISTS secrets;

CREATE TABLE secrets (
    id INT AUTO_INCREMENT PRIMARY KEY,
    secret_name VARCHAR(100),
    secret_value TEXT,
    owner VARCHAR(50)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Insert sensitive data
INSERT INTO secrets (secret_name, secret_value, owner) VALUES
('API_KEY', 'sk-1234567890abcdef', 'admin'),
('DATABASE_PASSWORD', 'MyS3cr3tP@ssw0rd', 'admin'),
('CREDIT_CARD', '4532-1234-5678-9010', 'john'),
('SSN', '123-45-6789', 'alice');

-- Display success message
SELECT 'Database setup completed successfully!' AS message;
SELECT COUNT(*) AS user_count FROM users;
SELECT COUNT(*) AS secret_count FROM secrets;

-- Show sample data
SELECT id, username, email, role FROM users;
