<?php
session_start();
require_once '../config/config.php';

// Log activity before destroying session
if (isLoggedIn()) {
    try {
        $conn = getDBConnection();
        $stmt = $conn->prepare("INSERT INTO activity_logs (user_id, action, description, ip_address) VALUES (?, ?, ?, ?)");
        $stmt->execute([
            $_SESSION['user_id'],
            'logout',
            'User logged out',
            $_SERVER['REMOTE_ADDR']
        ]);
    } catch(PDOException $e) {
        // Continue with logout even if logging fails
    }
}

// Clear all session variables
$_SESSION = array();

// Destroy the session cookie
if (isset($_COOKIE[session_name()])) {
    setcookie(session_name(), '', time()-3600, '/');
}

// Destroy remember me cookie if exists
if (isset($_COOKIE['remember_token'])) {
    setcookie('remember_token', '', time()-3600, '/');
}

// Destroy the session
session_destroy();

// Redirect to login page
$_SESSION = array(); // Start new session for flash message
session_start();
$_SESSION['success'] = 'You have been logged out successfully';
header("Location: ../login.php");
exit();
?>
