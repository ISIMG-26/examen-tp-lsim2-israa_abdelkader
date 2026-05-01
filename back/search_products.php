<?php
/**
 * Product Search Handler (AJAX)
 * Accepts a search query via GET and returns matching products as JSON
 * Used for live product search on the products page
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

// Get search query
$query = isset($_GET['query']) ? trim($_GET['query']) : '';

// Validate query (minimum 1 character)
if (strlen($query) < 1) {
    echo json_encode([
        'success' => true,
        'products' => []
    ]);
    $conn->close();
    exit;
}

// Prepare search query - use LIKE for partial matching
$searchTerm = '%' . $query . '%';

// Search products by name or description using prepared statement
$stmt = $conn->prepare("
    SELECT id, name, description, price, stock, category, image_url 
    FROM products 
    WHERE name LIKE ? OR description LIKE ?
    LIMIT 20
");

$stmt->bind_param("ss", $searchTerm, $searchTerm);
$stmt->execute();
$result = $stmt->get_result();

// Fetch all matching products
$products = [];
while ($row = $result->fetch_assoc()) {
    $products[] = [
        'id' => (int)$row['id'],
        'name' => htmlspecialchars($row['name']),
        'description' => htmlspecialchars(substr($row['description'], 0, 100)),
        'price' => (float)$row['price'],
        'stock' => (int)$row['stock'],
        'category' => htmlspecialchars($row['category']),
        'image_url' => htmlspecialchars($row['image_url'])
    ];
}

// Return results as JSON
echo json_encode([
    'success' => true,
    'count' => count($products),
    'products' => $products
]);

$stmt->close();
$conn->close();
?>
