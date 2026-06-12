<?php
session_start();
require_once '../config/config.php';
requireRole(['admin']);

$conn = getDBConnection();

// Get statistics for analytics
$stats = [];

// User statistics
$stmt = $conn->query("SELECT role, COUNT(*) as count FROM users GROUP BY role");
while ($row = $stmt->fetch()) {
    $stats['users'][$row['role']] = $row['count'];
}

// Project statistics
$stmt = $conn->query("SELECT status, COUNT(*) as count FROM projects GROUP BY status");
while ($row = $stmt->fetch()) {
    $stats['projects'][$row['status']] = $row['count'];
}

// Internship statistics
$stmt = $conn->query("SELECT status, COUNT(*) as count FROM internships GROUP BY status");
while ($row = $stmt->fetch()) {
    $stats['internships'][$row['status']] = $row['count'];
}

// Application statistics
$stmt = $conn->query("SELECT status, COUNT(*) as count FROM internship_applications GROUP BY status");
while ($row = $stmt->fetch()) {
    $stats['applications'][$row['status']] = $row['count'];
}

// Department-wise student count
$stmt = $conn->query("SELECT department, COUNT(*) as count FROM students GROUP BY department");
$deptStats = $stmt->fetchAll();

// Monthly registration trend
$stmt = $conn->query("
    SELECT DATE_FORMAT(created_at, '%Y-%m') as month, COUNT(*) as count 
    FROM users 
    WHERE created_at >= DATE_SUB(NOW(), INTERVAL 6 MONTH)
    GROUP BY month 
    ORDER BY month
");
$registrationTrend = $stmt->fetchAll();

// ===================== INTERNSHIP ANALYTICS =====================
// Total students
$stmt = $conn->query("SELECT COUNT(*) as count FROM students");
$totalStudents = $stmt->fetch()['count'];

// Students who applied for at least one internship
$stmt = $conn->query("SELECT COUNT(DISTINCT student_id) as count FROM internship_applications");
$studentsApplied = $stmt->fetch()['count'];

// Students who didn't apply
$studentsNotApplied = $totalStudents - $studentsApplied;

// Total applications
$totalApplications = array_sum($stats['applications'] ?? [0]);

// Application status breakdown
$applicationsPending = $stats['applications']['pending'] ?? 0;
$applicationsApproved = $stats['applications']['approved'] ?? 0;
$applicationsRejected = $stats['applications']['rejected'] ?? 0;
$applicationsWithdrawn = $stats['applications']['withdrawn'] ?? 0;

// Students who applied but NOT started (pending + rejected + withdrawn)
$studentsAppliedNotStarted = 0;
$stmt = $conn->query("
    SELECT COUNT(DISTINCT ia.student_id) as count 
    FROM internship_applications ia
    WHERE ia.student_id NOT IN (
        SELECT DISTINCT ia2.student_id 
        FROM internship_applications ia2 
        WHERE ia2.status = 'approved'
    )
");
$studentsAppliedNotStarted = $stmt->fetch()['count'];

// Students who applied and started (approved)
$stmt = $conn->query("SELECT COUNT(DISTINCT student_id) as count FROM internship_applications WHERE status = 'approved'");
$studentsAppliedStarted = $stmt->fetch()['count'];

// Internship progress data - based on project progress submissions
$stmt = $conn->query("
    SELECT 
        p.title as project_title,
        u.name as student_name,
        COUNT(ps.id) as total_submissions,
        SUM(CASE WHEN ps.status = 'reviewed' THEN 1 ELSE 0 END) as reviewed_count,
        SUM(CASE WHEN ps.status != 'reviewed' THEN 1 ELSE 0 END) as pending_count,
        ROUND(
            SUM(CASE WHEN ps.status = 'reviewed' THEN 1 ELSE 0 END) * 100.0 / NULLIF(COUNT(ps.id), 0), 0
        ) as progress_percentage
    FROM projects p
    JOIN students s ON p.student_id = s.id
    JOIN users u ON s.user_id = u.id
    LEFT JOIN progress_submissions ps ON p.id = ps.project_id
    WHERE p.status IN ('approved', 'in_progress')
    GROUP BY p.id, p.title, u.name
    HAVING total_submissions > 0
    ORDER BY progress_percentage DESC
");
$progressData = $stmt->fetchAll();

// Per-internship application count
$stmt = $conn->query("
    SELECT i.title, i.company_name, COUNT(ia.id) as application_count
    FROM internships i
    LEFT JOIN internship_applications ia ON i.id = ia.internship_id
    WHERE i.status = 'active'
    GROUP BY i.id, i.title, i.company_name
    ORDER BY application_count DESC
");
$internshipAppCounts = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Analytics - Admin Portal</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="../assets/css/style.css?v=<?php echo time(); ?>">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        .chart-container {
            position: relative;
            height: 300px;
        }
        .chart-container-lg {
            position: relative;
            height: 350px;
        }
        .stat-card-gradient-1 {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
        }
        .stat-card-gradient-2 {
            background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
            color: white;
        }
        .stat-card-gradient-3 {
            background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
            color: white;
        }
        .stat-card-gradient-4 {
            background: linear-gradient(135deg, #43e97b 0%, #38f9d7 100%);
            color: white;
        }
        .progress-table .progress {
            height: 8px;
            border-radius: 4px;
        }
    </style>
</head>
<body>
    <?php 
    $pageTitle = 'Analytics';
    include 'includes/sidebar.php'; 
    ?>
    <div class="main-content">
        <?php include 'includes/topbar.php'; ?>

        <div class="container-fluid">
            <h4 class="mb-4 fw-bold"><i class="fas fa-chart-bar text-primary me-2"></i>System Analytics</h4>

            <!-- Overview Cards -->
            <div class="row g-4 mb-4">
                <div class="col-md-3">
                    <div class="card border-0 shadow-sm">
                        <div class="card-body text-center">
                            <i class="fas fa-users fa-3x text-primary mb-3"></i>
                            <h3><?php echo array_sum($stats['users'] ?? [0]); ?></h3>
                            <p class="text-muted mb-0">Total Users</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card border-0 shadow-sm">
                        <div class="card-body text-center">
                            <i class="fas fa-project-diagram fa-3x text-success mb-3"></i>
                            <h3><?php echo array_sum($stats['projects'] ?? [0]); ?></h3>
                            <p class="text-muted mb-0">Total Projects</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card border-0 shadow-sm">
                        <div class="card-body text-center">
                            <i class="fas fa-briefcase fa-3x text-warning mb-3"></i>
                            <h3><?php echo array_sum($stats['internships'] ?? [0]); ?></h3>
                            <p class="text-muted mb-0">Total Internships</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card border-0 shadow-sm">
                        <div class="card-body text-center">
                            <i class="fas fa-file-alt fa-3x text-danger mb-3"></i>
                            <h3><?php echo array_sum($stats['applications'] ?? [0]); ?></h3>
                            <p class="text-muted mb-0">Total Applications</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Existing Charts Row -->
            <div class="row g-4 mb-4">
                <div class="col-md-6">
                    <div class="card border-0 shadow-sm">
                        <div class="card-header bg-white border-0 pt-4 pb-2">
                            <h5 class="mb-0 fw-bold"><i class="fas fa-users text-primary me-2"></i>User Distribution</h5>
                        </div>
                        <div class="card-body">
                            <div class="chart-container">
                                <canvas id="userChart"></canvas>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="card border-0 shadow-sm">
                        <div class="card-header bg-white border-0 pt-4 pb-2">
                            <h5 class="mb-0 fw-bold"><i class="fas fa-project-diagram text-success me-2"></i>Project Status</h5>
                        </div>
                        <div class="card-body">
                            <div class="chart-container">
                                <canvas id="projectChart"></canvas>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- ============ INTERNSHIP ANALYTICS SECTION ============ -->
            <h4 class="mb-4 mt-4 fw-bold"><i class="fas fa-briefcase text-info me-2"></i>Internship Analytics</h4>

            <!-- Internship Stats Cards -->
            <div class="row g-4 mb-4">
                <div class="col-xl-3 col-md-6">
                    <div class="card border-0 shadow-sm stat-card-gradient-1">
                        <div class="card-body text-center py-4">
                            <i class="fas fa-user-graduate fa-2x mb-2 opacity-75"></i>
                            <h2 class="mb-1 fw-bold"><?php echo $totalStudents; ?></h2>
                            <p class="mb-0 opacity-75">Total Students</p>
                        </div>
                    </div>
                </div>
                <div class="col-xl-3 col-md-6">
                    <div class="card border-0 shadow-sm stat-card-gradient-2">
                        <div class="card-body text-center py-4">
                            <i class="fas fa-paper-plane fa-2x mb-2 opacity-75"></i>
                            <h2 class="mb-1 fw-bold"><?php echo $studentsApplied; ?></h2>
                            <p class="mb-0 opacity-75">Students Applied</p>
                        </div>
                    </div>
                </div>
                <div class="col-xl-3 col-md-6">
                    <div class="card border-0 shadow-sm stat-card-gradient-3">
                        <div class="card-body text-center py-4">
                            <i class="fas fa-user-clock fa-2x mb-2 opacity-75"></i>
                            <h2 class="mb-1 fw-bold"><?php echo $studentsNotApplied; ?></h2>
                            <p class="mb-0 opacity-75">Didn't Apply</p>
                        </div>
                    </div>
                </div>
                <div class="col-xl-3 col-md-6">
                    <div class="card border-0 shadow-sm stat-card-gradient-4">
                        <div class="card-body text-center py-4">
                            <i class="fas fa-check-double fa-2x mb-2 opacity-75"></i>
                            <h2 class="mb-1 fw-bold"><?php echo $studentsAppliedStarted; ?></h2>
                            <p class="mb-0 opacity-75">Started Internship</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Internship Charts Row 1 -->
            <div class="row g-4 mb-4">
                <!-- Pie Chart: Applied vs Not Applied -->
                <div class="col-md-6">
                    <div class="card border-0 shadow-sm">
                        <div class="card-header bg-white border-0 pt-4 pb-2">
                            <h5 class="mb-0 fw-bold"><i class="fas fa-chart-pie text-primary me-2"></i>Students: Applied vs Not Applied</h5>
                        </div>
                        <div class="card-body">
                            <div class="chart-container">
                                <canvas id="appliedVsNotChart"></canvas>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Pie Chart: Application Status Breakdown -->
                <div class="col-md-6">
                    <div class="card border-0 shadow-sm">
                        <div class="card-header bg-white border-0 pt-4 pb-2">
                            <h5 class="mb-0 fw-bold"><i class="fas fa-chart-pie text-warning me-2"></i>Application Status Breakdown</h5>
                        </div>
                        <div class="card-body">
                            <div class="chart-container">
                                <canvas id="applicationStatusChart"></canvas>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Internship Charts Row 2 -->
            <div class="row g-4 mb-4">
                <!-- Bar Chart: Applied but Not Started vs Applied and Started -->
                <div class="col-md-6">
                    <div class="card border-0 shadow-sm">
                        <div class="card-header bg-white border-0 pt-4 pb-2">
                            <h5 class="mb-0 fw-bold"><i class="fas fa-chart-bar text-success me-2"></i>Started vs Not Started</h5>
                        </div>
                        <div class="card-body">
                            <div class="chart-container">
                                <canvas id="startedVsNotChart"></canvas>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Bar Chart: Applications per Internship -->
                <div class="col-md-6">
                    <div class="card border-0 shadow-sm">
                        <div class="card-header bg-white border-0 pt-4 pb-2">
                            <h5 class="mb-0 fw-bold"><i class="fas fa-chart-bar text-info me-2"></i>Applications per Internship</h5>
                        </div>
                        <div class="card-body">
                            <div class="chart-container">
                                <canvas id="internshipAppsChart"></canvas>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Student Progress Table -->
            <?php if (!empty($progressData)): ?>
            <div class="row g-4 mb-4">
                <div class="col-12">
                    <div class="card border-0 shadow-sm">
                        <div class="card-header bg-white border-0 pt-4 pb-2">
                            <h5 class="mb-0 fw-bold"><i class="fas fa-tasks text-success me-2"></i>Student Progress Overview</h5>
                        </div>
                        <div class="card-body p-0 progress-table">
                            <div class="table-responsive">
                                <table class="table table-hover mb-0">
                                    <thead class="table-light">
                                        <tr>
                                            <th class="border-0">Student</th>
                                            <th class="border-0">Project</th>
                                            <th class="border-0">Submissions</th>
                                            <th class="border-0">Reviewed</th>
                                            <th class="border-0">Pending</th>
                                            <th class="border-0" style="width: 30%;">Progress</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($progressData as $pd): ?>
                                        <tr>
                                            <td class="align-middle fw-semibold"><?php echo htmlspecialchars($pd['student_name']); ?></td>
                                            <td class="align-middle"><?php echo htmlspecialchars($pd['project_title']); ?></td>
                                            <td class="align-middle"><span class="badge bg-info bg-opacity-10 text-info border border-info"><?php echo $pd['total_submissions']; ?></span></td>
                                            <td class="align-middle"><span class="badge bg-success bg-opacity-10 text-success border border-success"><?php echo $pd['reviewed_count']; ?></span></td>
                                            <td class="align-middle"><span class="badge bg-warning bg-opacity-10 text-warning border border-warning"><?php echo $pd['pending_count']; ?></span></td>
                                            <td class="align-middle">
                                                <div class="d-flex align-items-center">
                                                    <div class="flex-grow-1 me-2">
                                                        <div class="progress">
                                                            <?php 
                                                            $pct = $pd['progress_percentage'] ?? 0;
                                                            $barColor = $pct >= 75 ? 'bg-success' : ($pct >= 50 ? 'bg-info' : ($pct >= 25 ? 'bg-warning' : 'bg-danger'));
                                                            ?>
                                                            <div class="progress-bar <?php echo $barColor; ?>" style="width: <?php echo $pct; ?>%"></div>
                                                        </div>
                                                    </div>
                                                    <small class="fw-bold text-muted"><?php echo $pct; ?>%</small>
                                                </div>
                                            </td>
                                        </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <?php endif; ?>

            <!-- Department Chart -->
            <div class="row g-4 mb-4">
                <div class="col-md-12">
                    <div class="card border-0 shadow-sm">
                        <div class="card-header bg-white border-0 pt-4 pb-2">
                            <h5 class="mb-0 fw-bold"><i class="fas fa-building text-secondary me-2"></i>Department-wise Students</h5>
                        </div>
                        <div class="card-body">
                            <div class="chart-container">
                                <canvas id="deptChart"></canvas>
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
    <script>
        // ===== Existing Charts =====
        
        // User Distribution Chart (Pie)
        new Chart(document.getElementById('userChart'), {
            type: 'pie',
            data: {
                labels: <?php echo json_encode(array_map('ucfirst', array_keys($stats['users'] ?? []))); ?>,
                datasets: [{
                    data: <?php echo json_encode(array_values($stats['users'] ?? [])); ?>,
                    backgroundColor: ['#6366f1', '#10b981', '#3b82f6'],
                    borderWidth: 2,
                    borderColor: '#fff'
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { position: 'bottom' }
                }
            }
        });

        // Project Status Chart (Doughnut)
        new Chart(document.getElementById('projectChart'), {
            type: 'doughnut',
            data: {
                labels: <?php echo json_encode(array_map(fn($s) => ucfirst(str_replace('_', ' ', $s)), array_keys($stats['projects'] ?? []))); ?>,
                datasets: [{
                    data: <?php echo json_encode(array_values($stats['projects'] ?? [])); ?>,
                    backgroundColor: ['#f59e0b', '#10b981', '#06b6d4', '#3b82f6', '#ef4444'],
                    borderWidth: 2,
                    borderColor: '#fff'
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { position: 'bottom' }
                }
            }
        });

        // ===== NEW Internship Charts =====

        // Pie Chart: Applied vs Not Applied
        new Chart(document.getElementById('appliedVsNotChart'), {
            type: 'pie',
            data: {
                labels: ['Applied', 'Did Not Apply'],
                datasets: [{
                    data: [<?php echo $studentsApplied; ?>, <?php echo $studentsNotApplied; ?>],
                    backgroundColor: ['#3b82f6', '#e5e7eb'],
                    borderWidth: 2,
                    borderColor: '#fff',
                    hoverBackgroundColor: ['#2563eb', '#d1d5db']
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { position: 'bottom' },
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                let total = context.dataset.data.reduce((a, b) => a + b, 0);
                                let percentage = ((context.parsed / total) * 100).toFixed(1);
                                return context.label + ': ' + context.parsed + ' (' + percentage + '%)';
                            }
                        }
                    }
                }
            }
        });

        // Pie Chart: Application Status Breakdown
        new Chart(document.getElementById('applicationStatusChart'), {
            type: 'doughnut',
            data: {
                labels: ['Pending', 'Approved', 'Rejected', 'Withdrawn'],
                datasets: [{
                    data: [<?php echo $applicationsPending; ?>, <?php echo $applicationsApproved; ?>, <?php echo $applicationsRejected; ?>, <?php echo $applicationsWithdrawn; ?>],
                    backgroundColor: ['#f59e0b', '#10b981', '#ef4444', '#94a3b8'],
                    borderWidth: 2,
                    borderColor: '#fff',
                    hoverBackgroundColor: ['#d97706', '#059669', '#dc2626', '#64748b']
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { position: 'bottom' },
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                let total = context.dataset.data.reduce((a, b) => a + b, 0);
                                let percentage = total > 0 ? ((context.parsed / total) * 100).toFixed(1) : 0;
                                return context.label + ': ' + context.parsed + ' (' + percentage + '%)';
                            }
                        }
                    }
                }
            }
        });

        // Bar Chart: Started vs Not Started
        new Chart(document.getElementById('startedVsNotChart'), {
            type: 'bar',
            data: {
                labels: ['Applied & Started', 'Applied but Not Started'],
                datasets: [{
                    label: 'Number of Students',
                    data: [<?php echo $studentsAppliedStarted; ?>, <?php echo $studentsAppliedNotStarted; ?>],
                    backgroundColor: ['#10b981', '#f59e0b'],
                    borderColor: ['#059669', '#d97706'],
                    borderWidth: 1,
                    borderRadius: 8,
                    maxBarThickness: 80
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                return context.parsed.y + ' students';
                            }
                        }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: { stepSize: 1 }
                    }
                }
            }
        });

        // Bar Chart: Applications per Internship
        new Chart(document.getElementById('internshipAppsChart'), {
            type: 'bar',
            data: {
                labels: <?php echo json_encode(array_map(fn($i) => strlen($i['title']) > 20 ? substr($i['title'], 0, 20) . '...' : $i['title'], $internshipAppCounts)); ?>,
                datasets: [{
                    label: 'Applications',
                    data: <?php echo json_encode(array_column($internshipAppCounts, 'application_count')); ?>,
                    backgroundColor: ['#6366f1', '#3b82f6', '#06b6d4', '#8b5cf6', '#ec4899'],
                    borderRadius: 8,
                    maxBarThickness: 60
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                indexAxis: 'y',
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        callbacks: {
                            title: function(tooltipItems) {
                                // Show full title in tooltip
                                var fullTitles = <?php echo json_encode(array_column($internshipAppCounts, 'title')); ?>;
                                return fullTitles[tooltipItems[0].dataIndex];
                            },
                            label: function(context) {
                                return context.parsed.x + ' applications';
                            }
                        }
                    }
                },
                scales: {
                    x: {
                        beginAtZero: true,
                        ticks: { stepSize: 1 }
                    }
                }
            }
        });

        // Department Chart (Bar)
        new Chart(document.getElementById('deptChart'), {
            type: 'bar',
            data: {
                labels: <?php echo json_encode(array_column($deptStats, 'department')); ?>,
                datasets: [{
                    label: 'Number of Students',
                    data: <?php echo json_encode(array_column($deptStats, 'count')); ?>,
                    backgroundColor: '#6366f1',
                    borderRadius: 8,
                    maxBarThickness: 60
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { display: false } },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: { stepSize: 1 }
                    }
                }
            }
        });
    </script>
</body>
</html>
