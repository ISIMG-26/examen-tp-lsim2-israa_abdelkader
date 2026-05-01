<?php
/**
 * Update Cart Handler
 * Updates product quantity in cart or removes items from cart
 */

header('Content-Type: application/json');
session_start();

// Only allow POST requests
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['error' => 'Method not allowed']);
    exit;
}

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    http_response_code(401);
    echo json_encode(['error' => 'You must be logged in']);
    exit;
}

// Include database connection
require_once 'db.php';

// Get JSON input
$data = json_decode(file_get_contents('php://input'), true);

// Validate input
$cartId = isset($data['cart_id']) ? (int)$data['cart_id'] : 0;
$action = isset($data['action']) ? trim($data['action']) : '';
$quantity = isset($data['quantity']) ? (int)$data['quantity'] : 1;
$userId = (int)$_SESSION['user_id'];

if ($cartId <= 0) {
    http_response_code(400);
    echo json_encode(['error' => 'Invalid cart item ID']);
    exit;
}

// Verify that the cart item belongs to the logged-in user
$stmt = $conn->prepare("SELECT product_id FROM cart WHERE id = ? AND user_id = ?");
$stmt->bind_param("ii", $cartId, $userId);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    http_response_code(403);
    echo json_encode(['error' => 'Unauthorized']);
    $stmt->close();
    exit;
}

$cartItem = $result->fetch_assoc();
$stmt->close();

// Handle different actions
if ($action === 'delete') {
    // Delete item from cart
    $stmt = $conn->prepare("DELETE FROM cart WHERE id = ? AND user_id = ?");
    $stmt->bind_param("ii", $cartId, $userId);
    
    if ($stmt->execute()) {
        http_response_code(200);
        echo json_encode([
            'success' => true,
            'message' => 'Item removed from cart'
        ]);
    } else {
        http_response_code(500);
        echo json_encode(['error' => 'Failed to remove item']);
    }
    $stmt->close();
    
} elseif ($action === 'update') {
    // Update quantity
    if ($quantity <= 0) {
        http_response_code(400);
        echo json_encode(['error' => 'Quantity must be greater than 0']);
        exit;
    }
    
    // Check stock availability
    $stmt = $conn->prepare("SELECT stock FROM products WHERE id = ?");
    $stmt->bind_param("i", $cartItem['product_id']);
    $stmt->execute();
    $stockResult = $stmt->get_result();
    $product = $stockResult->fetch_assoc();
    $stmt->close();
    
    if ($quantity > $product['stock']) {
        http_response_code(400);
        echo json_encode(['error' => 'Quantity exceeds available stock']);
        exit;
    }
    
    // Update quantity
    $stmt = $conn->prepare("UPDATE cart SET quantity = ? WHERE id = ? AND user_id = ?");
    $stmt->bind_param("iii", $quantity, $cartId, $userId);
    
    if ($stmt->execute()) {
        http_response_code(200);
        echo json_encode([
            'success' => true,
            'message' => 'Quantity updated',
            'quantity' => $quantity
        ]);
    } else {
        http_response_code(500);
        echo json_encode(['error' => 'Failed to update quantity']);
    }
    $stmt->close();
} else {
    http_response_code(400);
    echo json_encode(['error' => 'Invalid action']);
}

$conn->close();
?>
