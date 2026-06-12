<?php
require_once 'includes/init.php';

// Get statistics
$stmt = $conn->prepare("SELECT COUNT(*) as count FROM projects WHERE faculty_id = ?");
$stmt->execute([$facultyId]);
$assignedProjects = $stmt->fetch()['count'];

$stmt = $conn->prepare("
    SELECT COUNT(*) as count FROM progress_submissions ps
    JOIN projects p ON ps.project_id = p.id
    WHERE p.faculty_id = ? AND ps.status = 'pending'
");
$stmt->execute([$facultyId]);
$pendingReviews = $stmt->fetch()['count'];

$stmt = $conn->prepare("
    SELECT COUNT(*) as count FROM evaluations WHERE faculty_id = ?
");
$stmt->execute([$facultyId]);
$totalEvaluations = $stmt->fetch()['count'];

$stmt = $conn->prepare("
    SELECT COUNT(*) as count FROM reviews WHERE faculty_id = ? AND status = 'scheduled'
");
$stmt->execute([$facultyId]);
$upcomingReviews = $stmt->fetch()['count'];

// Get assigned students/projects
$stmt = $conn->prepare("
    SELECT p.*, s.roll_number, u.name as student_name, u.email as student_email
    FROM projects p
    JOIN students s ON p.student_id = s.id
    JOIN users u ON s.user_id = u.id
    WHERE p.faculty_id = ?
    ORDER BY p.created_at DESC
    LIMIT 10
");
$stmt->execute([$facultyId]);
$assignedStudents = $stmt->fetchAll();

// Get pending submissions
$stmt = $conn->prepare("
    SELECT ps.*, p.title as project_title, s.roll_number, u.name as student_name
    FROM progress_submissions ps
    JOIN projects p ON ps.project_id = p.id
    JOIN students s ON p.student_id = s.id
    JOIN users u ON s.user_id = u.id
    WHERE p.faculty_id = ? AND ps.status = 'pending'
    ORDER BY ps.submitted_at DESC
    LIMIT 5
");
$stmt->execute([$facultyId]);
$pendingSubmissions = $stmt->fetchAll();

$pageTitle = 'Faculty Dashboard';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Faculty Dashboard - Internship Portal</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="../assets/css/style.css?v=<?php echo time(); ?>">
</head>
<body>
    <?php include 'includes/sidebar.php'; ?>

    <!-- Main Content -->
    <div class="main-content">
        <?php include 'includes/topbar.php'; ?>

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
                                    <p class="text-muted mb-1 small">Assigned Projects</p>
                                    <h3 class="mb-0 fw-bold"><?php echo $assignedProjects; ?></h3>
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
                                    <p class="text-muted mb-1 small">Pending Reviews</p>
                                    <h3 class="mb-0 fw-bold"><?php echo $pendingReviews; ?></h3>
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
                                        <i class="fas fa-star fa-2x text-success"></i>
                                    </div>
                                </div>
                                <div class="flex-grow-1 ms-3">
                                    <p class="text-muted mb-1 small">Evaluations Given</p>
                                    <h3 class="mb-0 fw-bold"><?php echo $totalEvaluations; ?></h3>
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
                                        <i class="fas fa-calendar-check fa-2x text-info"></i>
                                    </div>
                                </div>
                                <div class="flex-grow-1 ms-3">
                                    <p class="text-muted mb-1 small">Upcoming Reviews</p>
                                    <h3 class="mb-0 fw-bold"><?php echo $upcomingReviews; ?></h3>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Content -->
            <div class="row g-4">
                <!-- Main Content Area -->
                <div class="col-lg-8">
                    <!-- Students & Projects -->
                    <div class="card border-0 shadow-sm mb-4">
                        <div class="card-header bg-white border-0 pt-4 pb-3">
                            <div class="d-flex justify-content-between align-items-center">
                                <h5 class="mb-0 fw-bold">
                                    <i class="fas fa-users text-primary me-2"></i>My Students & Projects
                                </h5>
                                <a href="my-students.php" class="btn btn-sm btn-outline-primary">
                                    <i class="fas fa-arrow-right me-1"></i>View All
                                </a>
                            </div>
                        </div>
                        <div class="card-body p-0">
                            <?php if (!empty($assignedStudents)): ?>
                            <div class="table-responsive">
                                <table class="table table-hover mb-0">
                                    <thead class="table-light">
                                        <tr>
                                            <th class="border-0">Student</th>
                                            <th class="border-0">Project Title</th>
                                            <th class="border-0">Status</th>
                                            <th class="border-0 text-end">Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($assignedStudents as $project): ?>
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
                                                <td class="align-middle">
                                                    <span class="text-dark"><?php echo htmlspecialchars($project['title']); ?></span>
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
                                    <i class="fas fa-users fa-2x text-muted"></i>
                                </div>
                                <h6 class="text-muted">No students assigned yet</h6>
                                <p class="text-muted small mb-0">Students will appear here once projects are assigned</p>
                            </div>
                            <?php endif; ?>
                        </div>
                    </div>

                    <!-- Pending Submissions -->
                    <div class="card border-0 shadow-sm">
                        <div class="card-header bg-white border-0 pt-4 pb-3">
                            <div class="d-flex justify-content-between align-items-center">
                                <h5 class="mb-0 fw-bold">
                                    <i class="fas fa-file-alt text-warning me-2"></i>Pending Submissions
                                </h5>
                                <a href="submissions.php" class="btn btn-sm btn-outline-warning">
                                    <i class="fas fa-arrow-right me-1"></i>View All
                                </a>
                            </div>
                        </div>
                        <div class="card-body p-0">
                            <?php if (!empty($pendingSubmissions)): ?>
                            <div class="table-responsive">
                                <table class="table table-hover mb-0">
                                    <thead class="table-light">
                                        <tr>
                                            <th class="border-0">Student</th>
                                            <th class="border-0">Project</th>
                                            <th class="border-0">Week</th>
                                            <th class="border-0">Submitted</th>
                                            <th class="border-0 text-end">Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($pendingSubmissions as $submission): ?>
                                            <tr>
                                                <td>
                                                    <div class="d-flex align-items-center">
                                                        <div class="avatar-sm bg-warning bg-opacity-10 rounded-circle d-flex align-items-center justify-content-center me-2">
                                                            <i class="fas fa-user text-warning"></i>
                                                        </div>
                                                        <div>
                                                            <div class="fw-semibold"><?php echo htmlspecialchars($submission['student_name']); ?></div>
                                                            <small class="text-muted"><?php echo htmlspecialchars($submission['roll_number']); ?></small>
                                                        </div>
                                                    </div>
                                                </td>
                                                <td class="align-middle">
                                                    <span class="text-dark"><?php echo htmlspecialchars($submission['project_title']); ?></span>
                                                </td>
                                                <td class="align-middle">
                                                    <span class="badge bg-info bg-opacity-10 text-info border border-info">
                                                        Week <?php echo $submission['week_number']; ?>
                                                    </span>
                                                </td>
                                                <td class="align-middle">
                                                    <small class="text-muted"><?php echo getTimeAgo($submission['submitted_at']); ?></small>
                                                </td>
                                                <td class="align-middle text-end">
                                                    <a href="submissions.php" class="btn btn-sm btn-success">
                                                        <i class="fas fa-check me-1"></i>Review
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
                                    <i class="fas fa-file-alt fa-2x text-muted"></i>
                                </div>
                                <h6 class="text-muted">No pending submissions</h6>
                                <p class="text-muted small mb-0">All submissions have been reviewed</p>
                            </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>

                <!-- Sidebar -->
                <div class="col-lg-4">
                    <!-- Quick Actions -->
                    <div class="card border-0 shadow-sm mb-4">
                        <div class="card-header bg-white border-0 pt-4 pb-3">
                            <h5 class="mb-0 fw-bold">
                                <i class="fas fa-bolt text-success me-2"></i>Quick Actions
                            </h5>
                        </div>
                        <div class="card-body">
                            <div class="d-grid gap-2">
                                <a href="submissions.php" class="btn btn-outline-warning text-start">
                                    <i class="fas fa-file-alt me-2"></i>Review Submissions
                                    <?php if ($pendingReviews > 0): ?>
                                        <span class="badge bg-warning float-end"><?php echo $pendingReviews; ?></span>
                                    <?php endif; ?>
                                </a>
                                <a href="evaluations.php?action=add" class="btn btn-outline-success text-start">
                                    <i class="fas fa-star me-2"></i>Add Evaluation
                                </a>
                                <a href="reviews.php?action=schedule" class="btn btn-outline-info text-start">
                                    <i class="fas fa-calendar-plus me-2"></i>Schedule Review
                                    <?php if ($upcomingReviews > 0): ?>
                                        <span class="badge bg-info float-end"><?php echo $upcomingReviews; ?></span>
                                    <?php endif; ?>
                                </a>
                                <a href="my-students.php" class="btn btn-outline-primary text-start">
                                    <i class="fas fa-users me-2"></i>View All Students
                                </a>
                                <a href="reports.php" class="btn btn-outline-secondary text-start">
                                    <i class="fas fa-chart-bar me-2"></i>Generate Reports
                                </a>
                            </div>
                        </div>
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
