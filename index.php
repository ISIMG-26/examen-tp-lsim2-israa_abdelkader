<?php
/**
 * Home Page (Index)
 * Displays featured books and navigation to store
 * Shows 6 featured products from database
 */
session_start();
require_once 'back/db.php';

// Fetch 6 featured products (random selection)
$stmt = $conn->prepare("
    SELECT id, name, description, price, stock, category, image_url
    FROM products
    ORDER BY RAND()
    LIMIT 6
");
$stmt->execute();
$result = $stmt->get_result();
$featuredProducts = $result->fetch_all(MYSQLI_ASSOC);
$stmt->close();

// Get statistics
$statsStmt = $conn->prepare("SELECT COUNT(*) as total FROM products");
$statsStmt->execute();
$statsResult = $statsStmt->get_result();
$stats = $statsResult->fetch_assoc();
$totalBooks = $stats['total'];
$statsStmt->close();

// Get cart count if user is logged in
$cartCount = 0;
if (isset($_SESSION['user_id'])) {
    $stmt = $conn->prepare("SELECT SUM(quantity) as total FROM cart WHERE user_id = ?");
    $stmt->bind_param("i", $_SESSION['user_id']);
    $stmt->execute();
    $result = $stmt->get_result();
    $row = $result->fetch_assoc();
    $cartCount = $row['total'] ?? 0;
    $stmt->close();
}

$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bookstore - Online Book Shop</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <!-- Header Navigation -->
    <header>
        <div class="header-container">
            <div class="logo">📚 Bookstore</div>
            <nav>
                <a href="index.php">Home</a>
                <a href="html/products.php">Products</a>
                <?php if (isset($_SESSION['user_id'])): ?>
                    <div class="nav-right">
                        <span class="user-info">Welcome, <?php echo htmlspecialchars($_SESSION['user_name']); ?></span>
                        <a href="html/cart.php" class="auth-link">🛒 Cart (<?php echo $cartCount; ?>)</a>
                        <button class="logout-btn" onclick="logout()">Logout</button>
                    </div>
                <?php else: ?>
                    <div class="nav-right">
                        <a href="html/auth.php" class="auth-link">Login</a>
                    </div>
                <?php endif; ?>
            </nav>
        </div>
    </header>

    <main>
        <!-- Hero Section -->
        <section class="hero" style="
            background: linear-gradient(135deg, #1a3a52 0%, #ff9f43 100%);
            color: white;
            padding: 4rem 2rem;
            border-radius: 8px;
            margin-bottom: 3rem;
            text-align: center;
        ">
            <div style="max-width: 1200px; margin: 0 auto;">
                <h1 style="color: white; margin-bottom: 1rem;">Welcome to Bookstore</h1>
                <p style="font-size: 1.2rem; margin-bottom: 2rem;">
                    Discover thousands of books across all genres. Find your next favorite read today!
                </p>
                <?php if (!isset($_SESSION['user_id'])): ?>
                    <a href="html/auth.php" class="btn btn-primary">Get Started</a>
                <?php else: ?>
                    <a href="html/products.php" class="btn btn-primary">Browse Books</a>
                <?php endif; ?>
            </div>
        </section>

        <!-- Statistics Section -->
        <section style="margin-bottom: 3rem;">
            <div style="
                display: grid;
                grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
                gap: 2rem;
                max-width: 1200px;
                margin: 0 auto;
            ">
                <div style="
                    background: white;
                    padding: 2rem;
                    border-radius: 8px;
                    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
                    text-align: center;
                ">
                    <div style="font-size: 2.5rem; color: #ff9f43; font-weight: bold;">
                        <?php echo $totalBooks; ?>+
                    </div>
                    <p style="color: #666; margin-top: 0.5rem;">Books Available</p>
                </div>
                <div style="
                    background: white;
                    padding: 2rem;
                    border-radius: 8px;
                    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
                    text-align: center;
                ">
                    <div style="font-size: 2.5rem; color: #ff9f43; font-weight: bold;">3</div>
                    <p style="color: #666; margin-top: 0.5rem;">Categories</p>
                </div>
                <div style="
                    background: white;
                    padding: 2rem;
                    border-radius: 8px;
                    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
                    text-align: center;
                ">
                    <div style="font-size: 2.5rem; color: #ff9f43; font-weight: bold;">24/7</div>
                    <p style="color: #666; margin-top: 0.5rem;">Customer Support</p>
                </div>
            </div>
        </section>

        <!-- Featured Products Section -->
        <section class="featured-section">
            <div class="section-title">
                <h2>Featured Books</h2>
                <a href="html/products.php" class="view-all-link">View All →</a>
            </div>

            <div class="container">
                <div class="products-grid">
                    <?php foreach ($featuredProducts as $product): ?>
                        <?php
                        // Determine stock badge
                        if ($product['stock'] <= 0) {
                            $badge = 'Out of Stock';
                            $badge_class = 'out-of-stock';
                        } elseif ($product['stock'] < 10) {
                            $badge = 'Low Stock';
                            $badge_class = 'low-stock';
                        } else {
                            $badge = 'In Stock';
                            $badge_class = 'in-stock';
                        }
                        ?>
                        <div class="product-card">
                            <img 
                                src="<?php echo htmlspecialchars($product['image_url']); ?>" 
                                alt="<?php echo htmlspecialchars($product['name']); ?>" 
                                class="product-image"
                            >
                            <div class="product-info">
                                <span class="product-category"><?php echo htmlspecialchars($product['category']); ?></span>
                                <h3 class="product-name"><?php echo htmlspecialchars($product['name']); ?></h3>
                                <p class="product-description">
                                    <?php echo htmlspecialchars(substr($product['description'], 0, 100)); ?>
                                </p>
                                <div class="product-footer">
                                    <span class="product-price">$<?php echo number_format($product['price'], 2); ?></span>
                                    <span class="product-stock stock-badge <?php echo $badge_class; ?>">
                                        <?php echo $badge; ?>
                                    </span>
                                </div>
                            </div>
                            <button 
                                class="btn btn-primary" 
                                onclick="<?php echo isset($_SESSION['user_id']) ? 'addToCart(' . $product['id'] . ')' : 'location.href=\"html/auth.php\"'; ?>"
                                <?php if ($product['stock'] <= 0) echo 'disabled'; ?>
                            >
                                <?php echo isset($_SESSION['user_id']) ? 'Add to Cart' : 'Login to Buy'; ?>
                            </button>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>

        <!-- Features Section -->
        <section style="margin-top: 4rem; margin-bottom: 4rem;">
            <div class="container">
                <h2>Why Shop With Us?</h2>
                <div style="
                    display: grid;
                    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
                    gap: 2rem;
                    margin-top: 2rem;
                ">
                    <div style="
                        padding: 1.5rem;
                        background: #f5f7fa;
                        border-radius: 8px;
                        border-left: 4px solid #ff9f43;
                    ">
                        <h3 style="color: #1a3a52; margin-bottom: 0.5rem;">📦 Fast Shipping</h3>
                        <p style="color: #666;">Quick and reliable delivery to your doorstep.</p>
                    </div>
                    <div style="
                        padding: 1.5rem;
                        background: #f5f7fa;
                        border-radius: 8px;
                        border-left: 4px solid #ff9f43;
                    ">
                        <h3 style="color: #1a3a52; margin-bottom: 0.5rem;">💳 Secure Payment</h3>
                        <p style="color: #666;">Your payment information is always protected.</p>
                    </div>
                    <div style="
                        padding: 1.5rem;
                        background: #f5f7fa;
                        border-radius: 8px;
                        border-left: 4px solid #ff9f43;
                    ">
                        <h3 style="color: #1a3a52; margin-bottom: 0.5rem;">🔄 Easy Returns</h3>
                        <p style="color: #666;">Hassle-free returns within 30 days.</p>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <!-- Footer -->
    <footer>
        <div class="footer-container">
            <div class="footer-section">
                <h4>About Bookstore</h4>
                <p>Your trusted online bookstore offering thousands of titles across all genres. We're committed to making great literature accessible to everyone.</p>
            </div>
            <div class="footer-section">
                <h4>Quick Links</h4>
                <ul>
                    <li><a href="index.php">Home</a></li>
                    <li><a href="html/products.php">Products</a></li>
                    <li><a href="#">About Us</a></li>
                    <li><a href="#">Contact</a></li>
                </ul>
            </div>
            <div class="footer-section">
                <h4>Customer Service</h4>
                <ul>
                    <li><a href="#">FAQs</a></li>
                    <li><a href="#">Shipping Info</a></li>
                    <li><a href="#">Returns</a></li>
                    <li><a href="#">Privacy Policy</a></li>
                </ul>
            </div>
        </div>
        <div class="footer-bottom">
            <p>&copy; 2024 Bookstore. All rights reserved. | Built with Vanilla HTML, CSS, JavaScript & PHP</p>
        </div>
    </footer>

    <script src="js/main.js"></script>
</body>
</html>
