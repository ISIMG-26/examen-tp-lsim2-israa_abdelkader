<?php
/**
 * Authentication Page (Login & Register)
 * Displays login and register forms with tab switching
 * Both forms are validated on client and server side
 */
session_start();

// If user is already logged in, redirect to home
if (isset($_SESSION['user_id'])) {
    header('Location: ../index.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login & Register - Bookstore</title>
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
                    <a href="auth.php" class="auth-link">Login</a>
                </div>
            </nav>
        </div>
    </header>

    <main>
        <div class="auth-container">
            <!-- Tab Buttons -->
            <div class="tabs">
                <button class="tab-btn active" data-tab="login-form">Login</button>
                <button class="tab-btn" data-tab="register-form">Register</button>
            </div>

            <!-- Login Form Tab -->
            <div id="login-form" class="tab-content active">
                <form class="auth-form" onsubmit="handleLoginSubmit(event)">
                    <h2>Login to Your Account</h2>

                    <div class="form-group">
                        <label for="login-email">Email Address</label>
                        <input
                            type="email"
                            id="login-email"
                            name="email"
                            placeholder="Enter your email"
                            required
                        >
                        <div class="error-message"></div>
                    </div>

                    <div class="form-group">
                        <label for="login-password">Password</label>
                        <input
                            type="password"
                            id="login-password"
                            name="password"
                            placeholder="Enter your password"
                            required
                        >
                        <div class="error-message"></div>
                    </div>

                    <button type="submit" class="btn btn-primary" style="width: 100%; margin-top: 1rem;">Login</button>

                    <p class="form-footer mt-2">
                        Don't have an account?
                        <a href="#" onclick="document.querySelector('[data-tab=register-form]').click(); return false;">Register here</a>
                    </p>
                </form>
            </div>

            <!-- Register Form Tab -->
            <div id="register-form" class="tab-content">
                <form class="auth-form" onsubmit="handleRegisterSubmit(event)">
                    <h2>Create New Account</h2>

                    <div class="form-group">
                        <label for="register-name">Full Name</label>
                        <input
                            type="text"
                            id="register-name"
                            name="name"
                            placeholder="Enter your full name"
                            required
                        >
                        <div class="error-message"></div>
                    </div>

                    <div class="form-group">
                        <label for="register-email">Email Address</label>
                        <input
                            type="email"
                            id="register-email"
                            name="email"
                            placeholder="Enter your email"
                            required
                        >
                        <div class="error-message"></div>
                    </div>

                    <div class="form-group">
                        <label for="register-password">Password</label>
                        <input
                            type="password"
                            id="register-password"
                            name="password"
                            placeholder="Min 8 characters with a number"
                            required
                        >
                        <div class="error-message"></div>
                    </div>

                    <div class="form-group">
                        <label for="register-confirm-password">Confirm Password</label>
                        <input
                            type="password"
                            id="register-confirm-password"
                            name="confirmPassword"
                            placeholder="Re-enter your password"
                            required
                        >
                        <div class="error-message"></div>
                    </div>

                    <button type="submit" class="btn btn-primary" style="width: 100%; margin-top: 1rem;">Register</button>

                    <p class="form-footer mt-2">
                        Already have an account?
                        <a href="#" onclick="document.querySelector('[data-tab=login-form]').click(); return false;">Login here</a>
                    </p>
                </form>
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
</body>
</html>
