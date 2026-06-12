<?php
session_start();
require_once '../config/config.php';
requireRole(['student']);

$conn = getDBConnection();
$userId = $_SESSION['user_id'];
$studentId = $_SESSION['student_id'];

// Get user and student data
$stmt = $conn->prepare("
    SELECT u.*, s.roll_number, s.department, s.year, s.semester
    FROM users u
    JOIN students s ON u.id = s.user_id
    WHERE u.id = ?
");
$stmt->execute([$userId]);
$user = $stmt->fetch();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Profile - Student Portal</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="../assets/css/style.css?v=<?php echo time(); ?>">
</head>
<body>
    <?php include 'includes/sidebar.php'; ?>
    <div class="main-content">
        <?php include 'includes/topbar.php'; ?>
        <div class="container-fluid">
            <h2 class="mb-4"><i class="fas fa-user text-primary"></i> My Profile</h2>

            <div class="row g-4">
                <div class="col-md-4">
                    <div class="card border-0 shadow-sm text-center">
                        <div class="card-body">
                            <div class="avatar-xl bg-primary bg-opacity-10 rounded-circle d-inline-flex align-items-center justify-content-center mb-3">
                                <i class="fas fa-user-graduate fa-3x text-primary"></i>
                            </div>
                            <h5 class="fw-bold mb-1"><?php echo htmlspecialchars($user['name']); ?></h5>
                            <p class="text-muted mb-1 small"><?php echo htmlspecialchars($user['roll_number']); ?></p>
                            <p class="text-muted small mb-2"><?php echo htmlspecialchars($user['department']); ?></p>
                            <span class="badge bg-primary bg-opacity-10 text-primary border border-primary">Student</span>
                        </div>
                    </div>
                </div>

                <div class="col-md-8">
                    <div class="card border-0 shadow-sm">
                        <div class="card-header bg-white border-0 pt-4 pb-3">
                            <h5 class="mb-0 fw-bold"><i class="fas fa-id-card text-primary me-2"></i>Personal Information</h5>
                        </div>
                        <div class="card-body">
                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <strong class="text-muted small d-block mb-1">Email</strong>
                                    <span><?php echo htmlspecialchars($user['email']); ?></span>
                                </div>
                                <div class="col-md-6">
                                    <strong class="text-muted small d-block mb-1">Phone</strong>
                                    <span><?php echo htmlspecialchars($user['phone'] ?? 'Not provided'); ?></span>
                                </div>
                            </div>
                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <strong class="text-muted small d-block mb-1">Roll Number</strong>
                                    <span><?php echo htmlspecialchars($user['roll_number']); ?></span>
                                </div>
                                <div class="col-md-6">
                                    <strong class="text-muted small d-block mb-1">Department</strong>
                                    <span><?php echo htmlspecialchars($user['department']); ?></span>
                                </div>
                            </div>
                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <strong class="text-muted small d-block mb-1">Year</strong>
                                    <span><?php echo htmlspecialchars($user['year']); ?></span>
                                </div>
                                <div class="col-md-6">
                                    <strong class="text-muted small d-block mb-1">Semester</strong>
                                    <span><?php echo htmlspecialchars($user['semester']); ?></span>
                                </div>
                            </div>

                        </div>
                    </div>

                    <div class="card border-0 shadow-sm mt-4">
                        <div class="card-header bg-white border-0 pt-4 pb-3">
                            <h5 class="mb-0 fw-bold"><i class="fas fa-bolt text-success me-2"></i>Quick Actions</h5>
                        </div>
                        <div class="card-body">
                            <div class="d-grid gap-2">
                                <a href="edit-profile.php" class="btn btn-outline-primary text-start">
                                    <i class="fas fa-edit me-2"></i>Edit Profile
                                </a>
                                <a href="settings.php" class="btn btn-outline-info text-start">
                                    <i class="fas fa-cog me-2"></i>Settings
                                </a>
                                <a href="documents.php" class="btn btn-outline-success text-start">
                                    <i class="fas fa-folder me-2"></i>Internship Documents
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="../assets/js/main.js"></script>
</body>
</html>
