<?php
session_start();
require_once '../config/config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = sanitizeInput($_POST['email']);
    $password = $_POST['password'];
    $remember = isset($_POST['remember']);
    
    if (empty($email) || empty($password)) {
        $_SESSION['error'] = 'Please fill in all fields';
        header("Location: ../login.php");
        exit();
    }
    
    try {
        $conn = getDBConnection();
        
        // Fetch user by email
        $stmt = $conn->prepare("SELECT * FROM users WHERE email = ? AND status = 'active'");
        $stmt->execute([$email]);
        $user = $stmt->fetch();
        
        if ($user && password_verify($password, $user['password'])) {
            // Check if user is approved by admin
            if ($user['approval_status'] !== 'approved') {
                if ($user['approval_status'] === 'pending') {
                    $_SESSION['error'] = 'Your account is pending admin approval. Please wait for approval before logging in.';
                } elseif ($user['approval_status'] === 'rejected') {
                    $_SESSION['error'] = 'Your account registration was rejected. Please contact the administrator.';
                } else {
                    $_SESSION['error'] = 'Your account is not approved for login.';
                }
                header("Location: ../login.php");
                exit();
            }
            
            // Password is correct and user is approved, create session
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['name'] = $user['name'];
            $_SESSION['email'] = $user['email'];
            $_SESSION['role'] = $user['role'];
            $_SESSION['profile_photo'] = $user['profile_photo'];
            
            // Get additional info based on role
            if ($user['role'] === 'student') {
                $stmt = $conn->prepare("SELECT * FROM students WHERE user_id = ?");
                $stmt->execute([$user['id']]);
                $studentInfo = $stmt->fetch();
                $_SESSION['student_id'] = $studentInfo['id'];
                $_SESSION['roll_number'] = $studentInfo['roll_number'];
                $_SESSION['department'] = $studentInfo['department'];
            } elseif ($user['role'] === 'faculty') {
                $stmt = $conn->prepare("SELECT * FROM faculty WHERE user_id = ?");
                $stmt->execute([$user['id']]);
                $facultyInfo = $stmt->fetch();
                $_SESSION['faculty_id'] = $facultyInfo['id'];
                $_SESSION['employee_id'] = $facultyInfo['employee_id'];
                $_SESSION['department'] = $facultyInfo['department'];
            }
            
            // Log activity
            $stmt = $conn->prepare("INSERT INTO activity_logs (user_id, action, description, ip_address) VALUES (?, ?, ?, ?)");
            $stmt->execute([
                $user['id'],
                'login',
                'User logged in successfully',
                $_SERVER['REMOTE_ADDR']
            ]);
            
            // Remember me functionality
            if ($remember) {
                $token = generateToken();
                setcookie('remember_token', $token, time() + (86400 * 30), "/"); // 30 days
                // Store token in database (implement this if needed)
            }
            
            $_SESSION['success'] = 'Login successful!';
            redirectToDashboard($user['role']);
            
        } else {
            $_SESSION['error'] = 'Invalid email or password';
            header("Location: ../login.php");
            exit();
        }
        
    } catch(PDOException $e) {
        $_SESSION['error'] = 'Database error: ' . $e->getMessage();
        header("Location: ../login.php");
        exit();
    }
} else {
    header("Location: ../login.php");
    exit();
}
?>
