<?php
session_start();
require_once '../config/config.php';

// Check if user is logged in and is a faculty
requireRole(['faculty']);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $conn = getDBConnection();
    $projectId = $_POST['project_id'];
    $scheduledAt = $_POST['scheduled_at'];
    $duration = $_POST['duration'] ?? 30;
    $location = trim($_POST['location'] ?? '');
    $meetingLink = trim($_POST['meeting_link'] ?? '');
    $notes = trim($_POST['notes'] ?? '');
    $facultyId = $_SESSION['faculty_id'];
    
    try {
        // Verify the project is assigned to this faculty
        $stmt = $conn->prepare("SELECT * FROM projects WHERE id = ? AND faculty_id = ?");
        $stmt->execute([$projectId, $facultyId]);
        $project = $stmt->fetch();
        
        if (!$project) {
            $_SESSION['error'] = 'Project not found or access denied.';
            header('Location: reviews.php');
            exit;
        }
        
        // Insert review
        $stmt = $conn->prepare("
            INSERT INTO reviews (project_id, faculty_id, scheduled_at, duration, location, meeting_link, notes, status, created_at)
            VALUES (?, ?, ?, ?, ?, ?, ?, 'scheduled', NOW())
        ");
        $stmt->execute([$projectId, $facultyId, $scheduledAt, $duration, $location, $meetingLink, $notes]);
        $reviewId = $conn->lastInsertId();
        
        // Create notification for student
        $stmt = $conn->prepare("
            INSERT INTO notifications (user_id, title, message, type, related_id, created_at)
            SELECT u.id, 
                   'Review Scheduled', 
                   CONCAT('A review has been scheduled for \"', p.title, '\" on ', DATE_FORMAT(?, '%d %b %Y at %h:%i %p')),
                   'info',
                   ?,
                   NOW()
            FROM projects p
            JOIN students s ON p.student_id = s.id
            JOIN users u ON s.user_id = u.id
            WHERE p.id = ?
        ");
        $stmt->execute([$scheduledAt, $reviewId, $projectId]);
        
        // Log activity
        $stmt = $conn->prepare("
            INSERT INTO activity_logs (user_id, action, description, created_at)
            VALUES (?, ?, ?, NOW())
        ");
        $stmt->execute([$_SESSION['user_id'], 'created', 'Scheduled review #' . $reviewId . ' for project #' . $projectId]);
        
        $_SESSION['success'] = 'Review scheduled successfully!';
    } catch (Exception $e) {
        $_SESSION['error'] = 'Failed to schedule review: ' . $e->getMessage();
    }
} else {
    $_SESSION['error'] = 'Invalid request method.';
}

header('Location: reviews.php');
exit;
