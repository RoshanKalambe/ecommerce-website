<?php
// ============================================================
// logout.php  —  User Logout
// Destroys session and redirects to home page
// ============================================================

require_once 'db_connect.php';

// Destroy all session data
session_unset();
session_destroy();

// Redirect to home page
header("Location: index.php");
exit();
?>