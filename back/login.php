<?php
/**
 * User Login Handler
 * Handles POST requests from the login form
 * Verifies email and password, starts session on success
 */

header('Content-Type: application/json');
session_start();

// Only allow POST requests
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['error' => 'Method not allowed']);
    exit;
}

// Include database connection
require_once 'db.php';

// Get JSON input
$data = json_decode(file_get_contents('php://input'), true);

// Get and trim input
$email = isset($data['email']) ? trim($data['email']) : '';
$password = isset($data['password']) ? $data['password'] : '';

// Validate input
$errors = [];

if (empty($email)) {
    $errors['email'] = 'Email is required';
}

if (empty($password)) {
    $errors['password'] = 'Password is required';
}

// If there are validation errors, return them
if (!empty($errors)) {
    http_response_code(400);
    echo json_encode(['errors' => $errors]);
    exit;
}

// Query database for user with this email
$stmt = $conn->prepare("SELECT id, name, password, role FROM users WHERE email = ?");
$stmt->bind_param("s", $email);
$stmt->execute();
$result = $stmt->get_result();

// Check if user exists and verify password
if ($result->num_rows === 1) {
    $user = $result->fetch_assoc();
    
    // Verify password using password_verify
    if (password_verify($password, $user['password'])) {
        // Password is correct, set session variables
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_name'] = $user['name'];
        $_SESSION['user_email'] = $email;
        $_SESSION['role'] = $user['role'];
        
        // Redirect admin to admin panel
        $redirect = ($user['role'] === 'admin') ? '../html/admin_dashboard.php' : '../index.php';
        
        http_response_code(200);
        echo json_encode([
            'success' => true,
            'message' => 'Login successful',
            'redirect' => $redirect
        ]);
    } else {
        // Password is incorrect
        http_response_code(401);
        echo json_encode(['errors' => ['password' => 'Invalid password']]);
    }
} else {
    // User not found
    http_response_code(401);
    echo json_encode(['errors' => ['email' => 'Email not found']]);
}

$stmt->close();
$conn->close();
?>
