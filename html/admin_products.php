<?php
/**
 * Admin Products Management
 * Manage all products in the store
 */
require_once '../back/admin_check.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Products - Admin</title>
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
        .modal {
            display: none;
            position: fixed;
            z-index: 1000;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0,0,0,0.5);
        }
        .modal-content {
            background-color: white;
            margin: 5% auto;
            padding: 30px;
            border-radius: 8px;
            width: 90%;
            max-width: 600px;
            box-shadow: 0 4px 8px rgba(0,0,0,0.2);
        }
        .modal-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }
        .close {
            font-size: 28px;
            font-weight: bold;
            cursor: pointer;
            color: #aaa;
        }
        .close:hover {
            color: #000;
        }
        .form-group {
            margin-bottom: 15px;
        }
        .form-group label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
        }
        .form-group input,
        .form-group textarea,
        .form-group select {
            width: 100%;
            padding: 8px;
            border: 1px solid #ddd;
            border-radius: 4px;
            font-size: 14px;
        }
        .products-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
            background: white;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        .products-table th {
            background-color: #34495e;
            color: white;
            padding: 12px;
            text-align: left;
        }
        .products-table td {
            padding: 12px;
            border-bottom: 1px solid #ddd;
        }
        .products-table tr:hover {
            background-color: #f5f5f5;
        }
        .action-buttons {
            display: flex;
            gap: 5px;
        }
        .btn-small {
            padding: 6px 12px;
            font-size: 12px;
            cursor: pointer;
            border: none;
            border-radius: 4px;
        }
        .btn-edit {
            background-color: #3498db;
            color: white;
        }
        .btn-delete {
            background-color: #e74c3c;
            color: white;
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
                <a href="admin_dashboard.php">📊 Dashboard</a>
                <a href="admin_products.php" class="active">📚 Products</a>
                <a href="admin_users.php">👥 Users</a>
            </div>
        </aside>

        <!-- Main Content -->
        <div class="admin-content">
            <div style="display: flex; justify-content: space-between; align-items: center;">
                <h1>Manage Products</h1>
                <button class="btn btn-primary" onclick="openAddProductModal()">+ Add New Product</button>
            </div>

            <table class="products-table" id="productsTable">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Category</th>
                        <th>Price</th>
                        <th>Stock</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody id="productsBody">
                    <tr><td colspan="6" style="text-align: center;">Loading...</td></tr>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Add/Edit Product Modal -->
    <div id="productModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h2 id="modalTitle">Add New Product</h2>
                <span class="close" onclick="closeProductModal()">&times;</span>
            </div>
            <form id="productForm" onsubmit="saveProduct(event)">
                <input type="hidden" id="productId">
                
                <div class="form-group">
                    <label for="productName">Product Name *</label>
                    <input type="text" id="productName" required>
                </div>

                <div class="form-group">
                    <label for="productCategory">Category *</label>
                    <select id="productCategory" required>
                        <option value="">Select Category</option>
                        <option value="Fiction">Fiction</option>
                        <option value="Science">Science</option>
                        <option value="History">History</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="productPrice">Price *</label>
                    <input type="number" id="productPrice" step="0.01" required>
                </div>

                <div class="form-group">
                    <label for="productStock">Stock *</label>
                    <input type="number" id="productStock" min="0" required>
                </div>

                <div class="form-group">
                    <label for="productDescription">Description *</label>
                    <textarea id="productDescription" rows="4" required></textarea>
                </div>

                <div class="form-group">
                    <label for="productImage">Image URL</label>
                    <input type="text" id="productImage">
                </div>

                <button type="submit" class="btn btn-primary">Save Product</button>
            </form>
        </div>
    </div>

    <script>
        function logout() {
            if (confirm('Are you sure you want to logout?')) {
                window.location.href = '../back/logout.php';
            }
        }

        // Load products
        async function loadProducts() {
            try {
                const response = await fetch('../back/manage_products.php');
                const data = await response.json();
                
                if (data.success) {
                    displayProducts(data.products);
                }
            } catch (error) {
                console.error('Error loading products:', error);
                document.getElementById('productsBody').innerHTML = '<tr><td colspan="6">Error loading products</td></tr>';
            }
        }

        function displayProducts(products) {
            const tbody = document.getElementById('productsBody');
            
            if (products.length === 0) {
                tbody.innerHTML = '<tr><td colspan="6" style="text-align: center;">No products found</td></tr>';
                return;
            }

            tbody.innerHTML = products.map(product => `
                <tr>
                    <td>${product.id}</td>
                    <td>${product.name}</td>
                    <td>${product.category}</td>
                    <td>$${parseFloat(product.price).toFixed(2)}</td>
                    <td>${product.stock}</td>
                    <td>
                        <div class="action-buttons">
                            <button class="btn-small btn-edit" onclick="editProduct(${product.id})">Edit</button>
                            <button class="btn-small btn-delete" onclick="deleteProduct(${product.id})">Delete</button>
                        </div>
                    </td>
                </tr>
            `).join('');
        }

        function openAddProductModal() {
            document.getElementById('productId').value = '';
            document.getElementById('productForm').reset();
            document.getElementById('modalTitle').textContent = 'Add New Product';
            document.getElementById('productModal').style.display = 'block';
        }

        function closeProductModal() {
            document.getElementById('productModal').style.display = 'none';
        }

        async function editProduct(id) {
            try {
                const response = await fetch(`../back/manage_products.php?id=${id}`);
                const data = await response.json();
                
                if (data.success) {
                    const product = data.product;
                    document.getElementById('productId').value = product.id;
                    document.getElementById('productName').value = product.name;
                    document.getElementById('productCategory').value = product.category;
                    document.getElementById('productPrice').value = product.price;
                    document.getElementById('productStock').value = product.stock;
                    document.getElementById('productDescription').value = product.description;
                    document.getElementById('productImage').value = product.image_url || '';
                    document.getElementById('modalTitle').textContent = 'Edit Product';
                    document.getElementById('productModal').style.display = 'block';
                }
            } catch (error) {
                console.error('Error loading product:', error);
            }
        }

        async function saveProduct(event) {
            event.preventDefault();
            
            const productId = document.getElementById('productId').value;
            const formData = {
                id: productId ? parseInt(productId) : null,
                name: document.getElementById('productName').value,
                category: document.getElementById('productCategory').value,
                price: parseFloat(document.getElementById('productPrice').value),
                stock: parseInt(document.getElementById('productStock').value),
                description: document.getElementById('productDescription').value,
                image_url: document.getElementById('productImage').value
            };

            const action = productId ? 'update' : 'create';
            
            try {
                const response = await fetch(`../back/manage_products.php?action=${action}`, {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify(formData)
                });

                const data = await response.json();
                
                if (data.success) {
                    alert(data.message);
                    closeProductModal();
                    loadProducts();
                } else {
                    alert('Error: ' + data.error);
                }
            } catch (error) {
                console.error('Error saving product:', error);
                alert('Error saving product');
            }
        }

        async function deleteProduct(id) {
            if (!confirm('Are you sure you want to delete this product?')) {
                return;
            }

            try {
                const response = await fetch('../back/manage_products.php?action=delete', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ id: id })
                });

                const data = await response.json();
                
                if (data.success) {
                    alert(data.message);
                    loadProducts();
                } else {
                    alert('Error: ' + data.error);
                }
            } catch (error) {
                console.error('Error deleting product:', error);
                alert('Error deleting product');
            }
        }

        // Close modal when clicking outside
        window.onclick = function(event) {
            const modal = document.getElementById('productModal');
            if (event.target === modal) {
                modal.style.display = 'none';
            }
        }

        // Load products on page load
        loadProducts();
    </script>
</body>
</html>
