<?php
/**
 * Automatic Database Setup Script
 * Creates the bookstore database and tables
 * Run this once: php setup.php
 */

$host = 'localhost';
$user = 'root';
$pass = '';

echo "🔧 Setting up Bookstore Database...\n";
echo "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━\n\n";

// Connect to MySQL without selecting a database
$conn = new mysqli($host, $user, $pass);

if ($conn->connect_error) {
    die("❌ Connection failed: " . $conn->connect_error . "\n");
}

echo "✅ Connected to MySQL\n\n";

// Drop existing database if it exists
echo "🗑️  Dropping existing 'bookstore' database if it exists...\n";
if ($conn->query("DROP DATABASE IF EXISTS bookstore")) {
    echo "✅ Old database cleaned up\n\n";
} else {
    echo "⚠️  Warning: " . $conn->error . "\n\n";
}

// Create database
echo "📦 Creating 'bookstore' database...\n";
if ($conn->query("CREATE DATABASE bookstore CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci")) {
    echo "✅ Database created\n\n";
} else {
    die("❌ Failed to create database: " . $conn->error . "\n");
}

// Select the database
$conn->select_db('bookstore');

// Create users table
echo "👤 Creating 'users' table...\n";
$usersSQL = "
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
";

if ($conn->query($usersSQL)) {
    echo "✅ Users table created\n\n";
} else {
    die("❌ Failed to create users table: " . $conn->error . "\n");
}

// Create products table
echo "📚 Creating 'products' table...\n";
$productsSQL = "
CREATE TABLE products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    description TEXT NOT NULL,
    price DECIMAL(10, 2) NOT NULL,
    stock INT NOT NULL DEFAULT 0,
    category VARCHAR(50) NOT NULL,
    image_url VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
";

if ($conn->query($productsSQL)) {
    echo "✅ Products table created\n\n";
} else {
    die("❌ Failed to create products table: " . $conn->error . "\n");
}

// Create cart table
echo "🛒 Creating 'cart' table...\n";
$cartSQL = "
CREATE TABLE cart (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    product_id INT NOT NULL,
    quantity INT NOT NULL DEFAULT 1,
    added_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
";

if ($conn->query($cartSQL)) {
    echo "✅ Cart table created\n\n";
} else {
    die("❌ Failed to create cart table: " . $conn->error . "\n");
}

// Insert sample products
echo "📖 Inserting 11 sample books...\n";
$productsInsert = "
INSERT INTO products (name, description, price, stock, category, image_url) VALUES
('The Great Gatsby', 'A classic American novel about wealth, love, and the American Dream in the Jazz Age.', 12.99, 50, 'Fiction', 'https://via.placeholder.com/200x300?text=Great+Gatsby'),
('1984', 'A dystopian masterpiece exploring totalitarianism and the power of government control.', 14.99, 45, 'Fiction', 'https://via.placeholder.com/200x300?text=1984'),
('To Kill a Mockingbird', 'A gripping tale of racial injustice and childhood innocence in the American South.', 11.99, 60, 'Fiction', 'https://via.placeholder.com/200x300?text=Mockingbird'),
('Pride and Prejudice', 'A romantic novel of manners and marriage in Georgian England.', 10.99, 55, 'Fiction', 'https://via.placeholder.com/200x300?text=Pride+Prejudice'),
('A Brief History of Time', 'An exploration of space and time by renowned physicist Stephen Hawking.', 16.99, 35, 'Science', 'https://via.placeholder.com/200x300?text=History+of+Time'),
('The Selfish Gene', 'Richard Dawkins explores evolution through the lens of genes as the unit of selection.', 15.99, 40, 'Science', 'https://via.placeholder.com/200x300?text=Selfish+Gene'),
('Cosmos', 'Carl Sagan''s journey through space, time, and the nature of the universe.', 18.99, 30, 'Science', 'https://via.placeholder.com/200x300?text=Cosmos'),
('The Silk Road', 'A fascinating account of the ancient trade routes connecting civilizations.', 19.99, 25, 'History', 'https://via.placeholder.com/200x300?text=Silk+Road'),
('A History of Ancient Egypt', 'Comprehensive exploration of one of humanity''s greatest civilizations.', 17.99, 28, 'History', 'https://via.placeholder.com/200x300?text=Ancient+Egypt'),
('The Fall of the Roman Empire', 'An in-depth analysis of the decline and fall of Rome.', 21.99, 20, 'History', 'https://via.placeholder.com/200x300?text=Roman+Empire'),
('Churchill: A Biography', 'A detailed biography of the legendary British Prime Minister.', 24.99, 15, 'History', 'https://via.placeholder.com/200x300?text=Churchill')
";

if ($conn->query($productsInsert)) {
    echo "✅ 11 sample books inserted\n\n";
} else {
    die("❌ Failed to insert products: " . $conn->error . "\n");
}

// Verify setup
echo "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━\n";
echo "🎉 DATABASE SETUP COMPLETE!\n";
echo "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━\n\n";

// Show statistics
$userCount = $conn->query("SELECT COUNT(*) as count FROM users")->fetch_assoc();
$productCount = $conn->query("SELECT COUNT(*) as count FROM products")->fetch_assoc();
$cartCount = $conn->query("SELECT COUNT(*) as count FROM cart")->fetch_assoc();

echo "📊 Database Statistics:\n";
echo "   • Database: bookstore\n";
echo "   • Users: " . $userCount['count'] . "\n";
echo "   • Products: " . $productCount['count'] . "\n";
echo "   • Cart items: " . $cartCount['count'] . "\n\n";

echo "✅ Ready to start the web server!\n\n";
echo "Run this command:\n";
echo "   php -S localhost:8000\n\n";
echo "Then visit: http://localhost:8000\n";

$conn->close();
?>
