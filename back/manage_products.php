<?php
/**
 * Manage Products Handler
 * Handles product creation, update, and deletion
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

// Handle POST (Create)
if ($method === 'POST' && $action === 'create') {
    $data = json_decode(file_get_contents('php://input'), true);
    
    $name = isset($data['name']) ? trim($data['name']) : '';
    $description = isset($data['description']) ? trim($data['description']) : '';
    $price = isset($data['price']) ? (float)$data['price'] : 0;
    $stock = isset($data['stock']) ? (int)$data['stock'] : 0;
    $category = isset($data['category']) ? trim($data['category']) : '';
    $image_url = isset($data['image_url']) ? trim($data['image_url']) : '';
    
    if (empty($name) || empty($description) || $price <= 0 || $stock < 0 || empty($category)) {
        http_response_code(400);
        echo json_encode(['error' => 'All fields are required']);
        exit;
    }
    
    $stmt = $conn->prepare("INSERT INTO products (name, description, price, stock, category, image_url) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("ssdiss", $name, $description, $price, $stock, $category, $image_url);
    
    if ($stmt->execute()) {
        echo json_encode(['success' => true, 'message' => 'Product created successfully', 'id' => $conn->insert_id]);
    } else {
        http_response_code(500);
        echo json_encode(['error' => 'Failed to create product']);
    }
    $stmt->close();
}

// Handle PUT (Update)
elseif ($method === 'POST' && $action === 'update') {
    $data = json_decode(file_get_contents('php://input'), true);
    
    $id = isset($data['id']) ? (int)$data['id'] : 0;
    $name = isset($data['name']) ? trim($data['name']) : '';
    $description = isset($data['description']) ? trim($data['description']) : '';
    $price = isset($data['price']) ? (float)$data['price'] : 0;
    $stock = isset($data['stock']) ? (int)$data['stock'] : 0;
    $category = isset($data['category']) ? trim($data['category']) : '';
    $image_url = isset($data['image_url']) ? trim($data['image_url']) : '';
    
    if ($id <= 0 || empty($name) || empty($description) || $price <= 0 || $stock < 0 || empty($category)) {
        http_response_code(400);
        echo json_encode(['error' => 'All fields are required']);
        exit;
    }
    
    $stmt = $conn->prepare("UPDATE products SET name = ?, description = ?, price = ?, stock = ?, category = ?, image_url = ? WHERE id = ?");
    $stmt->bind_param("ssdissi", $name, $description, $price, $stock, $category, $image_url, $id);
    
    if ($stmt->execute()) {
        echo json_encode(['success' => true, 'message' => 'Product updated successfully']);
    } else {
        http_response_code(500);
        echo json_encode(['error' => 'Failed to update product']);
    }
    $stmt->close();
}

// Handle DELETE
elseif ($method === 'POST' && $action === 'delete') {
    $data = json_decode(file_get_contents('php://input'), true);
    $id = isset($data['id']) ? (int)$data['id'] : 0;
    
    if ($id <= 0) {
        http_response_code(400);
        echo json_encode(['error' => 'Invalid product ID']);
        exit;
    }
    
    $stmt = $conn->prepare("DELETE FROM products WHERE id = ?");
    $stmt->bind_param("i", $id);
    
    if ($stmt->execute()) {
        echo json_encode(['success' => true, 'message' => 'Product deleted successfully']);
    } else {
        http_response_code(500);
        echo json_encode(['error' => 'Failed to delete product']);
    }
    $stmt->close();
}

// Handle GET (Fetch all or single)
elseif ($method === 'GET') {
    if (isset($_GET['id'])) {
        $id = (int)$_GET['id'];
        $stmt = $conn->prepare("SELECT id, name, description, price, stock, category, image_url FROM products WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows > 0) {
            echo json_encode(['success' => true, 'product' => $result->fetch_assoc()]);
        } else {
            http_response_code(404);
            echo json_encode(['error' => 'Product not found']);
        }
        $stmt->close();
    } else {
        $stmt = $conn->prepare("SELECT id, name, description, price, stock, category, image_url FROM products ORDER BY id DESC");
        $stmt->execute();
        $result = $stmt->get_result();
        $products = $result->fetch_all(MYSQLI_ASSOC);
        echo json_encode(['success' => true, 'products' => $products]);
        $stmt->close();
    }
}

else {
    http_response_code(405);
    echo json_encode(['error' => 'Method not allowed']);
}

$conn->close();
?>
