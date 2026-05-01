<?php
/**
 * Admin Users Management
 * Manage all users in the store
 */
require_once '../back/admin_check.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Users - Admin</title>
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
        .users-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
            background: white;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        .users-table th {
            background-color: #34495e;
            color: white;
            padding: 12px;
            text-align: left;
        }
        .users-table td {
            padding: 12px;
            border-bottom: 1px solid #ddd;
        }
        .users-table tr:hover {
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
        .role-badge {
            display: inline-block;
            padding: 4px 8px;
            border-radius: 4px;
            font-size: 12px;
            font-weight: bold;
        }
        .role-admin {
            background-color: #e74c3c;
            color: white;
        }
        .role-user {
            background-color: #95a5a6;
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
                <a href="admin_products.php">📚 Products</a>
                <a href="admin_users.php" class="active">👥 Users</a>
            </div>
        </aside>

        <!-- Main Content -->
        <div class="admin-content">
            <h1>Manage Users</h1>

            <table class="users-table" id="usersTable">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th>Joined</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody id="usersBody">
                    <tr><td colspan="6" style="text-align: center;">Loading...</td></tr>
                </tbody>
            </table>
        </div>
    </div>

    <script>
        const currentUserId = <?php echo $_SESSION['user_id']; ?>;

        function logout() {
            if (confirm('Are you sure you want to logout?')) {
                window.location.href = '../back/logout.php';
            }
        }

        // Load users
        async function loadUsers() {
            try {
                const response = await fetch('../back/manage_users.php');
                const data = await response.json();
                
                if (data.success) {
                    displayUsers(data.users);
                }
            } catch (error) {
                console.error('Error loading users:', error);
                document.getElementById('usersBody').innerHTML = '<tr><td colspan="6">Error loading users</td></tr>';
            }
        }

        function displayUsers(users) {
            const tbody = document.getElementById('usersBody');
            
            if (users.length === 0) {
                tbody.innerHTML = '<tr><td colspan="6" style="text-align: center;">No users found</td></tr>';
                return;
            }

            tbody.innerHTML = users.map(user => {
                const isCurrentUser = user.id === currentUserId;
                const createdDate = new Date(user.created_at).toLocaleDateString();
                const roleBadgeClass = user.role === 'admin' ? 'role-admin' : 'role-user';
                const roleBadge = `<span class="role-badge ${roleBadgeClass}">${user.role.toUpperCase()}</span>`;
                
                let actions = '';
                if (!isCurrentUser) {
                    actions = `
                        <div class="action-buttons">
                            <button class="btn-small btn-edit" onclick="changeRole(${user.id}, '${user.role}')">Change Role</button>
                            <button class="btn-small btn-delete" onclick="deleteUser(${user.id})">Delete</button>
                        </div>
                    `;
                } else {
                    actions = '<em style="color: #999;">You</em>';
                }

                return `
                    <tr>
                        <td>${user.id}</td>
                        <td>${user.name}</td>
                        <td>${user.email}</td>
                        <td>${roleBadge}</td>
                        <td>${createdDate}</td>
                        <td>${actions}</td>
                    </tr>
                `;
            }).join('');
        }

        async function changeRole(userId, currentRole) {
            const newRole = currentRole === 'admin' ? 'user' : 'admin';
            const confirmMsg = `Change this user to ${newRole.toUpperCase()}?`;
            
            if (!confirm(confirmMsg)) {
                return;
            }

            try {
                const response = await fetch('../back/manage_users.php?action=update-role', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ id: userId, role: newRole })
                });

                const data = await response.json();
                
                if (data.success) {
                    alert(data.message);
                    loadUsers();
                } else {
                    alert('Error: ' + data.error);
                }
            } catch (error) {
                console.error('Error changing role:', error);
                alert('Error changing role');
            }
        }

        async function deleteUser(userId) {
            if (!confirm('Are you sure you want to delete this user? This action cannot be undone.')) {
                return;
            }

            try {
                const response = await fetch('../back/manage_users.php?action=delete', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ id: userId })
                });

                const data = await response.json();
                
                if (data.success) {
                    alert(data.message);
                    loadUsers();
                } else {
                    alert('Error: ' + data.error);
                }
            } catch (error) {
                console.error('Error deleting user:', error);
                alert('Error deleting user');
            }
        }

        // Load users on page load
        loadUsers();
    </script>
</body>
</html>
