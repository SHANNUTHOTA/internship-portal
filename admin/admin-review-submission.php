<?php
session_start();
require_once '../config/config.php';

// Check if user is logged in and is an admin
requireRole(['admin']);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $conn = getDBConnection();
    $submissionId = $_POST['submission_id'] ?? null;
    $status = $_POST['status'] ?? null;
    $rejectionReason = trim($_POST['rejection_reason'] ?? '');
    
    // Validate inputs
    if (!$submissionId || !$status) {
        $_SESSION['error'] = 'Missing required parameters.';
        header('Location: review-submissions.php');
        exit;
    }
    
    // Validate rejection reason if status is rejected
    if ($status === 'rejected' && empty($rejectionReason)) {
        $_SESSION['error'] = 'Rejection reason is required.';
        header('Location: review-submissions.php');
        exit;
    }
    
    // Validate status
    if (!in_array($status, ['approved', 'rejected', 'reviewed', 'needs_revision'])) {
        $_SESSION['error'] = 'Invalid status value.';
        header('Location: review-submissions.php');
        exit;
    }
    
    // Map status values to database enum
    $dbStatus = $status;
    if ($status === 'approved') {
        $dbStatus = 'reviewed';
    } elseif ($status === 'rejected') {
        $dbStatus = 'needs_revision';
    }
    
    try {
        // Admin can review any submission (no faculty_id check)
        $stmt = $conn->prepare("SELECT ps.*, p.title as project_title FROM progress_submissions ps JOIN projects p ON ps.project_id = p.id WHERE ps.id = ?");
        $stmt->execute([$submissionId]);
        $submission = $stmt->fetch();
        
        if (!$submission) {
            $_SESSION['error'] = 'Submission not found.';
            header('Location: review-submissions.php');
            exit;
        }
        
        // Update submission status
        $stmt = $conn->prepare("UPDATE progress_submissions SET status = ? WHERE id = ?");
        $stmt->execute([$dbStatus, $submissionId]);
        
        // Create notification for student
        $notificationMessage = '';
        if ($status === 'rejected' && !empty($rejectionReason)) {
            $notificationMessage = "Your Week submission has been rejected by Admin. Reason: " . $rejectionReason;
        } else {
            $notificationMessage = "Your Week submission has been approved by Admin";
        }
        
        $stmt = $conn->prepare("
            INSERT INTO notifications (user_id, title, message, type, related_id, created_at)
            SELECT u.id, 
                   CONCAT('Submission ', ?), 
                   CONCAT(?, ' (Week ', ps.week_number, ')'),
                   ?,
                   ?,
                   NOW()
            FROM progress_submissions ps
            JOIN projects p ON ps.project_id = p.id
            JOIN students s ON p.student_id = s.id
            JOIN users u ON s.user_id = u.id
            WHERE ps.id = ?
        ");
        $notificationType = ($status === 'approved') ? 'success' : 'warning';
        $stmt->execute([ucfirst($status === 'approved' ? 'Approved' : 'Rejected'), $notificationMessage, $notificationType, $submissionId, $submissionId]);
        
        // Log activity
        $actionDesc = ($status === 'approved') 
            ? "Admin approved submission for project: " . $submission['project_title'] . " (Week " . $submission['week_number'] . ")"
            : "Admin rejected submission for project: " . $submission['project_title'] . " (Week " . $submission['week_number'] . ")";
            
        $stmt = $conn->prepare("INSERT INTO activity_logs (user_id, action, description, ip_address, created_at) VALUES (?, ?, ?, ?, NOW())");
        $stmt->execute([$_SESSION['user_id'], 'review_submission', $actionDesc, $_SERVER['REMOTE_ADDR']]);
        
        $_SESSION['success'] = 'Submission ' . ($status === 'approved' ? 'approved' : 'rejected') . ' successfully!';
    } catch (Exception $e) {
        $_SESSION['error'] = 'Failed to review submission: ' . $e->getMessage();
    }
} else {
    $_SESSION['error'] = 'Invalid request method.';
}

header('Location: review-submissions.php');
exit;
