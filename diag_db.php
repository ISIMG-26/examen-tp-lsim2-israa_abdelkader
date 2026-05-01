<?php
/**
 * Diagnostic script to inspect 'products' table status
 */
require_once __DIR__ . '/back/db.php';

echo "Diagnostic: checking 'products' table status\n";

// Check if database is selectable
if (!@$conn->select_db('bookstore')) {
    echo "Could not select database 'bookstore': " . $conn->error . "\n";
    exit(1);
}

// Show tables
$res = $conn->query("SHOW TABLES LIKE 'products'");
if (!$res) {
    echo "SHOW TABLES failed: " . $conn->error . "\n";
} elseif ($res->num_rows === 0) {
    echo "Table 'products' not found in database.\n";
} else {
    echo "Table 'products' exists.\n";
    $status = $conn->query("SHOW TABLE STATUS WHERE Name = 'products'");
    if ($status) {
        $row = $status->fetch_assoc();
        echo "Engine: " . ($row['Engine'] ?? 'N/A') . "\n";
        echo "Comment: " . ($row['Comment'] ?? '') . "\n";
    } else {
        echo "Could not get table status: " . $conn->error . "\n";
    }

    // Try a simple count to reproduce error
    try {
        $countRes = $conn->query("SELECT COUNT(*) as c FROM products");
        if ($countRes) {
            $cr = $countRes->fetch_assoc();
            echo "Row count: " . ($cr['c'] ?? '0') . "\n";
        } else {
            echo "COUNT query failed: " . $conn->error . "\n";
        }
    } catch (Exception $e) {
        echo "Exception during COUNT: " . $e->getMessage() . "\n";
    }
}

$conn->close();

echo "\nDiagnostic complete.\n";

?>
