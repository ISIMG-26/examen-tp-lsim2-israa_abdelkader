<?php
/**
 * Admin Dashboard
 * Main admin panel page
 */
require_once '../back/admin_check.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Bookstore</title>
    <link rel="stylesheet" href="../css/style.css">
    <style>
        .admin-container {
            display: flex;
            min-height: calc(100vh - 80px);
        }
        .admin-sidebar {
            width: 250px;
            background-color: #2c3e50;
            padding: 20px;
            position: sticky;
            top: 80px;
            color: white;
        }
        .admin-sidebar h3 {
            margin-top: 0;
            color: #3498db;
        }
        .admin-sidebar a {
            display: block;
            padding: 12px 15px;
            color: #ecf0f1;
            text-decoration: none;
            border-radius: 4px;
            margin-bottom: 5px;
            transition: background-color 0.3s;
        }
        .admin-sidebar a:hover,
        .admin-sidebar a.active {
            background-color: #3498db;
        }
        .admin-content {
            flex: 1;
            padding: 30px;
        }
        .dashboard-stats {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }
        .stat-card {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
        }
        .stat-card h4 {
            margin: 0 0 10px 0;
            opacity: 0.9;
        }
        .stat-card .value {
            font-size: 28px;
            font-weight: bold;
        }
        .admin-sidebar-section {
            margin-bottom: 25px;
        }
    </style>
</head>
<body>
    <!-- Header -->
    <header>
        <div class="header-container">
            <div class="logo">📚 Bookstore Admin</div>
            <nav>
                <a href="../index.php">Store</a>
                <div class="nav-right">
                    <span class="user-info">Welcome, <?php echo htmlspecialchars($_SESSION['user_name']); ?> (Admin)</span>
                    <button class="logout-btn" onclick="logout()">Logout</button>
                </div>
            </nav>
        </div>
    </header>

    <div class="admin-container">
        <!-- Sidebar -->
        <aside class="admin-sidebar">
            <h3>Admin Menu</h3>
            
            <div class="admin-sidebar-section">
                <strong>Management</strong>
                <a href="admin_dashboard.php" class="active">📊 Dashboard</a>
                <a href="admin_products.php">📚 Products</a>
                <a href="admin_users.php">👥 Users</a>
            </div>
        </aside>

        <!-- Main Content -->
        <div class="admin-content">
            <h1>Admin Dashboard</h1>
            <p>Welcome to the Bookstore Admin Panel. Manage products and users from here.</p>

            <!-- Stats -->
            <div class="dashboard-stats" id="statsContainer">
                <div class="stat-card">
                    <h4>Total Products</h4>
                    <div class="value" id="totalProducts">0</div>
                </div>
                <div class="stat-card">
                    <h4>Total Users</h4>
                    <div class="value" id="totalUsers">0</div>
                </div>
                <div class="stat-card">
                    <h4>Admin Accounts</h4>
                    <div class="value" id="totalAdmins">0</div>
                </div>
            </div>

            <div style="background: #f8f9fa; padding: 20px; border-radius: 8px; margin-top: 20px;">
                <h3>Quick Actions</h3>
                <a href="admin_products.php" class="btn btn-primary" style="margin-right: 10px;">+ Add New Product</a>
                <a href="admin_users.php" class="btn btn-secondary">View All Users</a>
            </div>
        </div>
    </div>

    <script>
        function logout() {
            if (confirm('Are you sure you want to logout?')) {
                window.location.href = '../back/logout.php';
            }
        }

        // Load dashboard statistics
        async function loadStats() {
            try {
                // Get products count
                const productsRes = await fetch('../back/manage_products.php');
                const productsData = await productsRes.json();
                const productCount = productsData.products ? productsData.products.length : 0;
                document.getElementById('totalProducts').textContent = productCount;

                // Get users count
                const usersRes = await fetch('../back/manage_users.php');
                const usersData = await usersRes.json();
                const userCount = usersData.users ? usersData.users.length : 0;
                const adminCount = usersData.users ? usersData.users.filter(u => u.role === 'admin').length : 0;
                
                document.getElementById('totalUsers').textContent = userCount;
                document.getElementById('totalAdmins').textContent = adminCount;
            } catch (error) {
                console.error('Error loading stats:', error);
            }
        }

        loadStats();
    </script>
</body>
</html>
