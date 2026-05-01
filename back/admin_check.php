<?php
/**
 * Admin Authentication Check
 * Verifies that the logged-in user is an admin
 */

session_start();

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header('Location: ../html/auth.php');
    exit;
}

// Check if user is admin
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    http_response_code(403);
    header('Location: ../index.php');
    exit;
}
?>
