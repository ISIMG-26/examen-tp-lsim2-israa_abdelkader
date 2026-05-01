<?php
/**
 * Shopping Cart Page
 * Displays user's cart items with quantity and price calculations
 * Allows users to update quantities and remove items
 */
session_start();
require_once '../back/db.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header('Location: auth.php');
    exit;
}

$userId = (int)$_SESSION['user_id'];

// Fetch cart items for the user
$stmt = $conn->prepare("
    SELECT c.id, c.product_id, c.quantity, p.name, p.price, p.stock, p.image_url
    FROM cart c
    JOIN products p ON c.product_id = p.id
    WHERE c.user_id = ?
    ORDER BY c.added_at DESC
");
$stmt->bind_param("i", $userId);
$stmt->execute();
$result = $stmt->get_result();
$cartItems = $result->fetch_all(MYSQLI_ASSOC);
$stmt->close();

// Calculate totals
$subtotal = 0;
$itemCount = 0;
foreach ($cartItems as $item) {
    $itemTotal = $item['price'] * $item['quantity'];
    $subtotal += $itemTotal;
    $itemCount += $item['quantity'];
}

$tax = $subtotal * 0.1; // 10% tax
$total = $subtotal + $tax;

$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Shopping Cart - Bookstore</title>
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
                <div class="nav-right">
                    <span class="user-info">Welcome, <?php echo htmlspecialchars($_SESSION['user_name']); ?></span>
                    <a href="cart.php" class="auth-link">🛒 Cart (<?php echo $itemCount; ?>)</a>
                    <button class="logout-btn" onclick="logout()">Logout</button>
                </div>
            </nav>
        </div>
    </header>

    <main>
        <h1>Shopping Cart</h1>

        <?php if (empty($cartItems)): ?>
            <!-- Empty Cart Message -->
            <div class="container">
                <div class="empty-cart text-center">
                    <div class="empty-cart-icon">🛒</div>
                    <h2>Your cart is empty</h2>
                    <p>Add some books to get started!</p>
                    <a href="products.php" class="btn btn-primary mt-2">Continue Shopping</a>
                </div>
            </div>

        <?php else: ?>
            <!-- Cart with Items -->
            <div class="cart-container">
                <!-- Cart Items Table -->
                <div class="cart-items">
                    <table class="cart-table">
                        <thead>
                            <tr>
                                <th>Product</th>
                                <th>Unit Price</th>
                                <th>Quantity</th>
                                <th>Total</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($cartItems as $item): ?>
                                <tr data-cart-id="<?php echo $item['id']; ?>">
                                    <td class="cart-product-name">
                                        <strong><?php echo htmlspecialchars($item['name']); ?></strong>
                                    </td>
                                    <td>$<?php echo number_format($item['price'], 2); ?></td>
                                    <td>
                                        <input
                                            type="number"
                                            class="cart-quantity-input"
                                            value="<?php echo $item['quantity']; ?>"
                                            min="1"
                                            max="<?php echo $item['stock']; ?>"
                                            data-cart-id="<?php echo $item['id']; ?>"
                                        >
                                    </td>
                                    <td>
                                        $<?php echo number_format($item['price'] * $item['quantity'], 2); ?>
                                    </td>
                                    <td>
                                        <span 
                                            class="remove-btn" 
                                            data-cart-id="<?php echo $item['id']; ?>"
                                        >
                                            ❌ Remove
                                        </span>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>

                <!-- Cart Summary -->
                <div class="cart-summary">
                    <h3>Order Summary</h3>

                    <div class="summary-row">
                        <span>Items:</span>
                        <span data-summary="items"><?php echo $itemCount; ?></span>
                    </div>

                    <div class="summary-row">
                        <span>Subtotal:</span>
                        <span data-summary="subtotal">$<?php echo number_format($subtotal, 2); ?></span>
                    </div>

                    <div class="summary-row">
                        <span>Tax (10%):</span>
                        <span data-summary="tax">$<?php echo number_format($tax, 2); ?></span>
                    </div>

                    <div class="summary-row total">
                        <span>Total:</span>
                        <span data-summary="total">$<?php echo number_format($total, 2); ?></span>
                    </div>

                    <button class="btn btn-primary checkout-btn">
                        Proceed to Checkout
                    </button>

                    <a href="products.php" class="btn btn-secondary checkout-btn">
                        Continue Shopping
                    </a>
                </div>
            </div>
        <?php endif; ?>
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
</body>
</html>
