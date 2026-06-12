<?php
session_start();
require_once '../config/config.php';

// Check if user is logged in and is a faculty
requireRole(['faculty']);

$conn = getDBConnection();
$facultyId = $_SESSION['faculty_id'];

// Get faculty details
$stmt = $conn->prepare("
    SELECT 
        u.*,
        f.employee_id,
        f.department,
        f.designation,
        f.specialization,
        f.qualification,
        f.experience_years
    FROM users u
    JOIN faculty f ON u.id = f.user_id
    WHERE f.id = ?
");
$stmt->execute([$facultyId]);
$faculty = $stmt->fetch();

// Safe HTML helper for nullable values (prevents PHP 8.1+ deprecation warnings)
$h = static function ($value): string {
    return htmlspecialchars((string)($value ?? ''), ENT_QUOTES, 'UTF-8');
};

$profilePhoto = !empty($faculty['profile_photo']) ? $faculty['profile_photo'] : '../assets/images/default-avatar.png';

// Get faculty statistics
$stmt = $conn->prepare("
    SELECT 
        COUNT(DISTINCT p.student_id) as total_students,
        COUNT(DISTINCT p.id) as total_projects,
        COUNT(DISTINCT CASE WHEN p.status = 'in_progress' THEN p.id END) as active_projects,
        COUNT(DISTINCT e.id) as total_evaluations,
        AVG(e.marks) as avg_marks
    FROM projects p
    LEFT JOIN evaluations e ON p.id = e.project_id
    WHERE p.faculty_id = ?
");
$stmt->execute([$facultyId]);
$stats = $stmt->fetch();

// Handle profile update
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_profile'])) {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);
    $department = trim($_POST['department']);
    $designation = trim($_POST['designation']);
    $specialization = trim($_POST['specialization']);
    
    try {
        $conn->beginTransaction();
        
        // Update users table
        $stmt = $conn->prepare("UPDATE users SET name = ?, email = ?, phone = ? WHERE id = ?");
        $stmt->execute([$name, $email, $phone, $_SESSION['user_id']]);
        
        // Update faculty table
        $stmt = $conn->prepare("
            UPDATE faculty 
            SET department = ?, designation = ?, specialization = ? 
            WHERE id = ?
        ");
        $stmt->execute([$department, $designation, $specialization, $facultyId]);
        
        $conn->commit();
        
        $_SESSION['name'] = $name;
        $_SESSION['success'] = 'Profile updated successfully!';
        header('Location: profile.php');
        exit;
    } catch (Exception $e) {
        $conn->rollBack();
        $error = 'Failed to update profile. Please try again.';
    }
}

// Handle password change
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['change_password'])) {
    $currentPassword = $_POST['current_password'];
    $newPassword = $_POST['new_password'];
    $confirmPassword = $_POST['confirm_password'];
    
    // Verify current password
    $stmt = $conn->prepare("SELECT password FROM users WHERE id = ?");
    $stmt->execute([$_SESSION['user_id']]);
    $user = $stmt->fetch();
    
    if (!password_verify($currentPassword, $user['password'])) {
        $passwordError = 'Current password is incorrect';
    } elseif ($newPassword !== $confirmPassword) {
        $passwordError = 'New passwords do not match';
    } elseif (strlen($newPassword) < 6) {
        $passwordError = 'Password must be at least 6 characters long';
    } else {
        $hashedPassword = password_hash($newPassword, PASSWORD_DEFAULT);
        $stmt = $conn->prepare("UPDATE users SET password = ? WHERE id = ?");
        $stmt->execute([$hashedPassword, $_SESSION['user_id']]);
        
        $_SESSION['success'] = 'Password changed successfully!';
        header('Location: profile.php');
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profile - Faculty Portal</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <!-- Sidebar -->
    <div class="sidebar">
        <div class="sidebar-brand">
            <i class="fas fa-chalkboard-teacher"></i> Faculty Portal
        </div>
        <ul class="nav flex-column">
            <li class="nav-item">
                <a class="nav-link" href="dashboard.php">
                    <i class="fas fa-home"></i> Dashboard
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="my-students.php">
                    <i class="fas fa-users"></i> My Students
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="projects.php">
                    <i class="fas fa-project-diagram"></i> Assigned Projects
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="submissions.php">
                    <i class="fas fa-file-alt"></i> Review Submissions
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="evaluations.php">
                    <i class="fas fa-star"></i> Evaluations
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="reviews.php">
                    <i class="fas fa-calendar-alt"></i> Schedule Reviews
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="reports.php">
                    <i class="fas fa-chart-bar"></i> Reports
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link active" href="profile.php">
                    <i class="fas fa-user"></i> Profile
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="../auth/logout.php">
                    <i class="fas fa-sign-out-alt"></i> Logout
                </a>
            </li>
        </ul>
    </div>

    <!-- Main Content -->
    <div class="main-content">
        <!-- Top Navbar -->
        <div class="top-navbar">
            <div>
                <button class="btn btn-outline-secondary d-md-none" id="sidebarToggle">
                    <i class="fas fa-bars"></i>
                </button>
                <h4 class="mb-0 d-inline ms-3">My Profile</h4>
            </div>
            <div class="d-flex align-items-center">
                <div class="dropdown">
                    <button class="btn btn-light dropdown-toggle" type="button" data-bs-toggle="dropdown">
                        <i class="fas fa-user-circle"></i> <?php echo $h($_SESSION['name'] ?? ''); ?>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li><a class="dropdown-item" href="profile.php"><i class="fas fa-user"></i> Profile</a></li>
                        <li><a class="dropdown-item" href="../auth/logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
                    </ul>
                </div>
            </div>
        </div>

        <!-- Content Container -->
        <div class="container-fluid">

            <?php if (isset($_SESSION['success'])): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <?php 
                echo $_SESSION['success']; 
                unset($_SESSION['success']);
                ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
            <?php endif; ?>

            <?php if (isset($error)): ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <?php echo $error; ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
            <?php endif; ?>

            <div class="row">
                <!-- Left Column - Profile Info -->
                <div class="col-md-4">
                    <!-- Profile Card -->
                    <div class="card mb-4">
                        <div class="card-body text-center">
                            <img src="<?php echo $h($profilePhoto); ?>" 
                                 alt="Profile Photo" 
                                 class="rounded-circle mb-3" 
                                 style="width: 150px; height: 150px; object-fit: cover;">
                            <h4><?php echo $h($faculty['name'] ?? ''); ?></h4>
                            <p class="text-muted mb-2"><?php echo $h($faculty['designation'] ?? ''); ?></p>
                            <p class="text-muted"><?php echo $h($faculty['department'] ?? ''); ?></p>
                            <button class="btn btn-outline-primary btn-sm" data-bs-toggle="modal" data-bs-target="#uploadPhotoModal">
                                <i class="fas fa-camera"></i> Change Photo
                            </button>
                        </div>
                    </div>

                    <!-- Statistics Card -->
                    <div class="card">
                        <div class="card-header">
                            <h6 class="mb-0"><i class="fas fa-chart-bar"></i> Statistics</h6>
                        </div>
                        <div class="card-body">
                            <div class="mb-3">
                                <div class="d-flex justify-content-between mb-1">
                                    <span>Total Students</span>
                                    <strong><?php echo $stats['total_students'] ?: 0; ?></strong>
                                </div>
                            </div>
                            <div class="mb-3">
                                <div class="d-flex justify-content-between mb-1">
                                    <span>Total Projects</span>
                                    <strong><?php echo $stats['total_projects'] ?: 0; ?></strong>
                                </div>
                            </div>
                            <div class="mb-3">
                                <div class="d-flex justify-content-between mb-1">
                                    <span>Active Projects</span>
                                    <strong class="text-success"><?php echo $stats['active_projects'] ?: 0; ?></strong>
                                </div>
                            </div>
                            <div class="mb-3">
                                <div class="d-flex justify-content-between mb-1">
                                    <span>Evaluations Given</span>
                                    <strong><?php echo $stats['total_evaluations'] ?: 0; ?></strong>
                                </div>
                            </div>
                            <div>
                                <div class="d-flex justify-content-between mb-1">
                                    <span>Average Marks</span>
                                    <strong class="text-primary"><?php echo number_format($stats['avg_marks'] ?: 0, 1); ?>%</strong>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Right Column - Profile Details -->
                <div class="col-md-8">
                    <!-- Personal Information -->
                    <div class="card mb-4">
                        <div class="card-header">
                            <h5 class="mb-0"><i class="fas fa-user-edit"></i> Personal Information</h5>
                        </div>
                        <div class="card-body">
                            <form method="POST">
                                <div class="row mb-3">
                                    <div class="col-md-6">
                                        <label class="form-label">Full Name</label>
                                        <input type="text" name="name" class="form-control" 
                                               value="<?php echo $h($faculty['name'] ?? ''); ?>" required>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">Employee ID</label>
                                        <input type="text" class="form-control" 
                                               value="<?php echo $h($faculty['employee_id'] ?? ''); ?>" disabled>
                                    </div>
                                </div>
                                <div class="row mb-3">
                                    <div class="col-md-6">
                                        <label class="form-label">Email Address</label>
                                        <input type="email" name="email" class="form-control" 
                                               value="<?php echo $h($faculty['email'] ?? ''); ?>" required>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">Phone Number</label>
                                        <input type="tel" name="phone" class="form-control" 
                                               value="<?php echo $h($faculty['phone'] ?? ''); ?>" required>
                                    </div>
                                </div>
                                <div class="row mb-3">
                                    <div class="col-md-6">
                                        <label class="form-label">Department</label>
                                        <input type="text" name="department" class="form-control" 
                                               value="<?php echo $h($faculty['department'] ?? ''); ?>" required>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">Designation</label>
                                        <input type="text" name="designation" class="form-control" 
                                               value="<?php echo $h($faculty['designation'] ?? ''); ?>" required>
                                    </div>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Specialization</label>
                                    <input type="text" name="specialization" class="form-control" 
                                           value="<?php echo $h($faculty['specialization'] ?? ''); ?>">
                                </div>
                                <div class="row mb-3">
                                    <div class="col-md-6">
                                        <label class="form-label">Qualification</label>
                                        <input type="text" class="form-control" 
                                               value="<?php echo $h(($faculty['qualification'] ?? '') !== '' ? $faculty['qualification'] : 'Not specified'); ?>" disabled>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">Experience (Years)</label>
                                        <input type="text" class="form-control" 
                                               value="<?php echo $h(isset($faculty['experience_years']) && $faculty['experience_years'] !== '' ? $faculty['experience_years'] : 'Not specified'); ?>" disabled>
                                    </div>
                                </div>
                                <button type="submit" name="update_profile" class="btn btn-primary">
                                    <i class="fas fa-save"></i> Update Profile
                                </button>
                            </form>
                        </div>
                    </div>

                    <!-- Change Password -->
                    <div class="card">
                        <div class="card-header">
                            <h5 class="mb-0"><i class="fas fa-lock"></i> Change Password</h5>
                        </div>
                        <div class="card-body">
                            <?php if (isset($passwordError)): ?>
                            <div class="alert alert-danger"><?php echo $passwordError; ?></div>
                            <?php endif; ?>
                            
                            <form method="POST">
                                <div class="mb-3">
                                    <label class="form-label">Current Password</label>
                                    <input type="password" name="current_password" class="form-control" required>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">New Password</label>
                                    <input type="password" name="new_password" class="form-control" 
                                           minlength="6" required>
                                    <small class="text-muted">Minimum 6 characters</small>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Confirm New Password</label>
                                    <input type="password" name="confirm_password" class="form-control" required>
                                </div>
                                <button type="submit" name="change_password" class="btn btn-warning">
                                    <i class="fas fa-key"></i> Change Password
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Upload Photo Modal -->
    <div class="modal fade" id="uploadPhotoModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Upload Profile Photo</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form action="upload-photo.php" method="POST" enctype="multipart/form-data">
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label">Select Photo</label>
                            <input type="file" name="photo" class="form-control" accept="image/*" required>
                            <small class="text-muted">Maximum file size: 2MB. Supported formats: JPG, PNG</small>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary">Upload</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="../assets/js/main.js"></script>
</body>
</html>
