<?php
session_start();
require_once '../config/config.php';

// Check if user is logged in and is a student
requireRole(['student']);

$conn = getDBConnection();

// Get student stats
$studentId = $_SESSION['student_id'];

// Get active projects count
$stmt = $conn->prepare("SELECT COUNT(*) as count FROM projects WHERE student_id = ? AND status IN ('approved', 'in_progress')");
$stmt->execute([$studentId]);
$activeProjects = $stmt->fetch()['count'];

// Get pending submissions count
$stmt = $conn->prepare("
    SELECT COUNT(*) as count FROM progress_submissions ps
    JOIN projects p ON ps.project_id = p.id
    WHERE p.student_id = ? AND ps.status = 'pending'
");
$stmt->execute([$studentId]);
$pendingSubmissions = $stmt->fetch()['count'];

// Get applied internships count
$stmt = $conn->prepare("SELECT COUNT(*) as count FROM internship_applications WHERE student_id = ?");
$stmt->execute([$studentId]);
$appliedInternships = $stmt->fetch()['count'];

// Get recent notifications
$stmt = $conn->prepare("
    SELECT * FROM notifications 
    WHERE user_id = ? 
    ORDER BY created_at DESC 
    LIMIT 5
");
$stmt->execute([$_SESSION['user_id']]);
$notifications = $stmt->fetchAll();

// Get recent projects
$stmt = $conn->prepare("
    SELECT p.*, f.name as faculty_name 
    FROM projects p
    LEFT JOIN faculty fac ON p.faculty_id = fac.id
    LEFT JOIN users f ON fac.user_id = f.id
    WHERE p.student_id = ?
    ORDER BY p.created_at DESC
    LIMIT 5
");
$stmt->execute([$studentId]);
$recentProjects = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Dashboard - Internship Portal</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="../assets/css/style.css?v=<?php echo time(); ?>">
</head>
<body>
    <!-- Sidebar -->
    <div class="sidebar">
        <div class="sidebar-brand">
            <i class="fas fa-graduation-cap"></i> Student Portal
        </div>
        <ul class="nav flex-column">
            <li class="nav-item">
                <a class="nav-link active" href="dashboard.php">
                    <i class="fas fa-home"></i> Dashboard
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="internships.php">
                    <i class="fas fa-briefcase"></i> Browse Internships
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="my-applications.php">
                    <i class="fas fa-file-alt"></i> My Applications
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="projects.php">
                    <i class="fas fa-project-diagram"></i> My Projects
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="submit-proposal.php">
                    <i class="fas fa-plus-circle"></i> Submit Proposal
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="progress-reports.php">
                    <i class="fas fa-chart-line"></i> Project Reports
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="evaluations.php">
                    <i class="fas fa-star"></i> Evaluations
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="documents.php">
                    <i class="fas fa-folder"></i> Internship Documents
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="profile.php">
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
            <div class="d-flex align-items-center">
                <button class="btn btn-outline-secondary d-md-none" id="sidebarToggle">
                    <i class="fas fa-bars"></i>
                </button>
                <h4 class="mb-0 ms-3"><span class="text-muted fw-normal">Welcome,</span> <span class="fw-bold text-primary"><?php echo htmlspecialchars($_SESSION['name']); ?>!</span></h4>
            </div>
            <div class="d-flex align-items-center">
                <div class="dropdown me-3">
                    <button class="btn btn-light position-relative" type="button" data-bs-toggle="dropdown">
                        <i class="fas fa-bell"></i>
                        <?php 
                        $unread_notifications = count(array_filter($notifications, fn($n) => !$n['is_read']));
                        if ($unread_notifications > 0): 
                        ?>
                            <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                                <?php echo $unread_notifications; ?>
                            </span>
                        <?php endif; ?>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end notification-dropdown">
                        <li>
                            <h6 class="dropdown-header d-flex justify-content-between align-items-center">
                                <span>Notifications</span>
                                <?php if ($unread_notifications > 0): ?>
                                <span class="badge bg-danger"><?php echo $unread_notifications; ?> new</span>
                                <?php endif; ?>
                            </h6>
                        </li>
                        <li><hr class="dropdown-divider"></li>
                        <?php if (count($notifications) > 0): ?>
                            <?php foreach ($notifications as $notification): ?>
                            <li>
                                <a class="dropdown-item notification-item <?php echo !$notification['is_read'] ? 'unread' : ''; ?>" 
                                   href="#" 
                                   data-notification-id="<?php echo $notification['id']; ?>"
                                   data-is-read="<?php echo $notification['is_read']; ?>">
                                    <div class="d-flex">
                                        <div class="flex-shrink-0">
                                            <i class="fas fa-<?php 
                                                echo strpos(strtolower($notification['message']), 'project') !== false ? 'project-diagram' : 
                                                    (strpos(strtolower($notification['message']), 'evaluation') !== false ? 'star' : 
                                                    (strpos(strtolower($notification['message']), 'internship') !== false ? 'briefcase' : 'bell')); 
                                            ?> text-primary me-2"></i>
                                        </div>
                                        <div class="flex-grow-1">
                                            <p class="mb-1 small"><?php echo htmlspecialchars($notification['message']); ?></p>
                                            <small class="text-muted">
                                                <i class="fas fa-clock"></i> <?php echo getTimeAgo($notification['created_at']); ?>
                                            </small>
                                        </div>
                                    </div>
                                </a>
                            </li>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <li>
                                <a class="dropdown-item text-center text-muted py-3" href="#">
                                    <i class="fas fa-bell-slash fa-2x mb-2 d-block"></i>
                                    No notifications yet
                                </a>
                            </li>
                        <?php endif; ?>
                    </ul>
                </div>
                <div class="dropdown">
                    <button class="btn btn-light dropdown-toggle" type="button" data-bs-toggle="dropdown">
                        <i class="fas fa-user-circle"></i> <?php echo htmlspecialchars($_SESSION['name']); ?>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li><a class="dropdown-item" href="profile.php"><i class="fas fa-user"></i> Profile</a></li>
                        <li><a class="dropdown-item" href="edit-profile.php"><i class="fas fa-user-edit"></i> Edit Profile</a></li>
                        <li><a class="dropdown-item" href="settings.php"><i class="fas fa-cog"></i> Settings</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li><a class="dropdown-item" href="../auth/logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
                    </ul>
                </div>
            </div>
        </div>

        <!-- Stats Cards -->
        <div class="container-fluid">
            <div class="row g-4 mb-4">
                <div class="col-xl-3 col-md-6">
                    <div class="card border-0 shadow-sm h-100">
                        <div class="card-body">
                            <div class="d-flex align-items-center">
                                <div class="flex-shrink-0">
                                    <div class="avatar-icon rounded-circle bg-primary bg-opacity-10 p-3">
                                        <i class="fas fa-project-diagram fa-2x text-primary"></i>
                                    </div>
                                </div>
                                <div class="flex-grow-1 ms-3">
                                    <p class="text-muted mb-1 small">Active Projects</p>
                                    <h3 class="mb-0 fw-bold"><?php echo $activeProjects; ?></h3>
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
                                        <i class="fas fa-briefcase fa-2x text-success"></i>
                                    </div>
                                </div>
                                <div class="flex-grow-1 ms-3">
                                    <p class="text-muted mb-1 small">Applied Internships</p>
                                    <h3 class="mb-0 fw-bold"><?php echo $appliedInternships; ?></h3>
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
                                        <i class="fas fa-clock fa-2x text-warning"></i>
                                    </div>
                                </div>
                                <div class="flex-grow-1 ms-3">
                                    <p class="text-muted mb-1 small">Pending Submissions</p>
                                    <h3 class="mb-0 fw-bold"><?php echo $pendingSubmissions; ?></h3>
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
                                        <i class="fas fa-bell fa-2x text-info"></i>
                                    </div>
                                </div>
                                <div class="flex-grow-1 ms-3">
                                    <p class="text-muted mb-1 small">New Notifications</p>
                                    <h3 class="mb-0 fw-bold"><?php echo count(array_filter($notifications, fn($n) => !$n['is_read'])); ?></h3>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Recent Projects -->
            <div class="row g-4">
                <div class="col-lg-8">
                    <div class="card border-0 shadow-sm">
                        <div class="card-header bg-white border-0 pt-4 pb-3">
                            <div class="d-flex justify-content-between align-items-center">
                                <h5 class="mb-0 fw-bold">
                                    <i class="fas fa-project-diagram text-primary me-2"></i>Recent Projects
                                </h5>
                                <a href="projects.php" class="btn btn-sm btn-outline-primary">
                                    <i class="fas fa-arrow-right me-1"></i>View All
                                </a>
                            </div>
                        </div>
                        <div class="card-body p-0">
                            <?php if (!empty($recentProjects)): ?>
                            <div class="table-responsive">
                                <table class="table table-hover mb-0">
                                    <thead class="table-light">
                                        <tr>
                                            <th class="border-0">Project Title</th>
                                            <th class="border-0">Guide</th>
                                            <th class="border-0">Status</th>
                                            <th class="border-0 text-end">Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($recentProjects as $project): ?>
                                            <tr>
                                                <td class="align-middle">
                                                    <span class="text-dark fw-semibold"><?php echo htmlspecialchars($project['title']); ?></span>
                                                </td>
                                                <td class="align-middle">
                                                    <div class="d-flex align-items-center">
                                                        <div class="avatar-sm bg-primary bg-opacity-10 rounded-circle d-flex align-items-center justify-content-center me-2">
                                                            <i class="fas fa-chalkboard-teacher text-primary"></i>
                                                        </div>
                                                        <span><?php echo htmlspecialchars($project['faculty_name'] ?? 'Not Assigned'); ?></span>
                                                    </div>
                                                </td>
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
                                <h6 class="text-muted">No projects found</h6>
                                <p class="text-muted small mb-3">Get started by submitting your first project proposal</p>
                                <a href="submit-proposal.php" class="btn btn-primary">
                                    <i class="fas fa-plus me-1"></i>Submit Project Proposal
                                </a>
                            </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>

                <!-- Quick Actions -->
                <div class="col-lg-4">
                    <div class="card border-0 shadow-sm">
                        <div class="card-header bg-white border-0 pt-4 pb-3">
                            <h5 class="mb-0 fw-bold">
                                <i class="fas fa-bolt text-success me-2"></i>Quick Actions
                            </h5>
                        </div>
                        <div class="card-body">
                            <div class="d-grid gap-2">
                                <a href="submit-proposal.php" class="btn btn-outline-primary text-start">
                                    <i class="fas fa-plus-circle me-2"></i>Submit New Proposal
                                </a>
                                <a href="internships.php" class="btn btn-outline-success text-start">
                                    <i class="fas fa-briefcase me-2"></i>Browse Internships
                                </a>
                                <a href="progress-reports.php" class="btn btn-outline-warning text-start">
                                    <i class="fas fa-upload me-2"></i>Upload Project Report
                                </a>
                                <a href="evaluations.php" class="btn btn-outline-info text-start">
                                    <i class="fas fa-star me-2"></i>View Evaluations
                                </a>
                                <a href="documents.php" class="btn btn-outline-secondary text-start">
                                    <i class="fas fa-folder me-2"></i>Internship Documents
                                </a>
                            </div>
                        </div>
                    </div>

                    <!-- Profile Summary -->
                    <div class="card border-0 shadow-sm mt-4">
                        <div class="card-body text-center">
                            <div class="avatar-xl bg-primary bg-opacity-10 rounded-circle d-inline-flex align-items-center justify-content-center mb-3">
                                <i class="fas fa-user-graduate fa-3x text-primary"></i>
                            </div>
                            <h5 class="mb-1 fw-bold"><?php echo htmlspecialchars($_SESSION['name']); ?></h5>
                            <p class="text-muted mb-1 small"><?php echo htmlspecialchars($_SESSION['roll_number']); ?></p>
                            <p class="text-muted small mb-3"><?php echo htmlspecialchars($_SESSION['department']); ?></p>
                            <a href="profile.php" class="btn btn-sm btn-outline-primary">
                                <i class="fas fa-user-edit me-1"></i>Edit Profile
                            </a>
                        </div>
                    </div>
                </div>
        </div>
    </div>

    <style>
        .notification-dropdown {
            min-width: 420px;
            max-width: 500px;
            max-height: 80vh;
            overflow-y: auto;
            box-shadow: 0 0.5rem 1.5rem rgba(0, 0, 0, 0.2);
            border: 1px solid #dee2e6;
            border-radius: 0.5rem;
        }
        .notification-item {
            padding: 1rem 1.25rem;
            border-left: 4px solid transparent;
            transition: all 0.3s ease;
            border-bottom: 1px solid #e9ecef;
            cursor: pointer;
        }
        .notification-item:last-child {
            border-bottom: none;
        }
        .notification-item:hover {
            background-color: #f8f9fa;
            border-left-color: #0d6efd;
            transform: translateX(2px);
        }
        .notification-item.unread {
            background-color: #e7f3ff;
            border-left-color: #0d6efd;
            font-weight: 500;
        }
        .notification-item p {
            font-size: 0.875rem;
            line-height: 1.5;
            margin-bottom: 0.25rem;
        }
        .dropdown-header {
            background-color: #f8f9fa;
            border-bottom: 2px solid #dee2e6;
            padding: 0.75rem 1rem;
            font-weight: 600;
        }
        .notification-item .fas {
            font-size: 1.1rem;
            width: 24px;
        }
    </style>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="../assets/js/main.js"></script>
    
    <script>
    $(document).ready(function() {
        // Handle notification click
        $('.notification-item').on('click', function(e) {
            e.preventDefault();
            
            var $item = $(this);
            var notificationId = $item.data('notification-id');
            var isRead = $item.data('is-read');
            
            // Only mark as read if it's currently unread
            if (isRead == 0) {
                $.ajax({
                    url: 'mark-notification-read.php',
                    method: 'POST',
                    data: { notification_id: notificationId },
                    dataType: 'json',
                    success: function(response) {
                        if (response.success) {
                            // Remove unread class
                            $item.removeClass('unread');
                            $item.data('is-read', 1);
                            
                            // Update badge count
                            var $badge = $('.notification-dropdown').prev('button').find('.badge');
                            var $headerBadge = $('.dropdown-header .badge');
                            
                            if (response.unread_count > 0) {
                                $badge.text(response.unread_count).show();
                                $headerBadge.text(response.unread_count + ' new');
                            } else {
                                $badge.hide();
                                $headerBadge.remove();
                            }
                            
                            // Visual feedback
                            $item.css('background-color', '#d4edda').delay(300).queue(function(next) {
                                $(this).css('background-color', '');
                                next();
                            });
                        }
                    },
                    error: function() {
                        console.error('Failed to mark notification as read');
                    }
                });
            }
        });
    });
    </script>
</body>
</html>
