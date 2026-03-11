<?php
/**
 * Logout Page
 * Week 3: Back-End Development - Session Management
 */

session_start();

// Destroy the session
session_destroy();

// Redirect to login page
header("Location: index.php");
exit();

?>
