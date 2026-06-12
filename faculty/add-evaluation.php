<?php
session_start();
require_once '../config/config.php';

// Check if user is logged in and is a faculty
requireRole(['faculty']);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $conn = getDBConnection();
    $projectId = $_POST['project_id'];
    $marks = $_POST['marks'];
    $max_marks = $_POST['max_marks'] ?? 100;
    $feedback = trim($_POST['feedback']);
    $strengths = trim($_POST['strengths']);
    $improvements = trim($_POST['improvements']);
    $evaluationType = $_POST['evaluation_type'] ?? 'weekly';
    $facultyId = $_SESSION['faculty_id'];
    
    try {
        // Verify the project is assigned to this faculty
        $stmt = $conn->prepare("SELECT * FROM projects WHERE id = ? AND faculty_id = ?");
        $stmt->execute([$projectId, $facultyId]);
        $project = $stmt->fetch();
        
        if (!$project) {
            $_SESSION['error'] = 'Project not found or access denied.';
            header('Location: projects.php');
            exit;
        }
        
        // Insert evaluation
        $stmt = $conn->prepare("
            INSERT INTO evaluations (project_id, faculty_id, evaluation_type, marks, max_marks, feedback, strengths, improvements, evaluated_at, created_at)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, NOW(), NOW())
        ");
        $stmt->execute([$projectId, $facultyId, $evaluationType, $marks, $max_marks, $feedback, $strengths, $improvements]);
        $evaluationId = $conn->lastInsertId();
        
        // Create notification for student
        $stmt = $conn->prepare("
            INSERT INTO notifications (user_id, title, message, type, related_id, created_at)
            SELECT u.id, 
                   'New Evaluation Received', 
                   CONCAT('Your project \"', p.title, '\" has been evaluated. Marks: ', ?, '/100'),
                   'success',
                   ?,
                   NOW()
            FROM projects p
            JOIN students s ON p.student_id = s.id
            JOIN users u ON s.user_id = u.id
            WHERE p.id = ?
        ");
        $stmt->execute([$marks, $evaluationId, $projectId]);
        
        // Log activity
        $stmt = $conn->prepare("
            INSERT INTO activity_logs (user_id, action, description, created_at)
            VALUES (?, ?, ?, NOW())
        ");
        $stmt->execute([$_SESSION['user_id'], 'created', 'Added evaluation #' . $evaluationId . ' for project #' . $projectId . ' with marks: ' . $marks . '/100']);
        
        $_SESSION['success'] = 'Evaluation added successfully!';
        header('Location: project-details.php?id=' . $projectId);
    } catch (Exception $e) {
        $_SESSION['error'] = 'Failed to add evaluation: ' . $e->getMessage();
        header('Location: project-details.php?id=' . $projectId);
    }
} else {
    $_SESSION['error'] = 'Invalid request method.';
    header('Location: projects.php');
}
exit;
