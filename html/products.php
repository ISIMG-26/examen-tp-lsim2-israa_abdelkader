<?php
/**
 * Products Page
 * Displays all products with filtering and live search functionality
 * Includes AJAX search and add-to-cart functionality
 */
session_start();
require_once '../back/db.php';

// Fetch all products for the page (with category filter if provided)
$category = isset($_GET['category']) ? trim($_GET['category']) : '';

if ($category) {
    $stmt = $conn->prepare("
        SELECT id, name, description, price, stock, category, image_url
        FROM products
        WHERE category = ?
        ORDER BY name ASC
    ");
    $stmt->bind_param("s", $category);
} else {
    $stmt = $conn->prepare("
        SELECT id, name, description, price, stock, category, image_url
        FROM products
        ORDER BY name ASC
    ");
}

$stmt->execute();
$result = $stmt->get_result();
$products = $result->fetch_all(MYSQLI_ASSOC);
$stmt->close();

// Get all unique categories
$categoryStmt = $conn->prepare("SELECT DISTINCT category FROM products ORDER BY category ASC");
$categoryStmt->execute();
$categoryResult = $categoryStmt->get_result();
$categories = [];
while ($row = $categoryResult->fetch_assoc()) {
    $categories[] = $row['category'];
}
$categoryStmt->close();

$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Products - Bookstore</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <!-- Header Navigation -->
    <header>
        <div class="header-container">
            <div class="logo">📚 Bookstore</div>
            <nav>
                <a href="../index.php">Home</a>
                <a href="products.php">Products</a>
                <?php if (isset($_SESSION['user_id'])): ?>
                    <div class="nav-right">
                        <span class="user-info">Welcome, <?php echo htmlspecialchars($_SESSION['user_name']); ?></span>
                        <a href="cart.php" class="auth-link">🛒 Cart</a>
                        <button class="logout-btn" onclick="logout()">Logout</button>
                    </div>
                <?php else: ?>
                    <div class="nav-right">
                        <a href="auth.php" class="auth-link">Login</a>
                    </div>
                <?php endif; ?>
            </nav>
        </div>
    </header>

    <main>
        <h1>Browse Our Books</h1>

        <div class="products-container">
            <!-- Sidebar Filters -->
            <aside class="filter-sidebar">
                <div class="filter-group">
                    <h3>Categories</h3>
                    <div class="filter-option">
                        <input type="radio" id="category-all" name="category" value="" onchange="filterByCategory('')">
                        <label for="category-all">All Categories</label>
                    </div>
                    <?php foreach ($categories as $cat): ?>
                        <div class="filter-option">
                            <input 
                                type="radio" 
                                id="category-<?php echo htmlspecialchars($cat); ?>" 
                                name="category" 
                                value="<?php echo htmlspecialchars($cat); ?>"
                                onchange="filterByCategory('<?php echo htmlspecialchars($cat); ?>')"
                                <?php if ($category === $cat) echo 'checked'; ?>
                            >
                            <label for="category-<?php echo htmlspecialchars($cat); ?>">
                                <?php echo htmlspecialchars($cat); ?>
                            </label>
                        </div>
                    <?php endforeach; ?>
                </div>

                <div class="filter-group">
                    <h3>Price Range</h3>
                    <div class="filter-option">
                        <input type="checkbox" id="price-10" onchange="filterByPrice()">
                        <label for="price-10">Under $10</label>
                    </div>
                    <div class="filter-option">
                        <input type="checkbox" id="price-20" onchange="filterByPrice()">
                        <label for="price-20">$10 - $20</label>
                    </div>
                    <div class="filter-option">
                        <input type="checkbox" id="price-30" onchange="filterByPrice()">
                        <label for="price-30">$20 - $30</label>
                    </div>
                </div>
            </aside>

            <!-- Main Products Area -->
            <div class="products-main">
                <!-- Search Bar -->
                <div class="search-bar">
                    <input 
                        type="text" 
                        id="search-input" 
                        placeholder="Search books by title or description..."
                        aria-label="Search products"
                    >
                    <button class="btn btn-primary">🔍 Search</button>
                </div>

                <!-- Search Results Count -->
                <div id="search-results" class="search-results"></div>

                <!-- Products Grid -->
                <div class="container">
                    <div id="products-grid" class="products-grid">
                        <?php foreach ($products as $product): ?>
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
                                    onclick="addToCart(<?php echo $product['id']; ?>)"
                                    <?php if ($product['stock'] <= 0) echo 'disabled'; ?>
                                >
                                    Add to Cart
                                </button>
                            </div>
                        <?php endforeach; ?>
                    </div>

                    <!-- No Products Message -->
                    <?php if (empty($products)): ?>
                        <div class="empty-cart text-center">
                            <p>No products found in this category.</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </main>

    <!-- Footer -->
    <footer>
        <div class="footer-container">
            <div class="footer-section">
                <h4>About Bookstore</h4>
                <p>Your trusted online bookstore offering thousands of titles across all genres.</p>
            </div>
            <div class="footer-section">
                <h4>Quick Links</h4>
                <ul>
                    <li><a href="../index.php">Home</a></li>
                    <li><a href="products.php">Products</a></li>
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
            <p>&copy; 2024 Bookstore. All rights reserved. | Vanilla HTML, CSS, JS & PHP</p>
        </div>
    </footer>

    <script src="../js/main.js"></script>
    <script>
        /**
         * Filter products by category
         */
        function filterByCategory(category) {
            if (category === '') {
                window.location.href = 'products.php';
            } else {
                window.location.href = 'products.php?category=' + encodeURIComponent(category);
            }
        }

        /**
         * Filter products by price range
         */
        function filterByPrice() {
            // This is a client-side filter for demonstration
            // In a production app, you would send this to the server
            const price10 = document.getElementById('price-10').checked;
            const price20 = document.getElementById('price-20').checked;
            const price30 = document.getElementById('price-30').checked;

            const cards = document.querySelectorAll('.product-card');
            cards.forEach(card => {
                const priceText = card.querySelector('.product-price').textContent;
                const price = parseFloat(priceText.replace('$', ''));
                let show = false;

                if (!price10 && !price20 && !price30) {
                    show = true; // Show all if no filters selected
                } else {
                    if (price10 && price < 10) show = true;
                    if (price20 && price >= 10 && price < 20) show = true;
                    if (price30 && price >= 20) show = true;
                }

                card.style.display = show ? 'flex' : 'none';
            });
        }
    </script>
</body>
</html>
