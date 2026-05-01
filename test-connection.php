<?php
echo "PHP is working!";
echo "\n\nDatabase connection test:\n";

// Test database connection
$conn = new mysqli('localhost', 'root', '', 'bookstore');

if ($conn->connect_error) {
    echo "❌ Database connection FAILED: " . $conn->connect_error;
} else {
    echo "✅ Database connection SUCCESS";
    
    // Test query
    $result = $conn->query("SELECT COUNT(*) as count FROM products");
    if ($result) {
        $row = $result->fetch_assoc();
        echo "\n✅ Database query successful. Products count: " . $row['count'];
    } else {
        echo "\n❌ Database query FAILED: " . $conn->error;
    }
    
    $conn->close();
}
?>
