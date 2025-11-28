<?php
/**
 * PRODUCTION Configuration File
 * 
 * INSTRUCTIONS:
 * 1. After creating your hosting account, get your database credentials
 * 2. Update the values below with your actual hosting database details
 * 3. Rename this file to 'config.php' when uploading to your hosting
 * 4. Keep your local config.php for development
 */

// ============================================
// DATABASE CONFIGURATION - UPDATE THESE!
// ============================================

// Your hosting MySQL hostname (e.g., sqlXXX.infinityfreeapp.com)
define('DB_HOST', 'YOUR_MYSQL_HOSTNAME_HERE');

// Your hosting MySQL username (e.g., epiz_XXXXXXXX)
define('DB_USER', 'YOUR_MYSQL_USERNAME_HERE');

// Your hosting MySQL password
define('DB_PASS', 'YOUR_MYSQL_PASSWORD_HERE');

// Your hosting database name (e.g., epiz_XXXXXXXX_bus_reservation)
define('DB_NAME', 'YOUR_DATABASE_NAME_HERE');

// ============================================
// DO NOT MODIFY BELOW THIS LINE
// ============================================

// Create database connection
function getDBConnection() {
    $conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
    
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }
    
    return $conn;
}

// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Check if user is logged in
function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

// Redirect to login if not logged in
function requireLogin() {
    if (!isLoggedIn()) {
        header('Location: login.php');
        exit();
    }
}

// Check if username exists in database
function usernameExists($username) {
    $conn = getDBConnection();
    $stmt = $conn->prepare("SELECT COUNT(*) AS cnt FROM users WHERE LOWER(username) = LOWER(?)");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $stmt->bind_result($count);
    $stmt->fetch();
    $stmt->close();
    $conn->close();
    return $count > 0;
}

// Check if email exists in database
function emailExists($email) {
    $conn = getDBConnection();
    $stmt = $conn->prepare("SELECT COUNT(*) AS cnt FROM users WHERE LOWER(email) = LOWER(?)");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $stmt->bind_result($count);
    $stmt->fetch();
    $stmt->close();
    $conn->close();
    return $count > 0;
}

// Register a new user
function registerUser($full_name, $username, $email, $password) {
    $conn = getDBConnection();
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);
    $stmt = $conn->prepare("INSERT INTO users (full_name, username, email, password) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssss", $full_name, $username, $email, $hashed_password);
    $result = $stmt->execute();
    $stmt->close();
    $conn->close();
    return $result;
}
?>
