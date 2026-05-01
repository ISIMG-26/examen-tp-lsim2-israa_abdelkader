-- MySQL Database Script for Bookstore E-commerce
-- Create the bookstore database and tables

-- Drop existing database if it exists
DROP DATABASE IF EXISTS bookstore;

-- Create the bookstore database
CREATE DATABASE bookstore;
USE bookstore;

-- Users table: stores customer information
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    role ENUM('user', 'admin') DEFAULT 'user',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Products table: stores book information
CREATE TABLE products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    description TEXT NOT NULL,
    price DECIMAL(10, 2) NOT NULL,
    stock INT NOT NULL DEFAULT 0,
    category VARCHAR(50) NOT NULL,
    image_url VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Cart table: stores shopping cart items
CREATE TABLE cart (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    product_id INT NOT NULL,
    quantity INT NOT NULL DEFAULT 1,
    added_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Insert 10+ sample products across 3 categories (Fiction, Science, History)
INSERT INTO products (name, description, price, stock, category, image_url) VALUES
-- Fiction Books
('The Great Gatsby', 'A classic American novel about wealth, love, and the American Dream in the Jazz Age.', 12.99, 50, 'Fiction', 'https://via.placeholder.com/200x300?text=Great+Gatsby'),
('1984', 'A dystopian masterpiece exploring totalitarianism and the power of government control.', 14.99, 45, 'Fiction', 'https://via.placeholder.com/200x300?text=1984'),
('To Kill a Mockingbird', 'A gripping tale of racial injustice and childhood innocence in the American South.', 11.99, 60, 'Fiction', 'https://via.placeholder.com/200x300?text=Mockingbird'),
('Pride and Prejudice', 'A romantic novel of manners and marriage in Georgian England.', 10.99, 55, 'Fiction', 'https://via.placeholder.com/200x300?text=Pride+Prejudice'),

-- Science Books
('A Brief History of Time', 'An exploration of space and time by renowned physicist Stephen Hawking.', 16.99, 35, 'Science', 'https://via.placeholder.com/200x300?text=History+of+Time'),
('The Selfish Gene', 'Richard Dawkins explores evolution through the lens of genes as the unit of selection.', 15.99, 40, 'Science', 'https://via.placeholder.com/200x300?text=Selfish+Gene'),
('Cosmos', 'Carl Sagan''s journey through space, time, and the nature of the universe.', 18.99, 30, 'Science', 'https://via.placeholder.com/200x300?text=Cosmos'),

-- History Books
('The Silk Road', 'A fascinating account of the ancient trade routes connecting civilizations.', 19.99, 25, 'History', 'https://via.placeholder.com/200x300?text=Silk+Road'),
('A History of Ancient Egypt', 'Comprehensive exploration of one of humanity''s greatest civilizations.', 17.99, 28, 'History', 'https://via.placeholder.com/200x300?text=Ancient+Egypt'),
('The Fall of the Roman Empire', 'An in-depth analysis of the decline and fall of Rome.', 21.99, 20, 'History', 'https://via.placeholder.com/200x300?text=Roman+Empire'),
('Churchill: A Biography', 'A detailed biography of the legendary British Prime Minister.', 24.99, 15, 'History', 'https://via.placeholder.com/200x300?text=Churchill');

-- Insert admin user
INSERT INTO users (name, email, password, role) VALUES
('Admin', 'admin@bookstore.com', '$2y$10$eImiTXuWVxfaHNYY.KHLCeLf.L.xgEGJ5ZqNs.Y5IdV.MN0bU8oKi', 'admin');
