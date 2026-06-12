<?php
/**
 * Faculty Pages Initialization
 * Include this at the top of every faculty page
 */

// Make sure session is started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Include config
require_once __DIR__ . '/../../config/config.php';

// Check authentication
requireRole(['faculty']);

// Get database connection
if (!isset($conn)) {
    $conn = getDBConnection();
    $GLOBALS['conn'] = $conn;
}

// Get faculty ID
$facultyId = $_SESSION['faculty_id'] ?? null;

if (!$facultyId) {
    $_SESSION['error'] = 'Faculty ID not found in session.';
    header('Location: ../auth/logout.php');
    exit;
}

// Get unread notifications count
$stmt = $conn->prepare("
    SELECT COUNT(*) as count 
    FROM notifications n
    JOIN users u ON n.user_id = u.id
    JOIN faculty f ON u.id = f.user_id
    WHERE f.id = ? AND n.is_read = 0
");
$stmt->execute([$facultyId]);
$unreadNotifications = $stmt->fetch()['count'] ?? 0;

// Get recent notifications for dropdown
$stmt = $conn->prepare("
    SELECT n.*, DATE_FORMAT(n.created_at, '%d %b %H:%i') as formatted_date
    FROM notifications n
    JOIN users u ON n.user_id = u.id
    JOIN faculty f ON u.id = f.user_id
    WHERE f.id = ? 
    ORDER BY n.created_at DESC
    LIMIT 5
");
$stmt->execute([$facultyId]);
$recentNotifications = $stmt->fetchAll();
