<?php
session_start();
require_once '../config/config.php';

// Check if user is logged in and is a faculty
requireRole(['faculty']);

$conn = getDBConnection();
$facultyId = $_SESSION['faculty_id'];

// Get student ID from URL
if (!isset($_GET['id'])) {
    header('Location: my-students.php');
    exit;
}

$studentId = $_GET['id'];

// Get student details
$stmt = $conn->prepare("
    SELECT 
        s.*,
        u.name,
        u.email,
        u.phone,
        u.created_at as joined_at
    FROM students s
    JOIN users u ON s.user_id = u.id
    WHERE s.id = ?
");
$stmt->execute([$studentId]);
$student = $stmt->fetch();

if (!$student) {
    header('Location: my-students.php?error=not_found');
    exit;
}

// Verify this student is assigned to current faculty
$stmt = $conn->prepare("
    SELECT COUNT(*) as count 
    FROM projects 
    WHERE student_id = ? AND faculty_id = ?
");
$stmt->execute([$studentId, $facultyId]);
$access = $stmt->fetch();

if ($access['count'] == 0) {
    header('Location: my-students.php?error=unauthorized');
    exit;
}

// Get student's projects with this faculty
$stmt = $conn->prepare("
    SELECT 
        p.*,
        COUNT(DISTINCT ps.id) as total_submissions,
        COUNT(DISTINCT CASE WHEN ps.status = 'reviewed' THEN ps.id END) as approved_submissions,
        COUNT(DISTINCT e.id) as total_evaluations,
        AVG(e.marks) as avg_marks
    FROM projects p
    LEFT JOIN progress_submissions ps ON p.id = ps.project_id
    LEFT JOIN evaluations e ON p.id = e.project_id
    WHERE p.student_id = ? AND p.faculty_id = ?
    GROUP BY p.id
    ORDER BY p.created_at DESC
");
$stmt->execute([$studentId, $facultyId]);
$projects = $stmt->fetchAll();

// Get recent submissions
$stmt = $conn->prepare("
    SELECT 
        ps.*,
        p.title as project_title
    FROM progress_submissions ps
    JOIN projects p ON ps.project_id = p.id
    WHERE p.student_id = ? AND p.faculty_id = ?
    ORDER BY ps.submitted_at DESC
    LIMIT 10
");
$stmt->execute([$studentId, $facultyId]);
$recentSubmissions = $stmt->fetchAll();

// Get recent evaluations
$stmt = $conn->prepare("
    SELECT 
        e.*,
        p.title as project_title
    FROM evaluations e
    JOIN projects p ON e.project_id = p.id
    WHERE p.student_id = ? AND p.faculty_id = ?
    ORDER BY e.evaluated_at DESC
    LIMIT 10
");
$stmt->execute([$studentId, $facultyId]);
$recentEvaluations = $stmt->fetchAll();

// Get scheduled reviews
$stmt = $conn->prepare("
    SELECT 
        r.*,
        p.title as project_title
    FROM reviews r
    JOIN projects p ON r.project_id = p.id
    WHERE p.student_id = ? AND p.faculty_id = ?
    ORDER BY r.scheduled_at DESC
    LIMIT 5
");
$stmt->execute([$studentId, $facultyId]);
$reviews = $stmt->fetchAll();

// Calculate statistics
$totalProjects = count($projects);
$activeProjects = count(array_filter($projects, fn($p) => $p['status'] == 'in_progress'));
$completedProjects = count(array_filter($projects, fn($p) => $p['status'] == 'completed'));
$totalSubmissions = array_sum(array_column($projects, 'total_submissions'));
$approvedSubmissions = array_sum(array_column($projects, 'approved_submissions'));
$submissionRate = $totalSubmissions > 0 ? ($approvedSubmissions / $totalSubmissions) * 100 : 0;
$avgMarks = 0;
$evaluationCount = 0;
foreach ($projects as $project) {
    if ($project['avg_marks'] !== null) {
        $avgMarks += $project['avg_marks'];
        $evaluationCount++;
    }
}
$avgMarks = $evaluationCount > 0 ? $avgMarks / $evaluationCount : 0;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($student['name']); ?> - Student Details</title>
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
                <a class="nav-link active" href="my-students.php">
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
                <a class="nav-link" href="profile.php">
                    <i class="fas fa-user"></i> Profile
                </a>
            </li>
        </ul>
        <div class="mt-auto p-3">
            <a href="../logout.php" class="btn btn-outline-light btn-sm w-100">
                <i class="fas fa-sign-out-alt"></i> Logout
            </a>
        </div>
    </div>

    <!-- Main Content -->
    <div class="main-content">
        <!-- Top Navbar -->
        <nav class="top-navbar">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h4 class="mb-0">Student Details</h4>
                    <small class="text-muted">View comprehensive student information</small>
                </div>
                <div class="d-flex align-items-center">
                    <a href="my-students.php" class="btn btn-outline-secondary btn-sm me-2">
                        <i class="fas fa-arrow-left"></i> Back to Students
                    </a>
                    <span class="me-3">
                        <i class="fas fa-user-circle"></i>
                        <?php echo htmlspecialchars($_SESSION['name']); ?>
                    </span>
                </div>
            </div>
        </nav>

        <!-- Main Container -->
        <div class="container-fluid p-4">
            
            <!-- Student Profile Card -->
            <div class="card mb-4">
                <div class="card-body">
                    <div class="row align-items-center">
                        <div class="col-md-2 text-center">
                            <img src="../assets/images/default-avatar.png" 
                                 alt="Student Avatar" 
                                 class="rounded-circle" 
                                 style="width: 120px; height: 120px; border: 4px solid #f0f0f0;">
                        </div>
                        <div class="col-md-6">
                            <h3 class="mb-2"><?php echo htmlspecialchars($student['name']); ?></h3>
                            <p class="text-muted mb-2">
                                <i class="fas fa-id-card"></i> Roll No: <strong><?php echo htmlspecialchars($student['roll_number']); ?></strong>
                            </p>
                            <p class="mb-1">
                                <i class="fas fa-envelope"></i> <?php echo htmlspecialchars($student['email']); ?>
                            </p>
                            <p class="mb-1">
                                <i class="fas fa-phone"></i> <?php echo htmlspecialchars($student['phone'] ?? 'N/A'); ?>
                            </p>
                            <p class="mb-1">
                                <i class="fas fa-building"></i> <?php echo htmlspecialchars($student['department']); ?>
                            </p>
                            <p class="mb-0">
                                <i class="fas fa-graduation-cap"></i> Semester: <?php echo htmlspecialchars($student['semester']); ?>
                            </p>
                        </div>
                        <div class="col-md-4">
                            <div class="row text-center">
                                <div class="col-12 mb-3">
                                    <h4 class="mb-1"><?php echo $totalProjects; ?></h4>
                                    <small class="text-muted">Total Projects</small>
                                </div>
                                <div class="col-6">
                                    <h4 class="mb-1"><?php echo $totalSubmissions; ?></h4>
                                    <small class="text-muted">Submissions</small>
                                </div>
                                <div class="col-6">
                                    <h4 class="mb-1"><?php echo number_format($avgMarks ?? 0, 1); ?>%</h4>
                                    <small class="text-muted">Avg Score</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Statistics Cards -->
            <div class="row mb-4">
                <div class="col-md-3">
                    <div class="card stats-card">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <h6 class="text-muted mb-2">Active Projects</h6>
                                    <h3 class="mb-0"><?php echo $activeProjects; ?></h3>
                                </div>
                                <div class="stats-icon bg-primary">
                                    <i class="fas fa-tasks"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card stats-card">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <h6 class="text-muted mb-2">Completed</h6>
                                    <h3 class="mb-0"><?php echo $completedProjects; ?></h3>
                                </div>
                                <div class="stats-icon bg-success">
                                    <i class="fas fa-check-circle"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card stats-card">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <h6 class="text-muted mb-2">Approval Rate</h6>
                                    <h3 class="mb-0"><?php echo number_format($submissionRate ?? 0, 1); ?>%</h3>
                                </div>
                                <div class="stats-icon bg-info">
                                    <i class="fas fa-percentage"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card stats-card">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <h6 class="text-muted mb-2">Avg Score</h6>
                                    <h3 class="mb-0"><?php echo number_format($avgMarks ?? 0, 1); ?>%</h3>
                                </div>
                                <div class="stats-icon bg-warning">
                                    <i class="fas fa-star"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Projects Section -->
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="mb-0"><i class="fas fa-project-diagram"></i> Projects</h5>
                </div>
                <div class="card-body">
                    <?php if (count($projects) > 0): ?>
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Title</th>
                                    <th>Status</th>
                                    <th>Progress</th>
                                    <th>Submissions</th>
                                    <th>Evaluations</th>
                                    <th>Avg Score</th>
                                    <th>Created</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($projects as $project): ?>
                                <tr>
                                    <td>
                                        <strong><?php echo htmlspecialchars($project['title']); ?></strong>
                                        <br><small class="text-muted"><?php echo htmlspecialchars(substr($project['description'], 0, 60)); ?>...</small>
                                    </td>
                                    <td>
                                        <?php
                                        $statusColors = [
                                            'pending' => 'warning',
                                            'in_progress' => 'primary',
                                            'completed' => 'success',
                                            'cancelled' => 'danger'
                                        ];
                                        $statusColor = $statusColors[$project['status']] ?? 'secondary';
                                        ?>
                                        <span class="badge bg-<?php echo $statusColor; ?>">
                                            <?php echo ucfirst(str_replace('_', ' ', $project['status'])); ?>
                                        </span>
                                    </td>
                                    <td>
                                        <div class="progress" style="height: 20px;">
                                            <div class="progress-bar bg-<?php echo $project['progress'] >= 75 ? 'success' : ($project['progress'] >= 50 ? 'info' : 'warning'); ?>" 
                                                 role="progressbar" 
                                                 style="width: <?php echo $project['progress']; ?>%"
                                                 aria-valuenow="<?php echo $project['progress']; ?>" 
                                                 aria-valuemin="0" 
                                                 aria-valuemax="100">
                                                <?php echo $project['progress']; ?>%
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <span class="badge bg-info"><?php echo $project['total_submissions']; ?></span>
                                        <small class="text-muted">(<?php echo $project['approved_submissions']; ?> approved)</small>
                                    </td>
                                    <td>
                                        <span class="badge bg-secondary"><?php echo $project['total_evaluations']; ?></span>
                                    </td>
                                    <td>
                                        <?php if ($project['avg_marks'] !== null): ?>
                                            <span class="badge bg-<?php echo $project['avg_marks'] >= 75 ? 'success' : ($project['avg_marks'] >= 50 ? 'warning' : 'danger'); ?>">
                                                <?php echo number_format($project['avg_marks'] ?? 0, 1); ?>%
                                            </span>
                                        <?php else: ?>
                                            <span class="text-muted">N/A</span>
                                        <?php endif; ?>
                                    </td>
                                    <td><?php echo date('M d, Y', strtotime($project['created_at'])); ?></td>
                                    <td>
                                        <a href="project-details.php?id=<?php echo $project['id']; ?>" 
                                           class="btn btn-sm btn-outline-primary" 
                                           title="View Details">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                    <?php else: ?>
                    <div class="alert alert-info mb-0">
                        <i class="fas fa-info-circle"></i> No projects found for this student.
                    </div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Recent Activity -->
            <div class="row">
                <!-- Recent Submissions -->
                <div class="col-md-6 mb-4">
                    <div class="card">
                        <div class="card-header">
                            <h5 class="mb-0"><i class="fas fa-file-alt"></i> Recent Submissions</h5>
                        </div>
                        <div class="card-body">
                            <?php if (count($recentSubmissions) > 0): ?>
                            <div class="list-group list-group-flush">
                                <?php foreach ($recentSubmissions as $submission): ?>
                                <div class="list-group-item px-0">
                                    <div class="d-flex justify-content-between align-items-start">
                                        <div class="flex-grow-1">
                                            <h6 class="mb-1"><?php echo htmlspecialchars($submission['project_title']); ?></h6>
                                            <p class="mb-1 text-muted small">Week <?php echo $submission['week_number']; ?></p>
                                            <small class="text-muted">
                                                <i class="fas fa-clock"></i> <?php echo date('M d, Y H:i', strtotime($submission['submitted_at'])); ?>
                                            </small>
                                        </div>
                                        <div>
                                            <?php
                                            $statusBadges = [
                                                'pending' => 'warning',
                                                'reviewed' => 'success',
                                                'needs_revision' => 'danger'
                                            ];
                                            $badgeColor = $statusBadges[$submission['status']] ?? 'secondary';
                                            $statusText = [
                                                'pending' => 'Pending',
                                                'reviewed' => 'Approved',
                                                'needs_revision' => 'Rejected'
                                            ];
                                            ?>
                                            <span class="badge bg-<?php echo $badgeColor; ?>">
                                                <?php echo $statusText[$submission['status']] ?? ucfirst($submission['status']); ?>
                                            </span>
                                        </div>
                                    </div>
                                </div>
                                <?php endforeach; ?>
                            </div>
                            <?php else: ?>
                            <p class="text-muted mb-0">No submissions yet.</p>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>

                <!-- Recent Evaluations -->
                <div class="col-md-6 mb-4">
                    <div class="card">
                        <div class="card-header">
                            <h5 class="mb-0"><i class="fas fa-star"></i> Recent Evaluations</h5>
                        </div>
                        <div class="card-body">
                            <?php if (count($recentEvaluations) > 0): ?>
                            <div class="list-group list-group-flush">
                                <?php foreach ($recentEvaluations as $evaluation): ?>
                                <div class="list-group-item px-0">
                                    <div class="d-flex justify-content-between align-items-start">
                                        <div class="flex-grow-1">
                                            <h6 class="mb-1"><?php echo htmlspecialchars($evaluation['project_title']); ?></h6>
                                            <p class="mb-1">
                                                <span class="badge bg-<?php echo $evaluation['marks'] >= 75 ? 'success' : ($evaluation['marks'] >= 50 ? 'warning' : 'danger'); ?>">
                                                    <?php echo $evaluation['marks']; ?>/<?php echo $evaluation['max_marks']; ?>
                                                </span>
                                            </p>
                                            <small class="text-muted">
                                                <i class="fas fa-clock"></i> <?php echo date('M d, Y', strtotime($evaluation['evaluated_at'])); ?>
                                            </small>
                                        </div>
                                    </div>
                                </div>
                                <?php endforeach; ?>
                            </div>
                            <?php else: ?>
                            <p class="text-muted mb-0">No evaluations yet.</p>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Scheduled Reviews -->
            <?php if (count($reviews) > 0): ?>
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="mb-0"><i class="fas fa-calendar-alt"></i> Scheduled Reviews</h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Project</th>
                                    <th>Scheduled At</th>
                                    <th>Duration</th>
                                    <th>Location</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($reviews as $review): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($review['project_title']); ?></td>
                                    <td>
                                        <i class="fas fa-calendar"></i> <?php echo date('M d, Y', strtotime($review['scheduled_at'])); ?>
                                        <br><small class="text-muted"><i class="fas fa-clock"></i> <?php echo date('H:i', strtotime($review['scheduled_at'])); ?></small>
                                    </td>
                                    <td><?php echo $review['duration']; ?> min</td>
                                    <td>
                                        <?php if (!empty($review['meeting_link'])): ?>
                                            <a href="<?php echo htmlspecialchars($review['meeting_link']); ?>" target="_blank" class="text-primary">
                                                <i class="fas fa-video"></i> Online
                                            </a>
                                        <?php else: ?>
                                            <i class="fas fa-map-marker-alt"></i> <?php echo htmlspecialchars($review['location']); ?>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <?php
                                        $reviewStatusColors = [
                                            'scheduled' => 'primary',
                                            'completed' => 'success',
                                            'cancelled' => 'danger'
                                        ];
                                        $reviewStatusColor = $reviewStatusColors[$review['status']] ?? 'secondary';
                                        ?>
                                        <span class="badge bg-<?php echo $reviewStatusColor; ?>">
                                            <?php echo ucfirst($review['status']); ?>
                                        </span>
                                    </td>
                                    <td>
                                        <?php if ($review['status'] == 'scheduled'): ?>
                                        <button class="btn btn-sm btn-success" 
                                                onclick="updateReviewStatus(<?php echo $review['id']; ?>, 'completed')">
                                            <i class="fas fa-check"></i> Complete
                                        </button>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            <?php endif; ?>

        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        function updateReviewStatus(reviewId, status) {
            if (confirm('Are you sure you want to mark this review as ' + status + '?')) {
                const form = document.createElement('form');
                form.method = 'POST';
                form.action = 'update-review.php';
                
                const reviewIdInput = document.createElement('input');
                reviewIdInput.type = 'hidden';
                reviewIdInput.name = 'review_id';
                reviewIdInput.value = reviewId;
                form.appendChild(reviewIdInput);
                
                const statusInput = document.createElement('input');
                statusInput.type = 'hidden';
                statusInput.name = 'status';
                statusInput.value = status;
                form.appendChild(statusInput);
                
                document.body.appendChild(form);
                form.submit();
            }
        }
    </script>
</body>
</html>
