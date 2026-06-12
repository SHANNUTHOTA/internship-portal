<?php
session_start();
require_once '../config/config.php';

// Check if user is logged in and is a faculty
requireRole(['faculty']);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $conn = getDBConnection();
    $submissionId = $_POST['submission_id'] ?? null;
    $status = $_POST['status'] ?? null;
    $rejectionReason = trim($_POST['rejection_reason'] ?? '');
    $facultyId = $_SESSION['faculty_id'] ?? null;
    
    // Validate inputs
    if (!$submissionId || !$status || !$facultyId) {
        $_SESSION['error'] = 'Missing required parameters.';
        header('Location: submissions.php');
        exit;
    }
    
    // Validate rejection reason if status is rejected
    if ($status === 'rejected' && empty($rejectionReason)) {
        $_SESSION['error'] = 'Rejection reason is required.';
        header('Location: submissions.php');
        exit;
    }
    
    // Validate status
    if (!in_array($status, ['approved', 'rejected', 'reviewed', 'needs_revision'])) {
        $_SESSION['error'] = 'Invalid status value.';
        header('Location: submissions.php');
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
        // Verify the submission belongs to a project assigned to this faculty
        $stmt = $conn->prepare("
            SELECT ps.*, p.faculty_id 
            FROM progress_submissions ps
            JOIN projects p ON ps.project_id = p.id
            WHERE ps.id = ? AND p.faculty_id = ?
        ");
        $stmt->execute([$submissionId, $facultyId]);
        $submission = $stmt->fetch();
        
        if (!$submission) {
            $_SESSION['error'] = 'Submission not found or access denied.';
            header('Location: submissions.php');
            exit;
        }
        
        // Update submission status
        $stmt = $conn->prepare("
            UPDATE progress_submissions 
            SET status = ?
            WHERE id = ?
        ");
        $stmt->execute([$dbStatus, $submissionId]);
        
        // Create notification for student
        $notificationMessage = '';
        if ($status === 'rejected' && !empty($rejectionReason)) {
            $notificationMessage = "Your Week submission has been rejected. Reason: " . $rejectionReason;
        } else {
            $notificationMessage = "Your Week submission has been " . $status;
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
        $stmt->execute([ucfirst($status === 'approved' ? 'approved' : 'rejected'), $notificationMessage, $notificationType, $submissionId, $submissionId]);
        
        $_SESSION['success'] = 'Submission ' . $status . ' successfully!';
    } catch (Exception $e) {
        $_SESSION['error'] = 'Failed to review submission: ' . $e->getMessage();
    }
} else {
    $_SESSION['error'] = 'Invalid request method.';
}

header('Location: submissions.php');
exit;
