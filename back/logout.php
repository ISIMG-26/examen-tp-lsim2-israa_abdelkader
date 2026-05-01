<?php
/**
 * Logout Handler
 * Destroys the user session and redirects to home page
 */
session_start();
session_destroy();

// Redirect to home page
header('Location: ../index.php');
exit;
?>
