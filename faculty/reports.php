<?php
session_start();
require_once '../config/config.php';

// Check if user is logged in and is a faculty
requireRole(['faculty']);

$conn = getDBConnection();
$facultyId = $_SESSION['faculty_id'];

// Get faculty statistics for reports
$stmt = $conn->prepare("
    SELECT 
        COUNT(DISTINCT s.id) as total_students,
        COUNT(DISTINCT p.id) as total_projects,
        COUNT(DISTINCT CASE WHEN p.status = 'in_progress' THEN p.id END) as active_projects,
        COUNT(DISTINCT CASE WHEN p.status = 'completed' THEN p.id END) as completed_projects,
        COUNT(DISTINCT ps.id) as total_submissions,
        COUNT(DISTINCT CASE WHEN ps.status = 'pending' THEN ps.id END) as pending_submissions,
        COUNT(DISTINCT e.id) as total_evaluations,
        AVG(e.marks) as avg_marks
    FROM students s
    LEFT JOIN projects p ON s.id = p.student_id AND p.faculty_id = ?
    LEFT JOIN progress_submissions ps ON p.id = ps.project_id
    LEFT JOIN evaluations e ON p.id = e.project_id AND e.faculty_id = ?
");
$stmt->execute([$facultyId, $facultyId]);
$stats = $stmt->fetch();

// Get project performance data
$stmt = $conn->prepare("
    SELECT 
        p.id,
        p.title,
        p.status,
        s.roll_number,
        u.name as student_name,
        p.start_date,
        p.expected_end_date,
        p.actual_end_date,
        COUNT(DISTINCT ps.id) as submission_count,
        COUNT(DISTINCT e.id) as evaluation_count,
        AVG(e.marks) as avg_marks
    FROM projects p
    JOIN students s ON p.student_id = s.id
    JOIN users u ON s.user_id = u.id
    LEFT JOIN progress_submissions ps ON p.id = ps.project_id
    LEFT JOIN evaluations e ON p.id = e.project_id
    WHERE p.faculty_id = ?
    GROUP BY p.id, p.title, p.status, s.roll_number, u.name, p.start_date, p.expected_end_date, p.actual_end_date
    ORDER BY p.created_at DESC
");
$stmt->execute([$facultyId]);
$projectPerformance = $stmt->fetchAll();

// Get monthly submission trends
$stmt = $conn->prepare("
    SELECT 
        DATE_FORMAT(ps.submitted_at, '%Y-%m') as month,
        COUNT(*) as submission_count,
        COUNT(CASE WHEN ps.status = 'approved' THEN 1 END) as approved_count
    FROM progress_submissions ps
    JOIN projects p ON ps.project_id = p.id
    WHERE p.faculty_id = ? AND ps.submitted_at >= DATE_SUB(NOW(), INTERVAL 6 MONTH)
    GROUP BY month
    ORDER BY month DESC
");
$stmt->execute([$facultyId]);
$monthlyTrends = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reports - Faculty Portal</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="../assets/css/style.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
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
                <a class="nav-link active" href="reports.php">
                    <i class="fas fa-chart-bar"></i> Reports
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
            <div>
                <button class="btn btn-outline-secondary d-md-none" id="sidebarToggle">
                    <i class="fas fa-bars"></i>
                </button>
                <h4 class="mb-0 d-inline ms-3">Reports & Analytics</h4>
            </div>
            <div class="d-flex align-items-center gap-3">
                <button class="btn btn-primary" onclick="window.print()">
                    <i class="fas fa-print"></i> Print Report
                </button>
                <div class="dropdown">
                    <button class="btn btn-light dropdown-toggle" type="button" data-bs-toggle="dropdown">
                        <i class="fas fa-user-circle"></i> <?php echo htmlspecialchars($_SESSION['name']); ?>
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

            <!-- Statistics Overview -->
            <div class="row mb-4">
                <div class="col-md-3">
                    <div class="card stats-card">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <h6 class="text-muted mb-2">Total Students</h6>
                                    <h3 class="mb-0"><?php echo $stats['total_students'] ?: 0; ?></h3>
                                </div>
                                <div class="stats-icon bg-primary">
                                    <i class="fas fa-user-graduate"></i>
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
                                    <h6 class="text-muted mb-2">Total Projects</h6>
                                    <h3 class="mb-0"><?php echo $stats['total_projects'] ?: 0; ?></h3>
                                </div>
                                <div class="stats-icon bg-success">
                                    <i class="fas fa-project-diagram"></i>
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
                                    <h6 class="text-muted mb-2">Submissions</h6>
                                    <h3 class="mb-0"><?php echo $stats['total_submissions'] ?: 0; ?></h3>
                                </div>
                                <div class="stats-icon bg-info">
                                    <i class="fas fa-file-alt"></i>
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
                                    <h6 class="text-muted mb-2">Avg. Marks</h6>
                                    <h3 class="mb-0"><?php echo number_format($stats['avg_marks'] ?? 0, 1); ?>%</h3>
                                </div>
                                <div class="stats-icon bg-warning">
                                    <i class="fas fa-chart-line"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row">
                <!-- Monthly Trends Chart -->
                <div class="col-md-6 mb-4">
                    <div class="card h-100">
                        <div class="card-header">
                            <h5 class="mb-0"><i class="fas fa-chart-bar"></i> Monthly Submission Trends</h5>
                        </div>
                        <div class="card-body">
                            <canvas id="monthlyTrendsChart"></canvas>
                        </div>
                    </div>
                </div>

                <!-- Project Status Distribution -->
                <div class="col-md-6 mb-4">
                    <div class="card h-100">
                        <div class="card-header">
                            <h5 class="mb-0"><i class="fas fa-chart-pie"></i> Project Status Distribution</h5>
                        </div>
                        <div class="card-body">
                            <canvas id="projectStatusChart"></canvas>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Project Performance Table -->
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0"><i class="fas fa-table"></i> Project Performance Report</h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Project Title</th>
                                    <th>Student</th>
                                    <th>Status</th>
                                    <th>Duration</th>
                                    <th>Submissions</th>
                                    <th>Evaluations</th>
                                    <th>Avg. Marks</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (count($projectPerformance) > 0): ?>
                                    <?php foreach ($projectPerformance as $project): ?>
                                    <tr>
                                        <td>
                                            <a href="project-details.php?id=<?php echo $project['id']; ?>">
                                                <?php echo htmlspecialchars($project['title']); ?>
                                            </a>
                                        </td>
                                        <td>
                                            <?php echo htmlspecialchars($project['student_name']); ?>
                                            <small class="d-block text-muted"><?php echo htmlspecialchars($project['roll_number']); ?></small>
                                        </td>
                                        <td>
                                            <span class="badge bg-<?php 
                                                echo $project['status'] === 'completed' ? 'success' : 
                                                    ($project['status'] === 'in_progress' ? 'primary' : 'warning'); 
                                            ?>">
                                                <?php echo ucfirst(str_replace('_', ' ', $project['status'])); ?>
                                            </span>
                                        </td>
                                        <td>
                                        <td>
                                            <?php 
                                            if ($project['start_date']) {
                                                $start = new DateTime($project['start_date']);
                                                $endDate = $project['actual_end_date'] ?: $project['expected_end_date'];
                                                if ($endDate) {
                                                    $end = new DateTime($endDate);
                                                    $interval = $start->diff($end);
                                                    echo $interval->days . ' days';
                                                } else {
                                                    echo 'N/A';
                                                }
                                            } else {
                                                echo 'N/A';
                                            }
                                            ?>
                                        </td>
                                        <td><?php echo $project['submission_count']; ?></td>
                                        <td><?php echo $project['evaluation_count']; ?></td>
                                        <td>
                                            <?php if ($project['avg_marks']): ?>
                                            <span class="badge bg-<?php 
                                                echo $project['avg_marks'] >= 75 ? 'success' : 
                                                    ($project['avg_marks'] >= 50 ? 'warning' : 'danger'); 
                                            ?>">
                                                <?php echo number_format($project['avg_marks'] ?? 0, 1); ?>%
                                            </span>
                                            <?php else: ?>
                                            <span class="text-muted">N/A</span>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                <tr>
                                    <td colspan="7" class="text-center text-muted py-4">No project data available</td>
                                </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="../assets/js/main.js"></script>
    <script>
        // Monthly Trends Chart
        const monthlyCtx = document.getElementById('monthlyTrendsChart').getContext('2d');
        new Chart(monthlyCtx, {
            type: 'line',
            data: {
                labels: <?php echo json_encode(array_reverse(array_column($monthlyTrends, 'month'))); ?>,
                datasets: [{
                    label: 'Total Submissions',
                    data: <?php echo json_encode(array_reverse(array_column($monthlyTrends, 'submission_count'))); ?>,
                    borderColor: 'rgb(75, 192, 192)',
                    backgroundColor: 'rgba(75, 192, 192, 0.2)',
                    tension: 0.4
                }, {
                    label: 'Approved',
                    data: <?php echo json_encode(array_reverse(array_column($monthlyTrends, 'approved_count'))); ?>,
                    borderColor: 'rgb(54, 162, 235)',
                    backgroundColor: 'rgba(54, 162, 235, 0.2)',
                    tension: 0.4
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: true,
                plugins: {
                    legend: {
                        position: 'top',
                    }
                }
            }
        });

        // Project Status Chart
        const statusCtx = document.getElementById('projectStatusChart').getContext('2d');
        new Chart(statusCtx, {
            type: 'doughnut',
            data: {
                labels: ['Active', 'Completed', 'Pending'],
                datasets: [{
                    data: [
                        <?php echo $stats['active_projects'] ?: 0; ?>,
                        <?php echo $stats['completed_projects'] ?: 0; ?>,
                        <?php echo ($stats['total_projects'] - $stats['active_projects'] - $stats['completed_projects']) ?: 0; ?>
                    ],
                    backgroundColor: [
                        'rgb(54, 162, 235)',
                        'rgb(75, 192, 192)',
                        'rgb(255, 205, 86)'
                    ]
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: true,
                plugins: {
                    legend: {
                        position: 'bottom',
                    }
                }
            }
        });
    </script>
</body>
</html>
