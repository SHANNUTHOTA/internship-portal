<?php
session_start();
require_once '../config/config.php';
requireRole(['admin']);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $conn = getDBConnection();
    $projectId = $_POST['project_id'] ?? null;
    $action = $_POST['action'] ?? null;
    $facultyId = $_POST['faculty_id'] ?? null;
    $rejectionReason = trim($_POST['rejection_reason'] ?? '');
    
    if (!$projectId || !$action) {
        $_SESSION['error'] = 'Missing required parameters.';
        header('Location: projects.php');
        exit;
    }
    
    try {
        // Get project details
        $stmt = $conn->prepare("
            SELECT p.*, s.roll_number, u.name as student_name, u.id as user_id
            FROM projects p
            JOIN students s ON p.student_id = s.id
            JOIN users u ON s.user_id = u.id
            WHERE p.id = ?
        ");
        $stmt->execute([$projectId]);
        $project = $stmt->fetch();
        
        if (!$project) {
            $_SESSION['error'] = 'Project not found.';
            header('Location: projects.php');
            exit;
        }
        
        if ($action === 'approve') {
            // Check if faculty is assigned
            if (!$facultyId) {
                $_SESSION['error'] = 'Please assign a faculty guide before approving the project.';
                header('Location: projects.php');
                exit;
            }
            
            // Update project status to approved and assign faculty
            $stmt = $conn->prepare("
                UPDATE projects 
                SET status = 'approved', 
                    faculty_id = ?,
                    approved_at = NOW(),
                    start_date = CURDATE()
                WHERE id = ?
            ");
            $stmt->execute([$facultyId, $projectId]);
            
            // Create notification for student
            $stmt = $conn->prepare("
                INSERT INTO notifications (user_id, title, message, type, related_id, created_at)
                VALUES (?, 'Project Approved', ?, 'success', ?, NOW())
            ");
            $message = "Your project proposal '" . $project['title'] . "' has been approved. A faculty guide has been assigned to you.";
            $stmt->execute([$project['user_id'], $message, $projectId]);
            
            // Create notification for faculty
            $stmt = $conn->prepare("
                SELECT u.id FROM faculty f JOIN users u ON f.user_id = u.id WHERE f.id = ?
            ");
            $stmt->execute([$facultyId]);
            $facultyUserId = $stmt->fetch()['id'] ?? null;
            
            if ($facultyUserId) {
                $stmt = $conn->prepare("
                    INSERT INTO notifications (user_id, title, message, type, related_id, created_at)
                    VALUES (?, 'New Project Assigned', ?, 'info', ?, NOW())
                ");
                $message = "You have been assigned as a guide for the project '" . $project['title'] . "' by " . $project['student_name'] . ".";
                $stmt->execute([$facultyUserId, $message, $projectId]);
            }
            
            $_SESSION['success'] = 'Project approved successfully and faculty assigned!';
            
        } elseif ($action === 'reject') {
            if (empty($rejectionReason)) {
                $_SESSION['error'] = 'Rejection reason is required.';
                header('Location: projects.php');
                exit;
            }
            
            // Update project status to rejected
            $stmt = $conn->prepare("
                UPDATE projects 
                SET status = 'rejected'
                WHERE id = ?
            ");
            $stmt->execute([$projectId]);
            
            // Create notification for student with rejection reason
            $stmt = $conn->prepare("
                INSERT INTO notifications (user_id, title, message, type, related_id, created_at)
                VALUES (?, 'Project Rejected', ?, 'error', ?, NOW())
            ");
            $message = "Your project proposal '" . $project['title'] . "' has been rejected. Reason: " . $rejectionReason;
            $stmt->execute([$project['user_id'], $message, $projectId]);
            
            $_SESSION['success'] = 'Project rejected successfully!';
        }
        
        // Log activity
        $stmt = $conn->prepare("
            INSERT INTO activity_logs (user_id, action, description, created_at)
            VALUES (?, ?, ?, NOW())
        ");
        $actionText = $action === 'approve' ? 'approved' : 'rejected';
        $description = ucfirst($actionText) . " project: " . $project['title'];
        $stmt->execute([$_SESSION['user_id'], $actionText . '_project', $description]);
        
    } catch (Exception $e) {
        $_SESSION['error'] = 'Failed to process request: ' . $e->getMessage();
    }
} else {
    $_SESSION['error'] = 'Invalid request method.';
}

header('Location: projects.php');
exit;
