<?php
session_start();
require_once '../config/config.php';

// Check if user is logged in and is a faculty
requireRole(['faculty']);

$conn = getDBConnection();
$facultyId = $_SESSION['faculty_id'];

// Get project ID from URL
if (!isset($_GET['id'])) {
    header('Location: projects.php');
    exit;
}

$projectId = $_GET['id'];

// Get project details
$stmt = $conn->prepare("
    SELECT 
        p.*,
        s.roll_number,
        s.department,
        s.semester,
        u.name as student_name,
        u.email as student_email
    FROM projects p
    JOIN students s ON p.student_id = s.id
    JOIN users u ON s.user_id = u.id
    WHERE p.id = ? AND p.faculty_id = ?
");
$stmt->execute([$projectId, $facultyId]);
$project = $stmt->fetch();

if (!$project) {
    header('Location: projects.php?error=not_found');
    exit;
}

// Get progress submissions
$stmt = $conn->prepare("
    SELECT * FROM progress_submissions 
    WHERE project_id = ? 
    ORDER BY submitted_at DESC
");
$stmt->execute([$projectId]);
$submissions = $stmt->fetchAll();

// Get evaluations
$stmt = $conn->prepare("
    SELECT * FROM evaluations 
    WHERE project_id = ? 
    ORDER BY evaluated_at DESC
");
$stmt->execute([$projectId]);
$evaluations = $stmt->fetchAll();

// Get project documents
$stmt = $conn->prepare("
    SELECT d.*, u.name as uploader_name
    FROM documents d
    JOIN users u ON d.user_id = u.id
    WHERE d.project_id = ?
    ORDER BY d.uploaded_at DESC
");
$stmt->execute([$projectId]);
$documents = $stmt->fetchAll();

// Helper functions
function getFileIcon($fileType) {
    $icons = [
        'pdf' => 'pdf text-danger',
        'doc' => 'word text-primary',
        'docx' => 'word text-primary',
        'xls' => 'excel text-success',
        'xlsx' => 'excel text-success',
        'ppt' => 'powerpoint text-warning',
        'pptx' => 'powerpoint text-warning',
        'jpg' => 'image text-info',
        'jpeg' => 'image text-info',
        'png' => 'image text-info',
        'gif' => 'image text-info',
        'zip' => 'archive text-secondary',
        'rar' => 'archive text-secondary',
    ];
    
    $ext = strtolower($fileType);
    return $icons[$ext] ?? 'file text-muted';
}

function formatFileSize($bytes) {
    if ($bytes >= 1073741824) {
        return number_format($bytes / 1073741824, 2) . ' GB';
    } elseif ($bytes >= 1048576) {
        return number_format($bytes / 1048576, 2) . ' MB';
    } elseif ($bytes >= 1024) {
        return number_format($bytes / 1024, 2) . ' KB';
    } else {
        return $bytes . ' bytes';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Project Details - Faculty Portal</title>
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
                <a class="nav-link active" href="projects.php">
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
                <h4 class="mb-0 d-inline ms-3">Project Details</h4>
            </div>
            <div class="d-flex align-items-center">
                <a href="projects.php" class="btn btn-outline-secondary me-3">
                    <i class="fas fa-arrow-left"></i> Back to Projects
                </a>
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

            <?php if (isset($_SESSION['success'])): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <?php 
                echo $_SESSION['success']; 
                unset($_SESSION['success']);
                ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
            <?php endif; ?>

            <?php if (isset($_SESSION['error'])): ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <?php 
                echo $_SESSION['error']; 
                unset($_SESSION['error']);
                ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
            <?php endif; ?>

            <div class="row">
                <!-- Left Column -->
                <div class="col-md-8">
                    <!-- Project Information -->
                    <div class="card border-0 shadow-sm mb-4">
                        <div class="card-header bg-white border-0 pt-4 pb-0 d-flex justify-content-between align-items-center">
                            <h5 class="mb-0 fw-bold"><i class="fas fa-info-circle text-primary me-2"></i>Project Information</h5>
                            <span class="badge bg-<?php 
                                echo $project['status'] === 'approved' ? 'success' : 
                                    ($project['status'] === 'in_progress' ? 'primary' : 
                                    ($project['status'] === 'completed' ? 'info' : 'warning')); 
                            ?> bg-opacity-10 text-<?php 
                                echo $project['status'] === 'approved' ? 'success' : 
                                    ($project['status'] === 'in_progress' ? 'primary' : 
                                    ($project['status'] === 'completed' ? 'info' : 'warning')); 
                            ?> border border-<?php 
                                echo $project['status'] === 'approved' ? 'success' : 
                                    ($project['status'] === 'in_progress' ? 'primary' : 
                                    ($project['status'] === 'completed' ? 'info' : 'warning')); 
                            ?>">
                                <?php echo ucfirst(str_replace('_', ' ', $project['status'])); ?>
                            </span>
                        </div>
                        <div class="card-body p-4">
                            <h4 class="fw-bold mb-3"><?php echo htmlspecialchars($project['title']); ?></h4>
                            <div class="row g-4 mb-4">
                                <div class="col-md-6">
                                    <div class="p-3 bg-light rounded-3">
                                        <div class="d-flex align-items-center mb-2">
                                            <i class="fas fa-user-graduate text-muted me-2"></i>
                                            <span class="text-muted small">Student Name</span>
                                        </div>
                                        <div class="fw-bold"><?php echo htmlspecialchars($project['student_name']); ?></div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="p-3 bg-light rounded-3">
                                        <div class="d-flex align-items-center mb-2">
                                            <i class="fas fa-id-card text-muted me-2"></i>
                                            <span class="text-muted small">Roll Number</span>
                                        </div>
                                        <div class="fw-bold"><?php echo htmlspecialchars($project['roll_number']); ?></div>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="row g-3 mb-4">
                                <div class="col-6 col-md-3">
                                    <small class="text-muted d-block">Department</small>
                                    <span class="fw-semibold small"><?php echo htmlspecialchars($project['department']); ?></span>
                                </div>
                                <div class="col-6 col-md-3">
                                    <small class="text-muted d-block">Semester</small>
                                    <span class="fw-semibold small"><?php echo htmlspecialchars($project['semester']); ?></span>
                                </div>
                                <div class="col-6 col-md-3">
                                    <small class="text-muted d-block">Start Date</small>
                                    <span class="fw-semibold small"><?php echo date('d M Y', strtotime($project['start_date'])); ?></span>
                                </div>
                                <div class="col-6 col-md-3">
                                    <small class="text-muted d-block">Expected End</small>
                                    <span class="fw-semibold small text-primary"><?php echo $project['expected_end_date'] ? date('d M Y', strtotime($project['expected_end_date'])) : 'N/A'; ?></span>
                                </div>
                            </div>

                            <div class="mb-4">
                                <h6 class="fw-bold mb-2">Description</h6>
                                <p class="text-muted small lh-lg mb-0"><?php echo nl2br(htmlspecialchars($project['description'])); ?></p>
                            </div>
                            <?php if ($project['objectives']): ?>
                            <div>
                                <h6 class="fw-bold mb-2">Objectives</h6>
                                <p class="text-muted small lh-lg mb-0"><?php echo nl2br(htmlspecialchars($project['objectives'])); ?></p>
                            </div>
                            <?php endif; ?>
                        </div>
                    </div>

                    <!-- Progress Submissions -->
                    <div class="card border-0 shadow-sm mb-4">
                        <div class="card-header bg-white border-0 pt-4 pb-0">
                            <h5 class="mb-0 fw-bold"><i class="fas fa-tasks text-success me-2"></i>Submissions (<?php echo count($submissions); ?>)</h5>
                        </div>
                        <div class="card-body p-4">
                            <?php if (count($submissions) > 0): ?>
                            <div class="table-responsive">
                                <table class="table table-hover align-middle mb-0">
                                    <thead class="table-light">
                                        <tr>
                                            <th class="border-0">Week</th>
                                            <th class="border-0">Date</th>
                                            <th class="border-0 text-center">Status</th>
                                            <th class="border-0 text-end">Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($submissions as $submission): ?>
                                        <tr>
                                            <td><span class="fw-bold">Week <?php echo $submission['week_number']; ?></span></td>
                                            <td class="small text-muted"><?php echo date('d M, Y H:i', strtotime($submission['submitted_at'])); ?></td>
                                            <td class="text-center">
                                                <?php 
                                                    $subStatus = $submission['status'];
                                                    $subColor = $subStatus === 'reviewed' ? 'success' : ($subStatus === 'needs_revision' ? 'danger' : 'warning');
                                                    $subLabel = $subStatus === 'reviewed' ? 'Approved' : ($subStatus === 'needs_revision' ? 'Rejected' : 'Pending');
                                                ?>
                                                <span class="badge bg-<?php echo $subColor; ?> bg-opacity-10 text-<?php echo $subColor; ?> border border-<?php echo $subColor; ?> px-2 py-1">
                                                    <?php echo $subLabel; ?>
                                                </span>
                                            </td>
                                            <td class="text-end">
                                                <div class="btn-group shadow-none">
                                                    <?php if (!empty($submission['attachments'])): ?>
                                                    <a href="../<?php echo htmlspecialchars($submission['attachments']); ?>" 
                                                       class="btn btn-sm btn-light" 
                                                       target="_blank"
                                                       title="Download">
                                                        <i class="fas fa-download text-primary"></i>
                                                    </a>
                                                    <?php endif; ?>
                                                    <?php if ($submission['status'] === 'pending'): ?>
                                                    <button class="btn btn-sm btn-light" 
                                                            onclick="reviewSubmission(<?php echo $submission['id']; ?>, 'approved')"
                                                            title="Approve">
                                                        <i class="fas fa-check text-success"></i>
                                                    </button>
                                                    <button class="btn btn-sm btn-light" 
                                                            onclick="reviewSubmission(<?php echo $submission['id']; ?>, 'rejected')"
                                                            title="Reject">
                                                        <i class="fas fa-times text-danger"></i>
                                                    </button>
                                                    <?php endif; ?>
                                                </div>
                                            </td>
                                        </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                            <?php else: ?>
                                <div class="text-center py-4">
                                    <div class="avatar-sm bg-light text-muted rounded-circle d-inline-flex align-items-center justify-content-center mb-2">
                                        <i class="fas fa-tasks"></i>
                                    </div>
                                    <p class="text-muted small mb-0">No submissions yet</p>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>

                    <!-- Evaluations -->
                    <div class="card border-0 shadow-sm mb-4">
                        <div class="card-header bg-white border-0 pt-4 pb-0 d-flex justify-content-between align-items-center">
                            <h5 class="mb-0 fw-bold"><i class="fas fa-star text-warning me-2"></i>Evaluations (<?php echo count($evaluations); ?>)</h5>
                            <button class="btn btn-primary btn-sm rounded-pill px-3" data-bs-toggle="modal" data-bs-target="#addEvaluationModal">
                                <i class="fas fa-plus me-1"></i> Add Evaluation
                            </button>
                        </div>
                        <div class="card-body p-4">
                            <?php if (count($evaluations) > 0): ?>
                                <div class="row g-3">
                                    <?php foreach ($evaluations as $evaluation): ?>
                                        <div class="col-12">
                                            <div class="card border border-light-subtle shadow-none rounded-4 h-100">
                                                <div class="card-body p-3">
                                                    <div class="d-flex justify-content-between align-items-start mb-3">
                                                        <div class="d-flex align-items-center">
                                                            <div class="avatar-sm bg-warning bg-opacity-10 text-warning rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 40px; height: 40px;">
                                                                <i class="fas fa-clipboard-check"></i>
                                                            </div>
                                                            <div>
                                                                <h6 class="mb-0 fw-bold"><?php echo ucfirst(str_replace('_', ' ', $evaluation['evaluation_type'] ?? 'weekly')); ?> Evaluation</h6>
                                                                <small class="text-muted"><?php echo date('d M Y, h:i A', strtotime($evaluation['evaluated_at'])); ?></small>
                                                            </div>
                                                        </div>
                                                        <div class="text-end">
                                                            <span class="badge bg-primary rounded-pill px-3">
                                                                <?php echo $evaluation['marks']; ?> / <?php echo $evaluation['max_marks'] ?? '100'; ?>
                                                            </span>
                                                        </div>
                                                    </div>
                                                    <div class="bg-light p-3 rounded-3 small text-dark mb-0">
                                                        <?php echo nl2br(htmlspecialchars($evaluation['feedback'])); ?>
                                                    </div>
                                                    <?php if (!empty($evaluation['strengths'])): ?>
                                                        <div class="mt-2 small text-success">
                                                            <i class="fas fa-plus-circle me-1"></i> <strong>Strengths:</strong> <?php echo htmlspecialchars($evaluation['strengths']); ?>
                                                        </div>
                                                    <?php endif; ?>
                                                    <?php if (!empty($evaluation['improvements'])): ?>
                                                        <div class="mt-1 small text-danger">
                                                            <i class="fas fa-exclamation-circle me-1"></i> <strong>Improvements:</strong> <?php echo htmlspecialchars($evaluation['improvements']); ?>
                                                        </div>
                                                    <?php endif; ?>
                                                </div>
                                            </div>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                            <?php else: ?>
                                <div class="text-center py-5">
                                    <div class="avatar-lg bg-light text-muted rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 64px; height: 64px; font-size: 24px;">
                                        <i class="fas fa-star"></i>
                                    </div>
                                    <h6 class="text-muted">No evaluations found</h6>
                                    <p class="text-muted small mb-0">Start by adding the first evaluation for this project.</p>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>

                <!-- Right Column -->
                <div class="col-md-4">
                    <!-- Quick Actions -->
                    <div class="card border-0 shadow-sm mb-4">
                        <div class="card-header bg-white border-0 pt-4 pb-0">
                            <h6 class="mb-0 fw-bold"><i class="fas fa-bolt text-warning me-2"></i>Quick Actions</h6>
                        </div>
                        <div class="card-body p-4">
                            <button class="btn btn-primary w-100 mb-3 rounded-pill" data-bs-toggle="modal" data-bs-target="#addEvaluationModal">
                                <i class="fas fa-star me-2"></i>Add Evaluation
                            </button>
                            <div class="d-grid gap-2">
                                <a href="submissions.php?project=<?php echo $project['id']; ?>" class="btn btn-outline-primary btn-sm rounded-pill">
                                    <i class="fas fa-file-alt me-2"></i>All Submissions
                                </a>
                                <a href="mailto:<?php echo $project['student_email']; ?>" class="btn btn-outline-secondary btn-sm rounded-pill">
                                    <i class="fas fa-envelope me-2"></i>Email Student
                                </a>
                            </div>
                        </div>
                    </div>

                    <!-- Student Info Card -->
                    <div class="card border-0 shadow-sm mb-4">
                        <div class="card-header bg-white border-0 pt-4 pb-0">
                            <h6 class="mb-0 fw-bold"><i class="fas fa-user-graduate text-info me-2"></i>Student Profile</h6>
                        </div>
                        <div class="card-body p-4 text-center">
                            <div class="avatar-lg bg-info bg-opacity-10 text-info rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 80px; height: 80px; font-size: 32px;">
                                <?php echo strtoupper(substr($project['student_name'], 0, 1)); ?>
                            </div>
                            <h5 class="fw-bold mb-1"><?php echo htmlspecialchars($project['student_name']); ?></h5>
                            <p class="text-muted small mb-3"><?php echo htmlspecialchars($project['roll_number']); ?></p>
                            
                            <div class="text-start bg-light p-3 rounded-4 mb-3">
                                <div class="mb-2">
                                    <small class="text-muted d-block">Department</small>
                                    <span class="fw-semibold small"><?php echo htmlspecialchars($project['department']); ?></span>
                                </div>
                                <div class="mb-0">
                                    <small class="text-muted d-block">Semester</small>
                                    <span class="fw-semibold small">Semester <?php echo $project['semester']; ?></span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Documents -->
                    <div class="card border-0 shadow-sm mb-4">
                        <div class="card-header bg-white border-0 pt-4 pb-0">
                            <h6 class="mb-0 fw-bold"><i class="fas fa-folder text-primary me-2"></i>Documents</h6>
                        </div>
                        <div class="card-body p-4">
                            <?php if (count($documents) > 0): ?>
                                <div class="list-group list-group-flush">
                                    <?php foreach ($documents as $doc): ?>
                                        <div class="list-group-item bg-transparent border-0 px-0 py-3">
                                            <div class="d-flex align-items-center">
                                                <div class="avatar-sm bg-light text-primary rounded-3 d-flex align-items-center justify-content-center me-3" style="width: 40px; height: 40px;">
                                                    <i class="fas fa-file-<?php echo getFileIcon($doc['file_type']); ?>"></i>
                                                </div>
                                                <div class="flex-grow-1 overflow-hidden">
                                                    <h6 class="mb-0 text-truncate small fw-bold text-dark"><?php echo htmlspecialchars($doc['title']); ?></h6>
                                                    <small class="text-muted"><?php echo formatFileSize($doc['file_size']); ?></small>
                                                </div>
                                                <a href="../<?php echo htmlspecialchars($doc['file_path']); ?>" class="btn btn-sm btn-light rounded-circle shadow-none" target="_blank">
                                                    <i class="fas fa-download text-primary"></i>
                                                </a>
                                            </div>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                            <?php else: ?>
                                <div class="text-center py-4">
                                    <div class="avatar-sm bg-light text-muted rounded-circle d-inline-flex align-items-center justify-content-center mb-2">
                                        <i class="fas fa-folder"></i>
                                    </div>
                                    <p class="text-muted small mb-0">No documents uploaded</p>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Add Evaluation Modal -->
    <div class="modal fade" id="addEvaluationModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Add Evaluation</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form action="add-evaluation.php" method="POST">
                    <input type="hidden" name="project_id" value="<?php echo $project['id']; ?>">
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label fw-bold small">Evaluation Type</label>
                            <select name="evaluation_type" class="form-select form-select-sm" required>
                                <option value="weekly">Weekly Review</option>
                                <option value="mid_term">Mid-Term Evaluation</option>
                                <option value="final">Final Evaluation</option>
                            </select>
                        </div>
                        <div class="row mb-3">
                            <div class="col-6">
                                <label class="form-label fw-bold small">Marks Obtained</label>
                                <input type="number" name="marks" class="form-control form-control-sm" min="0" max="100" required placeholder="e.g. 85">
                            </div>
                            <div class="col-6">
                                <label class="form-label fw-bold small">Max Marks</label>
                                <input type="number" name="max_marks" class="form-control form-control-sm" value="100" readonly>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold small">General Feedback</label>
                            <textarea name="feedback" class="form-control form-control-sm" rows="3" required placeholder="Write your assessment here..."></textarea>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold small text-success">Key Strengths</label>
                            <textarea name="strengths" class="form-control form-control-sm" rows="2" placeholder="What did the student do well?"></textarea>
                        </div>
                        <div class="mb-0">
                            <label class="form-label fw-bold small text-danger">Areas for Improvement</label>
                            <textarea name="improvements" class="form-control form-control-sm" rows="2" placeholder="What needs more work?"></textarea>
                        </div>
                    </div>
                    <div class="modal-footer border-0 pt-0">
                        <button type="button" class="btn btn-light rounded-pill px-4" data-bs-toggle="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary rounded-pill px-4">Submit Assessment</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="../assets/js/main.js"></script>
    <script>
        function reviewSubmission(submissionId, status) {
            if (confirm('Are you sure you want to ' + status + ' this submission?')) {
                window.location.href = 'review-submission.php?id=' + submissionId + '&status=' + status;
            }
        }
    </script>
</body>
</html>
