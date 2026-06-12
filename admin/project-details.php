<?php
session_start();
require_once '../config/config.php';
requireRole(['admin']);

$conn = getDBConnection();

// Get project ID
$project_id = $_GET['id'] ?? null;
if (!$project_id) {
    $_SESSION['error'] = 'Invalid project ID.';
    header('Location: projects.php');
    exit;
}

// Fetch project data with student and faculty info
$stmt = $conn->prepare("
    SELECT p.*, 
           s.roll_number, 
           u1.name as student_name, u1.email as student_email,
           f.employee_id, f.designation,
           u2.name as faculty_name, u2.email as faculty_email
    FROM projects p
    JOIN students s ON p.student_id = s.id
    JOIN users u1 ON s.user_id = u1.id
    LEFT JOIN faculty f ON p.faculty_id = f.id
    LEFT JOIN users u2 ON f.user_id = u2.id
    WHERE p.id = ?
");
$stmt->execute([$project_id]);
$project = $stmt->fetch();

if (!$project) {
    $_SESSION['error'] = 'Project not found.';
    header('Location: projects.php');
    exit;
}

// Get progress submissions
$stmt = $conn->prepare("SELECT * FROM progress_submissions WHERE project_id = ? ORDER BY week_number DESC");
$stmt->execute([$project_id]);
$submissions = $stmt->fetchAll();

// Get evaluations
$stmt = $conn->prepare("
    SELECT e.*, u.name as faculty_name
    FROM evaluations e
    JOIN faculty f ON e.faculty_id = f.id
    JOIN users u ON f.user_id = u.id
    WHERE e.project_id = ?
    ORDER BY e.evaluated_at DESC
");
$stmt->execute([$project_id]);
$evaluations = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Project Details - Admin Portal</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <?php 
    $pageTitle = 'Project Details';
    include 'includes/sidebar.php'; 
    ?>
    <div class="main-content">
        <?php include 'includes/topbar.php'; ?>
        <div class="container-fluid">
            <!-- Page Header -->
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h4 class="mb-1 fw-bold">
                                <i class="fas fa-project-diagram text-primary me-2"></i><?php echo htmlspecialchars($project['title']); ?>
                            </h4>
                            <p class="text-muted mb-0 small">Project Details and Progress Tracking</p>
                        </div>
                        <a href="projects.php" class="btn btn-outline-secondary">
                            <i class="fas fa-arrow-left me-1"></i>Back to Projects
                        </a>
                    </div>
                </div>
            </div>

            <div class="row g-4">
                <!-- Project Information -->
                <div class="col-lg-8">
                    <div class="card border-0 shadow-sm mb-4">
                        <div class="card-header bg-white border-0 pt-4 pb-3">
                            <h5 class="mb-0 fw-bold"><i class="fas fa-info-circle text-primary me-2"></i>Project Information</h5>
                        </div>
                        <div class="card-body">
                            <!-- Student Info -->
                            <div class="d-flex align-items-center mb-3 pb-3 border-bottom">
                                <div class="avatar-sm bg-primary bg-opacity-10 rounded-circle d-flex align-items-center justify-content-center me-3">
                                    <i class="fas fa-user-graduate text-primary"></i>
                                </div>
                                <div>
                                    <small class="text-muted d-block">Student</small>
                                    <span class="fw-semibold"><?php echo htmlspecialchars($project['student_name']); ?></span>
                                    <span class="text-muted small ms-2">(<?php echo htmlspecialchars($project['roll_number']); ?>)</span>
                                </div>
                            </div>

                            <!-- Faculty Info -->
                            <?php if ($project['faculty_name']): ?>
                            <div class="d-flex align-items-center mb-4">
                                <div class="avatar-sm bg-success bg-opacity-10 rounded-circle d-flex align-items-center justify-content-center me-3">
                                    <i class="fas fa-chalkboard-teacher text-success"></i>
                                </div>
                                <div>
                                    <small class="text-muted d-block">Faculty Guide</small>
                                    <span class="fw-semibold"><?php echo htmlspecialchars($project['faculty_name']); ?></span>
                                </div>
                            </div>
                            <?php endif; ?>

                            <!-- Description -->
                            <div class="mb-3">
                                <h6 class="fw-bold mb-2">Description</h6>
                                <p class="text-muted mb-0"><?php echo nl2br(htmlspecialchars($project['description'])); ?></p>
                            </div>

                            <!-- Objectives -->
                            <?php if ($project['objectives']): ?>
                            <div class="mb-3">
                                <h6 class="fw-bold mb-2">Objectives</h6>
                                <p class="text-muted mb-0"><?php echo nl2br(htmlspecialchars($project['objectives'])); ?></p>
                            </div>
                            <?php endif; ?>

                            <!-- Technology Stack -->
                            <?php if ($project['technology_stack']): ?>
                            <div>
                                <h6 class="fw-bold mb-2">Technology Stack</h6>
                                <p class="text-muted mb-0"><?php echo nl2br(htmlspecialchars($project['technology_stack'])); ?></p>
                            </div>
                            <?php endif; ?>
                        </div>
                    </div>

                </div>

                <!-- Project Stats & Timeline -->
                <div class="col-lg-4">
                    <!-- Status Card -->
                    <div class="card border-0 shadow-sm mb-4">
                        <div class="card-body text-center">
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
                            <div class="avatar-xl bg-<?php echo $color; ?> bg-opacity-10 rounded-circle d-inline-flex align-items-center justify-content-center mb-3">
                                <i class="fas fa-<?php echo $project['status']=='completed'?'check-circle':($project['status']=='in_progress'?'spinner':'clock'); ?> fa-2x text-<?php echo $color; ?>"></i>
                            </div>
                            <h6 class="text-muted mb-2">Project Status</h6>
                            <span class="badge bg-<?php echo $color; ?> bg-opacity-10 text-<?php echo $color; ?> border border-<?php echo $color; ?> fs-6">
                                <?php echo ucfirst(str_replace('_', ' ', $project['status'])); ?>
                            </span>
                            <div class="mt-3">
                                <span class="badge bg-secondary bg-opacity-10 text-secondary border border-secondary">
                                    <?php echo ucfirst($project['project_type']); ?>
                                </span>
                            </div>
                        </div>
                    </div>

                    <!-- Timeline Card -->
                    <div class="card border-0 shadow-sm">
                        <div class="card-header bg-white border-0 pt-4 pb-3">
                            <h6 class="mb-0 fw-bold"><i class="fas fa-calendar-alt text-primary me-2"></i>Timeline</h6>
                        </div>
                        <div class="card-body">
                            <div class="mb-3">
                                <small class="text-muted d-block mb-1">Start Date</small>
                                <span class="fw-semibold"><?php echo $project['start_date'] ? date('M d, Y', strtotime($project['start_date'])) : 'Not set'; ?></span>
                            </div>
                            <div class="mb-3">
                                <small class="text-muted d-block mb-1">Expected End</small>
                                <span class="fw-semibold"><?php echo $project['expected_end_date'] ? date('M d, Y', strtotime($project['expected_end_date'])) : 'Not set'; ?></span>
                            </div>
                            <div>
                                <small class="text-muted d-block mb-1">Actual End</small>
                                <span class="fw-semibold"><?php echo $project['actual_end_date'] ? date('M d, Y', strtotime($project['actual_end_date'])) : 'Ongoing'; ?></span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

                        <!-- Progress Submissions -->
                        <div class="mb-4">
                            <h5 class="mb-3"><i class="fas fa-tasks text-info"></i> Progress Submissions (<?php echo count($submissions); ?>)</h5>
                            <?php if (empty($submissions)): ?>
                                <p class="text-muted">No progress submissions yet.</p>
                            <?php else: ?>
                                <div class="table-responsive">
                                    <table class="table table-hover">
                                        <thead>
                                            <tr>
                                                <th>Week</th>
                                                <th>Work Done</th>
                                                <th>Hours</th>
                                                <th>Status</th>
                                                <th>Submitted</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php foreach ($submissions as $sub): ?>
                                            <tr>
                                                <td><strong>Week <?php echo $sub['week_number']; ?></strong></td>
                                                <td><?php echo htmlspecialchars(substr($sub['work_done'], 0, 100)) . (strlen($sub['work_done']) > 100 ? '...' : ''); ?></td>
                                                <td><?php echo $sub['hours_worked'] ?? 'N/A'; ?> hrs</td>
                                                <td>
                                                    <span class="badge bg-<?php echo $sub['status']=='reviewed'?'success':($sub['status']=='needs_revision'?'warning':'secondary'); ?>">
                                                        <?php echo ucfirst(str_replace('_', ' ', $sub['status'])); ?>
                                                    </span>
                                                </td>
                                                <td><?php echo date('M d, Y', strtotime($sub['submitted_at'])); ?></td>
                                            </tr>
                                            <?php endforeach; ?>
                                        </tbody>
                                    </table>
                                </div>
                            <?php endif; ?>
                        </div>

                        <hr>

                        <!-- Evaluations -->
                        <div class="mb-4">
                            <h5 class="mb-3"><i class="fas fa-star text-warning"></i> Evaluations (<?php echo count($evaluations); ?>)</h5>
                            <?php if (empty($evaluations)): ?>
                                <p class="text-muted">No evaluations yet.</p>
                            <?php else: ?>
                                <div class="table-responsive">
                                    <table class="table table-hover">
                                        <thead>
                                            <tr>
                                                <th>Type</th>
                                                <th>Faculty</th>
                                                <th>Marks</th>
                                                <th>Feedback</th>
                                                <th>Evaluated On</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php foreach ($evaluations as $eval): ?>
                                            <tr>
                                                <td>
                                                    <span class="badge bg-info">
                                                        <?php echo ucfirst(str_replace('_', ' ', $eval['evaluation_type'])); ?>
                                                    </span>
                                                </td>
                                                <td><?php echo htmlspecialchars($eval['faculty_name']); ?></td>
                                                <td>
                                                    <strong><?php echo $eval['marks']; ?></strong> / <?php echo $eval['max_marks']; ?>
                                                </td>
                                                <td><?php echo htmlspecialchars(substr($eval['feedback'] ?? '', 0, 80)) . (strlen($eval['feedback'] ?? '') > 80 ? '...' : ''); ?></td>
                                                <td><?php echo date('M d, Y', strtotime($eval['evaluated_at'])); ?></td>
                                            </tr>
                                            <?php endforeach; ?>
                                        </tbody>
                                    </table>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
