<?php
session_start();
require_once '../config/config.php';
requireRole(['student']);

$conn = getDBConnection();
$student_id = $_SESSION['student_id'];
$project_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// Get project details with faculty information
$stmt = $conn->prepare("
    SELECT p.*, 
           s.roll_number,
           u.name as student_name, u.email as student_email,
           f.employee_id, f.department,
           fu.name as faculty_name, fu.email as faculty_email
    FROM projects p
    JOIN students s ON p.student_id = s.id
    JOIN users u ON s.user_id = u.id
    LEFT JOIN faculty f ON p.faculty_id = f.id
    LEFT JOIN users fu ON f.user_id = fu.id
    WHERE p.id = ? AND p.student_id = ?
");
$stmt->execute([$project_id, $student_id]);
$project = $stmt->fetch();

if (!$project) {
    header('Location: projects.php');
    exit;
}

// Get progress submissions for this project
$stmt = $conn->prepare("
    SELECT * FROM progress_submissions 
    WHERE project_id = ? 
    ORDER BY week_number DESC
");
$stmt->execute([$project_id]);
$submissions = $stmt->fetchAll();

// Get evaluations for this project
$stmt = $conn->prepare("
    SELECT e.*, fu.name as faculty_name
    FROM evaluations e
    LEFT JOIN faculty f ON e.faculty_id = f.id
    LEFT JOIN users fu ON f.user_id = fu.id
    WHERE e.project_id = ?
    ORDER BY e.evaluated_at DESC
");
$stmt->execute([$project_id]);
$evaluations = $stmt->fetchAll();

// Get documents related to this project
$stmt = $conn->prepare("
    SELECT * FROM documents 
    WHERE project_id = ? 
    ORDER BY uploaded_at DESC
");
$stmt->execute([$project_id]);
$documents = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Project Details - Student Portal</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="../assets/css/style.css?v=<?php echo time(); ?>">
</head>
<body>
    <?php include 'includes/sidebar.php'; ?>
    
    <div class="main-content">
        <?php include 'includes/topbar.php'; ?>
        
        <div class="container-fluid">
            <!-- Back Button -->
            <div class="mb-3">
                <a href="projects.php" class="btn btn-outline-secondary">
                    <i class="fas fa-arrow-left"></i> Back to Projects
                </a>
            </div>

            <!-- Project Header -->
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-8">
                            <h3 class="mb-3"><?php echo htmlspecialchars($project['title']); ?></h3>
                            <div class="d-flex gap-2 mb-3">
                                <span class="badge bg-<?php 
                                    echo $project['status']=='approved' ? 'success' : 
                                        ($project['status']=='in_progress' ? 'info' : 
                                        ($project['status']=='completed' ? 'primary' : 
                                        ($project['status']=='rejected' ? 'danger' : 'warning'))); 
                                ?>">
                                    <?php echo ucfirst(str_replace('_', ' ', $project['status'])); ?>
                                </span>
                                <span class="badge bg-secondary">
                                    <?php echo ucfirst($project['project_type']); ?>
                                </span>
                            </div>
                        </div>
                        <div class="col-md-4 text-end">
                            <div class="mb-2">
                                <strong>Project ID:</strong> #<?php echo $project['id']; ?>
                            </div>
                            <div class="mb-2">
                                <strong>Created:</strong> <?php echo formatDate($project['created_at']); ?>
                            </div>
                            <?php if ($project['approved_at']): ?>
                            <div>
                                <strong>Approved:</strong> <?php echo formatDate($project['approved_at']); ?>
                            </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row">
                <!-- Left Column -->
                <div class="col-lg-8">
                    <!-- Project Details -->
                    <div class="card border-0 shadow-sm mb-4">
                        <div class="card-body">
                            <h5 class="card-title mb-3">
                                <i class="fas fa-info-circle text-primary"></i> Project Details
                            </h5>
                            
                            <div class="mb-3">
                                <label class="fw-bold text-muted d-block mb-1">Description</label>
                                <p><?php echo nl2br(htmlspecialchars($project['description'])); ?></p>
                            </div>

                            <?php if ($project['objectives']): ?>
                            <div class="mb-3">
                                <label class="fw-bold text-muted d-block mb-1">Objectives</label>
                                <p><?php echo nl2br(htmlspecialchars($project['objectives'])); ?></p>
                            </div>
                            <?php endif; ?>

                            <?php if ($project['technology_stack']): ?>
                            <div class="mb-3">
                                <label class="fw-bold text-muted d-block mb-1">Technology Stack</label>
                                <p><?php echo nl2br(htmlspecialchars($project['technology_stack'])); ?></p>
                            </div>
                            <?php endif; ?>

                            <div class="row">
                                <?php if ($project['start_date']): ?>
                                <div class="col-md-4 mb-3">
                                    <label class="fw-bold text-muted d-block mb-1">Start Date</label>
                                    <p class="mb-0"><?php echo formatDate($project['start_date']); ?></p>
                                </div>
                                <?php endif; ?>

                                <?php if ($project['expected_end_date']): ?>
                                <div class="col-md-4 mb-3">
                                    <label class="fw-bold text-muted d-block mb-1">Expected End Date</label>
                                    <p class="mb-0"><?php echo formatDate($project['expected_end_date']); ?></p>
                                </div>
                                <?php endif; ?>

                                <?php if ($project['actual_end_date']): ?>
                                <div class="col-md-4 mb-3">
                                    <label class="fw-bold text-muted d-block mb-1">Actual End Date</label>
                                    <p class="mb-0"><?php echo formatDate($project['actual_end_date']); ?></p>
                                </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>

                    <!-- Progress Submissions -->
                    <div class="card border-0 shadow-sm mb-4">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <h5 class="card-title mb-0">
                                    <i class="fas fa-chart-line text-success"></i> Progress Submissions
                                </h5>
                                <a href="progress-reports.php" class="btn btn-sm btn-primary">
                                    <i class="fas fa-plus"></i> Add Submission
                                </a>
                            </div>
                            
                            <?php if (count($submissions) > 0): ?>
                            <div class="table-responsive">
                                <table class="table table-hover">
                                    <thead>
                                        <tr>
                                            <th>Week</th>
                                            <th>Hours</th>
                                            <th>Status</th>
                                            <th>Submitted</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($submissions as $submission): ?>
                                        <tr>
                                            <td><strong>Week <?php echo $submission['week_number']; ?></strong></td>
                                            <td><?php echo $submission['hours_worked'] ?? 'N/A'; ?> hrs</td>
                                            <td>
                                                <span class="badge bg-<?php 
                                                    echo $submission['status']=='reviewed' ? 'success' : 
                                                        ($submission['status']=='needs_revision' ? 'warning' : 'secondary'); 
                                                ?>">
                                                    <?php echo ucfirst(str_replace('_', ' ', $submission['status'])); ?>
                                                </span>
                                            </td>
                                            <td><?php echo formatDate($submission['submitted_at']); ?></td>
                                            <td>
                                                <button class="btn btn-sm btn-outline-primary" onclick="viewSubmission(<?php echo $submission['id']; ?>)">
                                                    <i class="fas fa-eye"></i>
                                                </button>
                                            </td>
                                        </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                            <?php else: ?>
                            <div class="alert alert-info mb-0">
                                <i class="fas fa-info-circle"></i> No progress submissions yet.
                            </div>
                            <?php endif; ?>
                        </div>
                    </div>

                    <!-- Evaluations -->
                    <div class="card border-0 shadow-sm mb-4">
                        <div class="card-body">
                            <h5 class="card-title mb-3">
                                <i class="fas fa-star text-warning"></i> Evaluations
                            </h5>
                            
                            <?php if (count($evaluations) > 0): ?>
                            <div class="list-group">
                                <?php foreach ($evaluations as $evaluation): ?>
                                <div class="list-group-item">
                                    <div class="d-flex justify-content-between align-items-start mb-2">
                                        <div>
                                            <h6 class="mb-1"><?php echo htmlspecialchars($evaluation['faculty_name'] ?? 'Faculty'); ?></h6>
                                            <small class="text-muted">
                                                <?php echo formatDate($evaluation['evaluated_at']); ?> • 
                                                <span class="badge bg-info"><?php echo ucfirst(str_replace('_', ' ', $evaluation['evaluation_type'])); ?></span>
                                            </small>
                                        </div>
                                        <?php if ($evaluation['marks'] && $evaluation['max_marks']): ?>
                                        <span class="badge bg-primary">Score: <?php echo $evaluation['marks']; ?>/<?php echo $evaluation['max_marks']; ?></span>
                                        <?php endif; ?>
                                    </div>
                                    <?php if ($evaluation['feedback']): ?>
                                    <div class="mb-2">
                                        <strong class="text-muted small">Feedback:</strong>
                                        <p class="mb-0"><?php echo nl2br(htmlspecialchars($evaluation['feedback'])); ?></p>
                                    </div>
                                    <?php endif; ?>
                                    <?php if ($evaluation['strengths']): ?>
                                    <div class="mb-2">
                                        <strong class="text-success small">Strengths:</strong>
                                        <p class="mb-0 text-muted"><?php echo nl2br(htmlspecialchars($evaluation['strengths'])); ?></p>
                                    </div>
                                    <?php endif; ?>
                                    <?php if ($evaluation['improvements']): ?>
                                    <div>
                                        <strong class="text-warning small">Areas for Improvement:</strong>
                                        <p class="mb-0 text-muted"><?php echo nl2br(htmlspecialchars($evaluation['improvements'])); ?></p>
                                    </div>
                                    <?php endif; ?>
                                </div>
                                <?php endforeach; ?>
                            </div>
                            <?php else: ?>
                            <div class="alert alert-info mb-0">
                                <i class="fas fa-info-circle"></i> No evaluations yet.
                            </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>

                <!-- Right Column -->
                <div class="col-lg-4">
                    <!-- Faculty Guide -->
                    <div class="card border-0 shadow-sm mb-4">
                        <div class="card-body">
                            <h5 class="card-title mb-3">
                                <i class="fas fa-chalkboard-teacher text-info"></i> Faculty Guide
                            </h5>
                            
                            <?php if ($project['faculty_name']): ?>
                            <div class="text-center mb-3">
                                <div class="avatar-circle bg-info text-white mb-2">
                                    <?php echo strtoupper(substr($project['faculty_name'], 0, 2)); ?>
                                </div>
                                <h6 class="mb-1"><?php echo htmlspecialchars($project['faculty_name']); ?></h6>
                                <p class="text-muted mb-1"><?php echo htmlspecialchars($project['employee_id']); ?></p>
                                <p class="text-muted small mb-0"><?php echo htmlspecialchars($project['department'] ?? 'Department'); ?></p>
                            </div>
                            <hr>
                            <div class="d-grid gap-2">
                                <a href="mailto:<?php echo htmlspecialchars($project['faculty_email']); ?>" class="btn btn-sm btn-outline-primary">
                                    <i class="fas fa-envelope"></i> Send Email
                                </a>
                            </div>
                            <?php else: ?>
                            <div class="alert alert-warning mb-0">
                                <i class="fas fa-exclamation-triangle"></i> No faculty guide assigned yet.
                            </div>
                            <?php endif; ?>
                        </div>
                    </div>

                    <!-- Documents -->
                    <div class="card border-0 shadow-sm mb-4">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <h5 class="card-title mb-0">
                                    <i class="fas fa-folder text-warning"></i> Documents
                                </h5>
                                <a href="documents.php" class="btn btn-sm btn-outline-primary">
                                    <i class="fas fa-upload"></i>
                                </a>
                            </div>
                            
                            <?php if (count($documents) > 0): ?>
                            <div class="list-group list-group-flush">
                                <?php foreach (array_slice($documents, 0, 5) as $doc): ?>
                                <a href="<?php echo APP_URL . '/' . htmlspecialchars($doc['file_path']); ?>" class="list-group-item list-group-item-action" target="_blank">
                                    <div class="d-flex align-items-center">
                                        <i class="fas fa-file-alt text-primary me-2"></i>
                                        <div class="flex-grow-1">
                                            <small class="d-block"><?php echo htmlspecialchars($doc['title']); ?></small>
                                            <small class="text-muted"><?php echo formatDate($doc['uploaded_at']); ?></small>
                                        </div>
                                    </div>
                                </a>
                                <?php endforeach; ?>
                            </div>
                            <?php if (count($documents) > 5): ?>
                            <div class="mt-2 text-center">
                                <a href="documents.php" class="btn btn-sm btn-link">View All Documents</a>
                            </div>
                            <?php endif; ?>
                            <?php else: ?>
                            <div class="alert alert-info mb-0">
                                <i class="fas fa-info-circle"></i> No documents uploaded yet.
                            </div>
                            <?php endif; ?>
                        </div>
                    </div>

                    <!-- Project Actions -->
                    <div class="card border-0 shadow-sm">
                        <div class="card-body">
                            <h5 class="card-title mb-3">
                                <i class="fas fa-tools text-secondary"></i> Quick Actions
                            </h5>
                            <div class="d-grid gap-2">
                                <a href="progress-reports.php" class="btn btn-outline-primary">
                                    <i class="fas fa-plus"></i> Add Progress Report
                                </a>
                                <a href="documents.php" class="btn btn-outline-success">
                                    <i class="fas fa-upload"></i> Upload Document
                                </a>
                                <?php if ($project['faculty_email']): ?>
                                <a href="mailto:<?php echo htmlspecialchars($project['faculty_email']); ?>" class="btn btn-outline-info">
                                    <i class="fas fa-envelope"></i> Contact Faculty
                                </a>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <style>
        .avatar-circle {
            width: 80px;
            height: 80px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
            font-weight: bold;
            margin: 0 auto;
        }
    </style>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function viewSubmission(submissionId) {
            // You can implement a modal or redirect to a detailed view
            alert('Viewing submission #' + submissionId + '\n\nThis feature can be enhanced to show a modal with full submission details.');
        }
    </script>
</body>
</html>
