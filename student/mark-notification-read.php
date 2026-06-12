<?php
session_start();
require_once '../config/config.php';
requireRole(['student']);

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $conn = getDBConnection();
    $notification_id = isset($_POST['notification_id']) ? (int)$_POST['notification_id'] : 0;
    $user_id = $_SESSION['user_id'];
    
    if ($notification_id > 0) {
        // Mark specific notification as read
        $stmt = $conn->prepare("UPDATE notifications SET is_read = 1 WHERE id = ? AND user_id = ?");
        if ($stmt->execute([$notification_id, $user_id])) {
            // Get updated unread count
            $stmt = $conn->prepare("SELECT COUNT(*) as count FROM notifications WHERE user_id = ? AND is_read = 0");
            $stmt->execute([$user_id]);
            $unread_count = $stmt->fetch()['count'];
            
            echo json_encode([
                'success' => true,
                'unread_count' => $unread_count
            ]);
        } else {
            echo json_encode(['success' => false, 'message' => 'Failed to update notification']);
        }
    } else {
        echo json_encode(['success' => false, 'message' => 'Invalid notification ID']);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
}
?>
