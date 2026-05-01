<?php
// Simple database connection test
require_once 'back/db.php';

if ($conn->connect_error) {
    echo "❌ Connection failed: " . $conn->connect_error;
    exit(1);
} else {
    echo "✅ MySQL Connected Successfully!";
    echo "\nDatabase: " . DB_NAME;
    
    // Test query
    $result = $conn->query("SELECT COUNT(*) as total FROM products");
    if ($result) {
        $row = $result->fetch_assoc();
        echo "\nProducts in database: " . $row['total'];
    }
    $conn->close();
}
?>
