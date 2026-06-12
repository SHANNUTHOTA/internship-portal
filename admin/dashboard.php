<?php
session_start();
require_once '../config/config.php';

// Check if user is logged in and is an admin
requireRole(['admin']);

$conn = getDBConnection();

// Get statistics
$stmt = $conn->query("SELECT COUNT(*) as count FROM users WHERE role = 'student'");
$totalStudents = $stmt->fetch()['count'];

$stmt = $conn->query("SELECT COUNT(*) as count FROM users WHERE role = 'faculty'");
$totalFaculty = $stmt->fetch()['count'];

$stmt = $conn->query("SELECT COUNT(*) as count FROM projects");
$totalProjects = $stmt->fetch()['count'];

$stmt = $conn->query("SELECT COUNT(*) as count FROM internships WHERE status = 'active'");
$activeInternships = $stmt->fetch()['count'];

// Get recent activities
$stmt = $conn->query("
    SELECT al.*, u.name, u.role 
    FROM activity_logs al
    JOIN users u ON al.user_id = u.id
    ORDER BY al.created_at DESC
    LIMIT 10
");
$recentActivities = $stmt->fetchAll();

// Get recent projects
$stmt = $conn->query("
    SELECT p.*, s.roll_number, u.name as student_name 
    FROM projects p
    JOIN students s ON p.student_id = s.id
    JOIN users u ON s.user_id = u.id
    ORDER BY p.created_at DESC
    LIMIT 5
");
$recentProjects = $stmt->fetchAll();

// Get recent internship applications
$stmt = $conn->query("
    SELECT ia.*, i.title as internship_title, i.company_name, s.roll_number, u.name as student_name
    FROM internship_applications ia
    JOIN internships i ON ia.internship_id = i.id
    JOIN students s ON ia.student_id = s.id
    JOIN users u ON s.user_id = u.id
    ORDER BY ia.applied_at DESC
    LIMIT 5
");
$recentApplications = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Internship Portal</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="../assets/css/style.css?v=<?php echo time(); ?>">
</head>
<body>
    <?php 
    $pageTitle = 'Dashboard';
    include 'includes/sidebar.php'; 
    ?>

    <!-- Main Content -->
    <div class="main-content">
        <?php include 'includes/topbar.php'; ?>

        <?php if (isset($_SESSION['success'])): ?>
            <div class="alert alert-success alert-dismissible fade show">
                <?php echo $_SESSION['success']; unset($_SESSION['success']); ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <!-- Stats Cards -->
        <div class="row g-4 mb-4">
            <div class="col-xl-3 col-md-6">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <div class="d-flex align-items-center">
                            <div class="flex-shrink-0">
                                <div class="avatar-icon rounded-circle bg-primary bg-opacity-10 p-3">
                                    <i class="fas fa-user-graduate fa-2x text-primary"></i>
                                </div>
                            </div>
                            <div class="flex-grow-1 ms-3">
                                <p class="text-muted mb-1 small">Total Students</p>
                                <h3 class="mb-0 fw-bold"><?php echo $totalStudents; ?></h3>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-xl-3 col-md-6">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <div class="d-flex align-items-center">
                            <div class="flex-shrink-0">
                                <div class="avatar-icon rounded-circle bg-success bg-opacity-10 p-3">
                                    <i class="fas fa-chalkboard-teacher fa-2x text-success"></i>
                                </div>
                            </div>
                            <div class="flex-grow-1 ms-3">
                                <p class="text-muted mb-1 small">Faculty Members</p>
                                <h3 class="mb-0 fw-bold"><?php echo $totalFaculty; ?></h3>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-xl-3 col-md-6">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <div class="d-flex align-items-center">
                            <div class="flex-shrink-0">
                                <div class="avatar-icon rounded-circle bg-warning bg-opacity-10 p-3">
                                    <i class="fas fa-project-diagram fa-2x text-warning"></i>
                                </div>
                            </div>
                            <div class="flex-grow-1 ms-3">
                                <p class="text-muted mb-1 small">Total Projects</p>
                                <h3 class="mb-0 fw-bold"><?php echo $totalProjects; ?></h3>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-xl-3 col-md-6">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <div class="d-flex align-items-center">
                            <div class="flex-shrink-0">
                                <div class="avatar-icon rounded-circle bg-info bg-opacity-10 p-3">
                                    <i class="fas fa-briefcase fa-2x text-info"></i>
                                </div>
                            </div>
                            <div class="flex-grow-1 ms-3">
                                <p class="text-muted mb-1 small">Active Internships</p>
                                <h3 class="mb-0 fw-bold"><?php echo $activeInternships; ?></h3>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Content Sections -->
        <div class="row g-4">
            <!-- Recent Projects -->
            <div class="col-lg-8">
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-white border-0 pt-4 pb-3">
                        <div class="d-flex justify-content-between align-items-center">
                            <h5 class="mb-0 fw-bold"><i class="fas fa-project-diagram text-primary me-2"></i>Recent Projects</h5>
                            <a href="projects.php" class="btn btn-sm btn-outline-primary">View All</a>
                        </div>
                    </div>
                    <div class="card-body p-0">
                        <?php if (!empty($recentProjects)): ?>
                        <div class="table-responsive">
                            <table class="table table-hover mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th class="border-0">Student</th>
                                        <th class="border-0">Project Title</th>
                                        <th class="border-0">Status</th>
                                        <th class="border-0">Date</th>
                                        <th class="border-0 text-end">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($recentProjects as $project): ?>
                                        <tr>
                                            <td>
                                                <div class="d-flex align-items-center">
                                                    <div class="avatar-sm bg-primary bg-opacity-10 rounded-circle d-flex align-items-center justify-content-center me-2">
                                                        <i class="fas fa-user text-primary"></i>
                                                    </div>
                                                    <div>
                                                        <div class="fw-semibold"><?php echo htmlspecialchars($project['student_name']); ?></div>
                                                        <small class="text-muted"><?php echo htmlspecialchars($project['roll_number']); ?></small>
                                                    </div>
                                                </div>
                                            </td>
                                            <td class="align-middle"><?php echo htmlspecialchars($project['title']); ?></td>
                                            <td class="align-middle">
                                                <?php
                                                $statusColors = [
                                                    'proposed' => 'warning',
                                                    'approved' => 'success',
                                                    'in_progress' => 'info',
                                                    'completed' => 'primary',
                                                    'rejected' => 'danger'
                                                ];
                                                $color = $statusColors[$project['status']] ?? 'secondary';
                                                ?>
                                                <span class="badge bg-<?php echo $color; ?> bg-opacity-10 text-<?php echo $color; ?> border border-<?php echo $color; ?>">
                                                    <?php echo ucfirst(str_replace('_', ' ', $project['status'])); ?>
                                                </span>
                                            </td>
                                            <td class="align-middle"><small class="text-muted"><?php echo formatDate($project['created_at']); ?></small></td>
                                            <td class="align-middle text-end">
                                                <a href="project-details.php?id=<?php echo $project['id']; ?>" class="btn btn-sm btn-light">
                                                    <i class="fas fa-eye"></i>
                                                </a>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                        <?php else: ?>
                        <div class="text-center py-5">
                            <div class="avatar-xl bg-light rounded-circle d-inline-flex align-items-center justify-content-center mb-3">
                                <i class="fas fa-project-diagram fa-2x text-muted"></i>
                            </div>
                            <h6 class="text-muted">No projects yet</h6>
                            <p class="text-muted small mb-0">Projects will appear here once students submit them</p>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Recent Applications -->
                <div class="card border-0 shadow-sm mt-4">
                    <div class="card-header bg-white border-0 pt-4 pb-3">
                        <h5 class="mb-0 fw-bold"><i class="fas fa-file-alt text-success me-2"></i>Recent Internship Applications</h5>
                    </div>
                    <div class="card-body p-0">
                        <?php if (!empty($recentApplications)): ?>
                        <div class="table-responsive">
                            <table class="table table-hover mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th class="border-0">Student</th>
                                        <th class="border-0">Internship</th>
                                        <th class="border-0">Company</th>
                                        <th class="border-0">Status</th>
                                        <th class="border-0">Date</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($recentApplications as $app): ?>
                                        <tr>
                                            <td>
                                                <div class="d-flex align-items-center">
                                                    <div class="avatar-sm bg-success bg-opacity-10 rounded-circle d-flex align-items-center justify-content-center me-2">
                                                        <i class="fas fa-user text-success"></i>
                                                    </div>
                                                    <div>
                                                        <div class="fw-semibold"><?php echo htmlspecialchars($app['student_name']); ?></div>
                                                        <small class="text-muted"><?php echo htmlspecialchars($app['roll_number']); ?></small>
                                                    </div>
                                                </div>
                                            </td>
                                            <td class="align-middle"><?php echo htmlspecialchars($app['internship_title']); ?></td>
                                            <td class="align-middle"><?php echo htmlspecialchars($app['company_name']); ?></td>
                                            <td class="align-middle">
                                                <?php
                                                $statusColors = [
                                                    'pending' => 'warning',
                                                    'approved' => 'success',
                                                    'rejected' => 'danger',
                                                    'withdrawn' => 'secondary'
                                                ];
                                                $color = $statusColors[$app['status']] ?? 'secondary';
                                                ?>
                                                <span class="badge bg-<?php echo $color; ?> bg-opacity-10 text-<?php echo $color; ?> border border-<?php echo $color; ?>">
                                                    <?php echo ucfirst($app['status']); ?>
                                                </span>
                                            </td>
                                            <td class="align-middle"><small class="text-muted"><?php echo formatDate($app['applied_at']); ?></small></td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                        <?php else: ?>
                        <div class="text-center py-5">
                            <div class="avatar-xl bg-light rounded-circle d-inline-flex align-items-center justify-content-center mb-3">
                                <i class="fas fa-file-alt fa-2x text-muted"></i>
                            </div>
                            <h6 class="text-muted">No applications yet</h6>
                            <p class="text-muted small mb-0">Internship applications will appear here</p>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <!-- Quick Actions & Activity -->
            <div class="col-lg-4">
                <!-- Quick Actions -->
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-white border-0 pt-4 pb-3">
                        <h5 class="mb-0 fw-bold">
                            <i class="fas fa-bolt text-primary me-2"></i>Quick Actions
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="d-grid gap-2">
                            <a href="users.php?action=add" class="btn btn-outline-primary text-start">
                                <i class="fas fa-user-plus me-2"></i>Add New User
                            </a>
                            <a href="internships.php?action=add" class="btn btn-outline-success text-start">
                                <i class="fas fa-briefcase me-2"></i>Post Internship
                            </a>
                            <a href="announcements.php?action=add" class="btn btn-outline-info text-start">
                                <i class="fas fa-bullhorn me-2"></i>Create Announcement
                            </a>
                            <a href="analytics.php" class="btn btn-outline-warning text-start">
                                <i class="fas fa-chart-bar me-2"></i>View Analytics
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Recent Activity -->
                <div class="card border-0 shadow-sm mt-4">
                    <div class="card-header bg-white border-0 pt-4 pb-3">
                        <h5 class="mb-0 fw-bold">
                            <i class="fas fa-history text-secondary me-2"></i>Recent Activity
                        </h5>
                    </div>
                    <div class="card-body" style="max-height: 400px; overflow-y: auto;">
                        <?php foreach ($recentActivities as $activity): ?>
                            <div class="notification-item">
                                <div class="d-flex justify-content-between">
                                    <strong><?php echo htmlspecialchars($activity['name']); ?></strong>
                                    <small class="text-muted"><?php echo getTimeAgo($activity['created_at']); ?></small>
                                </div>
                                <p class="mb-0 small">
                                    <span class="badge bg-<?php echo $activity['role'] === 'admin' ? 'danger' : ($activity['role'] === 'faculty' ? 'success' : 'info'); ?> bg-opacity-10 text-<?php echo $activity['role'] === 'admin' ? 'danger' : ($activity['role'] === 'faculty' ? 'success' : 'info'); ?> border border-<?php echo $activity['role'] === 'admin' ? 'danger' : ($activity['role'] === 'faculty' ? 'success' : 'info'); ?>">
                                        <?php echo ucfirst($activity['role']); ?>
                                    </span>
                                    <?php echo htmlspecialchars($activity['description']); ?>
                                </p>
                            </div>
                        <?php endforeach; ?>
                        <?php if (empty($recentActivities)): ?>
                            <p class="text-center text-muted">No recent activity</p>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="../assets/js/main.js"></script>
</body>
</html>
