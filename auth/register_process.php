<?php
session_start();
require_once '../config/config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Sanitize inputs
    $name = sanitizeInput($_POST['name']);
    $email = sanitizeInput($_POST['email']);
    $phone = sanitizeInput($_POST['phone']);
    $department = sanitizeInput($_POST['department']);
    $role = sanitizeInput($_POST['role']);
    $password = $_POST['password'];
    $confirmPassword = $_POST['confirm_password'];
    
    // Validation
    if (empty($name) || empty($email) || empty($phone) || empty($department) || empty($password)) {
        $_SESSION['error'] = 'Please fill in all required fields';
        header("Location: ../register.php");
        exit();
    }
    
    if ($password !== $confirmPassword) {
        $_SESSION['error'] = 'Passwords do not match';
        header("Location: ../register.php");
        exit();
    }
    
    if (strlen($password) < 8) {
        $_SESSION['error'] = 'Password must be at least 8 characters long';
        header("Location: ../register.php");
        exit();
    }
    
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $_SESSION['error'] = 'Invalid email address';
        header("Location: ../register.php");
        exit();
    }
    
    try {
        $conn = getDBConnection();
        
        // Check if email already exists
        $stmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->execute([$email]);
        if ($stmt->fetch()) {
            $_SESSION['error'] = 'Email already registered';
            header("Location: ../register.php");
            exit();
        }
        
        // Hash password
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
        
        // Begin transaction
        $conn->beginTransaction();
        
        // Insert user with pending approval status
        $stmt = $conn->prepare("INSERT INTO users (name, email, password, role, phone, status, approval_status) VALUES (?, ?, ?, ?, ?, 'active', 'pending')");
        $stmt->execute([$name, $email, $hashedPassword, $role, $phone]);
        $userId = $conn->lastInsertId();
        
        // Insert role-specific data
        if ($role === 'student') {
            $rollNumber = sanitizeInput($_POST['roll_number']);
            $year = intval($_POST['year']);
            $semester = intval($_POST['semester']);
            
            $stmt = $conn->prepare("INSERT INTO students (user_id, roll_number, department, year, semester) VALUES (?, ?, ?, ?, ?)");
            $stmt->execute([$userId, $rollNumber, $department, $year, $semester]);
            
        } elseif ($role === 'faculty') {
            $employeeId = sanitizeInput($_POST['employee_id']);
            $designation = sanitizeInput($_POST['designation']);
            $qualification = sanitizeInput($_POST['qualification'] ?? '');
            
            $stmt = $conn->prepare("INSERT INTO faculty (user_id, employee_id, department, designation, qualification) VALUES (?, ?, ?, ?, ?)");
            $stmt->execute([$userId, $employeeId, $department, $designation, $qualification]);
        }
        
        // Log activity
        $stmt = $conn->prepare("INSERT INTO activity_logs (user_id, action, description, ip_address) VALUES (?, ?, ?, ?)");
        $stmt->execute([
            $userId,
            'register',
            'New user registration',
            $_SERVER['REMOTE_ADDR']
        ]);
        
        // Commit transaction
        $conn->commit();
        
        $_SESSION['success'] = 'Registration successful! Your account is pending admin approval. You will be able to login once approved.';
        header("Location: ../login.php");
        exit();
        
    } catch(PDOException $e) {
        // Rollback transaction on error
        if ($conn->inTransaction()) {
            $conn->rollBack();
        }
        $_SESSION['error'] = 'Registration failed: ' . $e->getMessage();
        header("Location: ../register.php");
        exit();
    }
} else {
    header("Location: ../register.php");
    exit();
}
?>
