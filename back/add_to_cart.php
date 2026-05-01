<?php
/**
 * Add to Cart Handler
 * Adds a product to the user's cart
 * Inserts new cart item or updates quantity if product already in cart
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
    echo json_encode(['error' => 'You must be logged in to add items to cart']);
    exit;
}

// Include database connection
require_once 'db.php';

// Get JSON input
$data = json_decode(file_get_contents('php://input'), true);

// Validate input
$productId = isset($data['product_id']) ? (int)$data['product_id'] : 0;
$quantity = isset($data['quantity']) ? (int)$data['quantity'] : 1;
$userId = (int)$_SESSION['user_id'];

// Validate product_id and quantity
if ($productId <= 0 || $quantity <= 0) {
    http_response_code(400);
    echo json_encode(['error' => 'Invalid product ID or quantity']);
    exit;
}

// Check if product exists and has sufficient stock
$stmt = $conn->prepare("SELECT id, name, price, stock FROM products WHERE id = ?");
$stmt->bind_param("i", $productId);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    http_response_code(404);
    echo json_encode(['error' => 'Product not found']);
    $stmt->close();
    exit;
}

$product = $result->fetch_assoc();

if ($product['stock'] < $quantity) {
    http_response_code(400);
    echo json_encode(['error' => 'Insufficient stock available']);
    $stmt->close();
    exit;
}
$stmt->close();

// Check if product is already in cart
$stmt = $conn->prepare("SELECT id, quantity FROM cart WHERE user_id = ? AND product_id = ?");
$stmt->bind_param("ii", $userId, $productId);
$stmt->execute();
$cartResult = $stmt->get_result();

if ($cartResult->num_rows > 0) {
    // Product already in cart, update quantity
    $cartItem = $cartResult->fetch_assoc();
    $newQuantity = $cartItem['quantity'] + $quantity;
    
    // Check if new quantity exceeds stock
    if ($newQuantity > $product['stock']) {
        http_response_code(400);
        echo json_encode(['error' => 'Quantity exceeds available stock']);
        $stmt->close();
        exit;
    }
    
    // Update quantity
    $updateStmt = $conn->prepare("UPDATE cart SET quantity = ? WHERE id = ?");
    $updateStmt->bind_param("ii", $newQuantity, $cartItem['id']);
    
    if ($updateStmt->execute()) {
        http_response_code(200);
        echo json_encode([
            'success' => true,
            'message' => 'Cart updated',
            'quantity' => $newQuantity
        ]);
    } else {
        http_response_code(500);
        echo json_encode(['error' => 'Failed to update cart']);
    }
    $updateStmt->close();
} else {
    // Product not in cart, insert new item
    $stmt2 = $conn->prepare("INSERT INTO cart (user_id, product_id, quantity) VALUES (?, ?, ?)");
    $stmt2->bind_param("iii", $userId, $productId, $quantity);
    
    if ($stmt2->execute()) {
        http_response_code(201);
        echo json_encode([
            'success' => true,
            'message' => 'Product added to cart',
            'quantity' => $quantity
        ]);
    } else {
        http_response_code(500);
        echo json_encode(['error' => 'Failed to add to cart']);
    }
    $stmt2->close();
}

$stmt->close();
$conn->close();
?>
