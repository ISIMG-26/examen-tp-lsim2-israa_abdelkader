<?php
/**
 * Email Availability Check (AJAX)
 * Checks if an email is already registered in the system
 * Called on email field blur during registration
 */

header('Content-Type: application/json');

// Only allow GET requests
if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    http_response_code(405);
    echo json_encode(['error' => 'Method not allowed']);
    exit;
}

// Include database connection
require_once 'db.php';

// Get email from query parameter
$email = isset($_GET['email']) ? trim($_GET['email']) : '';

// Validate email
if (empty($email)) {
    http_response_code(400);
    echo json_encode(['error' => 'Email is required']);
    $conn->close();
    exit;
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    http_response_code(400);
    echo json_encode(['error' => 'Invalid email format']);
    $conn->close();
    exit;
}

// Check if email exists in database using prepared statement
$stmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
$stmt->bind_param("s", $email);
$stmt->execute();
$result = $stmt->get_result();

// Return availability status
if ($result->num_rows > 0) {
    echo json_encode([
        'available' => false,
        'message' => 'This email is already registered'
    ]);
} else {
    echo json_encode([
        'available' => true,
        'message' => 'Email is available'
    ]);
}

$stmt->close();
$conn->close();
?>
