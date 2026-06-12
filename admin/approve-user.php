<?php
session_start();
require_once '../config/config.php';

// Check if user is admin
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    $_SESSION['error'] = 'Unauthorized access';
    header("Location: ../login.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'];
    $userId = intval($_POST['user_id']);
    $adminId = $_SESSION['user_id'];
    
    try {
        $conn = getDBConnection();
        
        if ($action === 'approve') {
            // Approve the user
            $stmt = $conn->prepare("
                UPDATE users 
                SET approval_status = 'approved', 
                    approved_by = ?, 
                    approved_at = NOW() 
                WHERE id = ?
            ");
            $stmt->execute([$adminId, $userId]);
            
            // Get user details for notification
            $stmt = $conn->prepare("SELECT name, email, role FROM users WHERE id = ?");
            $stmt->execute([$userId]);
            $user = $stmt->fetch();
            
            // Create notification for the user
            $stmt = $conn->prepare("
                INSERT INTO notifications (user_id, title, message, type, link) 
                VALUES (?, ?, ?, ?, ?)
            ");
            $stmt->execute([
                $userId,
                'Account Approved',
                'Your account has been approved by the administrator. You can now login and access the portal.',
                'success',
                '/login.php'
            ]);
            
            // Log activity
            $stmt = $conn->prepare("
                INSERT INTO activity_logs (user_id, action, description, ip_address) 
                VALUES (?, ?, ?, ?)
            ");
            $stmt->execute([
                $adminId,
                'approve_user',
                "Approved user registration for {$user['name']} ({$user['role']})",
                $_SERVER['REMOTE_ADDR']
            ]);
            
            // Send email notification (optional - uncomment if email is configured)
            /*
            $to = $user['email'];
            $subject = 'Account Approved - Internship Portal';
            $message = "Dear {$user['name']},\n\nYour account has been approved. You can now login to the portal.\n\nThank you!";
            $headers = 'From: noreply@portal.com';
            mail($to, $subject, $message, $headers);
            */
            
            $_SESSION['success'] = "User '{$user['name']}' has been approved successfully!";
            
        } elseif ($action === 'reject') {
            $rejectionReason = sanitizeInput($_POST['rejection_reason']);
            
            if (empty($rejectionReason)) {
                $_SESSION['error'] = 'Please provide a reason for rejection';
                header("Location: user-approvals.php");
                exit();
            }
            
            // Reject the user
            $stmt = $conn->prepare("
                UPDATE users 
                SET approval_status = 'rejected', 
                    rejection_reason = ?, 
                    approved_by = ?, 
                    approved_at = NOW() 
                WHERE id = ?
            ");
            $stmt->execute([$rejectionReason, $adminId, $userId]);
            
            // Get user details
            $stmt = $conn->prepare("SELECT name, email, role FROM users WHERE id = ?");
            $stmt->execute([$userId]);
            $user = $stmt->fetch();
            
            // Create notification for the user
            $stmt = $conn->prepare("
                INSERT INTO notifications (user_id, title, message, type, link) 
                VALUES (?, ?, ?, ?, ?)
            ");
            $stmt->execute([
                $userId,
                'Account Registration Rejected',
                "Your account registration has been rejected. Reason: {$rejectionReason}. Please contact the administrator for more information.",
                'error',
                '/contact.php'
            ]);
            
            // Log activity
            $stmt = $conn->prepare("
                INSERT INTO activity_logs (user_id, action, description, ip_address) 
                VALUES (?, ?, ?, ?)
            ");
            $stmt->execute([
                $adminId,
                'reject_user',
                "Rejected user registration for {$user['name']} ({$user['role']}). Reason: {$rejectionReason}",
                $_SERVER['REMOTE_ADDR']
            ]);
            
            // Send email notification (optional)
            /*
            $to = $user['email'];
            $subject = 'Account Registration Status - Internship Portal';
            $message = "Dear {$user['name']},\n\nUnfortunately, your account registration has been rejected.\n\nReason: {$rejectionReason}\n\nPlease contact the administrator for more information.";
            $headers = 'From: noreply@portal.com';
            mail($to, $subject, $message, $headers);
            */
            
            $_SESSION['success'] = "User '{$user['name']}' registration has been rejected.";
        }
        
    } catch (PDOException $e) {
        $_SESSION['error'] = 'Database error: ' . $e->getMessage();
    }
}

header("Location: user-approvals.php");
exit();
?>
