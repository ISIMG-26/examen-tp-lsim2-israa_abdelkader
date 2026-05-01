<?php
/**
 * Database Setup Helper
 * Executes the SQL script to set up the database
 */

echo "🔧 Database Setup Tool\n";
echo "======================\n\n";

// Connect to MySQL without specifying a database first
$conn = new mysqli('localhost', 'root', '');

if ($conn->connect_error) {
    echo "❌ Connection FAILED: " . $conn->connect_error . "\n";
    echo "\nTroubleshooting:\n";
    echo "1. Make sure MySQL is running\n";
    echo "2. Check that MySQL is listening on port 3306\n";
    echo "3. Check username and password are correct\n";
    exit;
}

echo "✅ Connected to MySQL successfully\n\n";

// Read the SQL script
$sqlFile = file_get_contents(__DIR__ . '/database/script.sql');

if (!$sqlFile) {
    echo "❌ Could not read SQL script file\n";
    exit;
}

echo "📄 SQL Script loaded, executing...\n";

// Turn off mysqli exceptions so we can continue on errors and report them
mysqli_report(MYSQLI_REPORT_OFF);

// Split by semicolon and execute statements (simple split; we report failures but continue)
$statements = array_filter(array_map('trim', preg_split('/;\s*\r?\n/', $sqlFile)));

$executed = 0;
$errors = 0;

foreach ($statements as $statement) {
    if (empty($statement)) continue;

    if ($conn->query($statement) === FALSE) {
        echo "❌ Error: " . $conn->error . "\n";
        echo "   Statement: " . substr($statement, 0, 200) . "...\n";
        $errors++;
        continue;
    }

    $executed++;
}

echo "\n📊 Results:\n";
echo "   Statements executed: $executed\n";
echo "   Errors encountered: $errors\n";

// Verify database was created
$result = $conn->query("SELECT COUNT(*) as count FROM information_schema.SCHEMATA WHERE SCHEMA_NAME = 'bookstore'");
$row = $result ? $result->fetch_assoc() : null;

if ($row && $row['count'] > 0) {
    echo "\n✅ Database 'bookstore' created successfully!\n";
    
    // Check tables
    $conn->select_db('bookstore');
    $tables = $conn->query("SHOW TABLES");
    $tableCount = $tables ? $tables->num_rows : 0;
    echo "   Tables created: $tableCount\n";
    
    // Check for sample data
    $products = $conn->query("SELECT COUNT(*) as count FROM products");
    $productRow = $products ? $products->fetch_assoc() : null;
    echo "   Sample products: " . ($productRow['count'] ?? '0') . "\n";
    
    // Check for admin user
    $users = $conn->query("SELECT COUNT(*) as count FROM users");
    $userRow = $users ? $users->fetch_assoc() : null;
    echo "   Users created: " . ($userRow['count'] ?? '0') . "\n";
    
} else {
    echo "\n❌ Database setup failed!\n";
}

$conn->close();
echo "\n✨ Setup complete!\n";
?>
