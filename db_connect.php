<?php
// ============================================================
// db_connect.php
// Creates a MySQLi connection to the ecommerce_db database.
// Include this file on every page that needs database access.
// Also starts session for user authentication.
// ============================================================

// Start session for user authentication
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Database configuration (default XAMPP credentials)
$host     = "localhost";
$username = "root";
$password = "";            // Default XAMPP MySQL password is empty
$database = "ecommerce_db";

// Establish the connection using MySQLi procedural style
$conn = mysqli_connect($host, $username, $password, $database);

// Stop execution if the connection fails
if (!$conn) {
    die("Database connection failed: " . mysqli_connect_error());
}

// Set charset to utf8mb4 for proper character handling
mysqli_set_charset($conn, "utf8mb4");

// Helper function to check if user is logged in
function is_logged_in() {
    return isset($_SESSION['user_id']) && !empty($_SESSION['user_id']);
}

// Helper function to get current user ID
function get_current_user_id() {
    return $_SESSION['user_id'] ?? null;
}

// Helper function to get current user data
function get_logged_in_user() {
    global $conn;
    if (!is_logged_in()) {
        return null;
    }
    
    $user_id = get_current_user_id();
    $query = "SELECT id, full_name, email, phone, address FROM users WHERE id = $user_id";
    $result = mysqli_query($conn, $query);
    
    if ($result && mysqli_num_rows($result) > 0) {
        return mysqli_fetch_assoc($result);
    }
    return null;
}

// Helper function to get cart count for current user
function get_cart_count() {
    global $conn;
    if (!is_logged_in()) {
        return 0;
    }
    
    $user_id = get_current_user_id();
    $query = "SELECT SUM(quantity) as total FROM cart WHERE user_id = $user_id";
    $result = mysqli_query($conn, $query);
    
    if ($result && mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_assoc($result);
        return $row['total'] ?? 0;
    }
    return 0;
}
?>
