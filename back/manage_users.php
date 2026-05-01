<?php
/**
 * Manage Users Handler
 * Handles user deletion and role management
 */

header('Content-Type: application/json');
session_start();

// Check if user is admin
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    http_response_code(403);
    echo json_encode(['error' => 'Unauthorized']);
    exit;
}

require_once 'db.php';

$method = $_SERVER['REQUEST_METHOD'];
$action = isset($_GET['action']) ? trim($_GET['action']) : '';

// Handle GET (Fetch all users)
if ($method === 'GET') {
    $stmt = $conn->prepare("SELECT id, name, email, role, created_at FROM users ORDER BY id DESC");
    $stmt->execute();
    $result = $stmt->get_result();
    $users = $result->fetch_all(MYSQLI_ASSOC);
    echo json_encode(['success' => true, 'users' => $users]);
    $stmt->close();
}

// Handle DELETE
elseif ($method === 'POST' && $action === 'delete') {
    $data = json_decode(file_get_contents('php://input'), true);
    $id = isset($data['id']) ? (int)$data['id'] : 0;
    
    // Prevent deleting self
    if ($id === (int)$_SESSION['user_id']) {
        http_response_code(400);
        echo json_encode(['error' => 'Cannot delete your own account']);
        exit;
    }
    
    if ($id <= 0) {
        http_response_code(400);
        echo json_encode(['error' => 'Invalid user ID']);
        exit;
    }
    
    $stmt = $conn->prepare("DELETE FROM users WHERE id = ?");
    $stmt->bind_param("i", $id);
    
    if ($stmt->execute()) {
        echo json_encode(['success' => true, 'message' => 'User deleted successfully']);
    } else {
        http_response_code(500);
        echo json_encode(['error' => 'Failed to delete user']);
    }
    $stmt->close();
}

// Handle role update
elseif ($method === 'POST' && $action === 'update-role') {
    $data = json_decode(file_get_contents('php://input'), true);
    $id = isset($data['id']) ? (int)$data['id'] : 0;
    $role = isset($data['role']) ? trim($data['role']) : '';
    
    // Prevent changing own role
    if ($id === (int)$_SESSION['user_id']) {
        http_response_code(400);
        echo json_encode(['error' => 'Cannot change your own role']);
        exit;
    }
    
    if ($id <= 0 || !in_array($role, ['user', 'admin'])) {
        http_response_code(400);
        echo json_encode(['error' => 'Invalid user ID or role']);
        exit;
    }
    
    $stmt = $conn->prepare("UPDATE users SET role = ? WHERE id = ?");
    $stmt->bind_param("si", $role, $id);
    
    if ($stmt->execute()) {
        echo json_encode(['success' => true, 'message' => 'Role updated successfully']);
    } else {
        http_response_code(500);
        echo json_encode(['error' => 'Failed to update role']);
    }
    $stmt->close();
}

else {
    http_response_code(405);
    echo json_encode(['error' => 'Method not allowed']);
}

$conn->close();
?>
