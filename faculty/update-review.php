<?php
session_start();
require_once '../config/config.php';

// Check if user is logged in and is a faculty
requireRole(['faculty']);

if (isset($_GET['id']) && isset($_GET['status'])) {
    $conn = getDBConnection();
    $reviewId = $_GET['id'];
    $status = $_GET['status'];
    $facultyId = $_SESSION['faculty_id'];
    
    try {
        // Verify the review belongs to this faculty
        $stmt = $conn->prepare("SELECT * FROM reviews WHERE id = ? AND faculty_id = ?");
        $stmt->execute([$reviewId, $facultyId]);
        $review = $stmt->fetch();
        
        if (!$review) {
            $_SESSION['error'] = 'Review not found or access denied.';
            header('Location: reviews.php');
            exit;
        }
        
        // Update review status
        $stmt = $conn->prepare("UPDATE reviews SET status = ?, updated_at = NOW() WHERE id = ?");
        $stmt->execute([$status, $reviewId]);
        
        // Create notification for student
        if ($status === 'completed') {
            $stmt = $conn->prepare("
                INSERT INTO notifications (user_id, title, message, type, related_id, created_at)
                SELECT u.id, 
                       'Review Completed', 
                       CONCAT('The review for \"', p.title, '\" has been completed'),
                       'success',
                       ?,
                       NOW()
                FROM reviews r
                JOIN projects p ON r.project_id = p.id
                JOIN students s ON p.student_id = s.id
                JOIN users u ON s.user_id = u.id
                WHERE r.id = ?
            ");
            $stmt->execute([$reviewId, $reviewId]);
        }
        
        // Log activity
        $stmt = $conn->prepare("
            INSERT INTO activity_logs (user_id, action, description, created_at)
            VALUES (?, ?, ?, NOW())
        ");
        $stmt->execute([$_SESSION['user_id'], 'updated', 'Updated review #' . $reviewId . ' status to ' . $status]);
        
        $_SESSION['success'] = 'Review status updated successfully!';
    } catch (Exception $e) {
        $_SESSION['error'] = 'Failed to update review: ' . $e->getMessage();
    }
} else {
    $_SESSION['error'] = 'Invalid request parameters.';
}

header('Location: reviews.php');
exit;
