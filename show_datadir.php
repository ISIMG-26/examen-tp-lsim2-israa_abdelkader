<?php
require_once __DIR__ . '/back/db.php';

$res = $conn->query("SHOW VARIABLES LIKE 'datadir'");
if ($res && $row = $res->fetch_assoc()) {
    echo "MySQL datadir: " . $row['Value'] . "\n";
} else {
    echo "Could not determine MySQL datadir: " . $conn->error . "\n";
}

$conn->close();

?>
