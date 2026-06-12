<?php
session_start();
require_once '../config/config.php';
requireRole(['student']);
$conn = getDBConnection();
$student_id = $_SESSION['student_id'];

// Get student's projects
$stmt = $conn->prepare("SELECT id, title FROM projects WHERE student_id = ? ORDER BY created_at DESC");
$stmt->execute([$student_id]);
$projects = $stmt->fetchAll();

// Get submitted progress reports
$stmt = $conn->prepare("SELECT ps.*, p.title as project_title FROM progress_submissions ps JOIN projects p ON ps.project_id = p.id WHERE p.student_id = ? ORDER BY ps.submitted_at DESC");
$stmt->execute([$student_id]);
$submissions = $stmt->fetchAll();

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['submit_report'])) {
    $project_id = sanitizeInput($_POST['project_id']);
    $week_number = sanitizeInput($_POST['week_number']);
    $work_done = sanitizeInput($_POST['work_done']);
    $challenges_faced = sanitizeInput($_POST['challenges_faced']);
    $next_week_plan = sanitizeInput($_POST['next_week_plan']);
    $hours_worked = sanitizeInput($_POST['hours_worked']);
    
    // Handle file upload
    $attachment_path = null;
    if (isset($_FILES['attachment']) && $_FILES['attachment']['error'] === UPLOAD_ERR_OK) {
        $upload_dir = '../uploads/documents/';
        if (!file_exists($upload_dir)) {
            mkdir($upload_dir, 0777, true);
        }
        
        $file_extension = pathinfo($_FILES['attachment']['name'], PATHINFO_EXTENSION);
        $unique_filename = uniqid() . '_' . time() . '.' . $file_extension;
        $target_file = $upload_dir . $unique_filename;
        
        if (move_uploaded_file($_FILES['attachment']['tmp_name'], $target_file)) {
            $attachment_path = 'uploads/documents/' . $unique_filename;
        }
    }
    
    $stmt = $conn->prepare("INSERT INTO progress_submissions (project_id, week_number, work_done, challenges_faced, next_week_plan, hours_worked, attachments, status) VALUES (?, ?, ?, ?, ?, ?, ?, 'pending')");
    if ($stmt->execute([$project_id, $week_number, $work_done, $challenges_faced, $next_week_plan, $hours_worked, $attachment_path])) {
        $success_message = "Progress report submitted successfully!";
        // Refresh submissions
        $stmt = $conn->prepare("SELECT ps.*, p.title as project_title FROM progress_submissions ps JOIN projects p ON ps.project_id = p.id WHERE p.student_id = ? ORDER BY ps.submitted_at DESC");
        $stmt->execute([$student_id]);
        $submissions = $stmt->fetchAll();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Project Reports - Student Portal</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="../assets/css/style.css?v=<?php echo time(); ?>">
</head>
<body>
    <?php include 'includes/sidebar.php'; ?>
    <div class="main-content">
        <?php include 'includes/topbar.php'; ?>
        <div class="container-fluid">
            <?php if (isset($success_message)): ?>
            <div class="alert alert-success alert-dismissible fade show">
                <i class="fas fa-check-circle"></i> <?php echo $success_message; ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
            <?php endif; ?>
            
            <div class="row">
                <div class="col-md-5">
                    <div class="card border-0 shadow-sm">
                        <div class="card-header bg-white border-0 pt-4 pb-3">
                            <h5 class="mb-0 fw-bold"><i class="fas fa-file-upload text-primary me-2"></i>Submit Project Report</h5>
                        </div>
                        <div class="card-body">
                        <?php if (count($projects) > 0): ?>
                        <form method="POST" enctype="multipart/form-data">
                            <div class="mb-3">
                                <label class="form-label">Select Project *</label>
                                <select name="project_id" class="form-select" required>
                                    <option value="">Choose Project...</option>
                                    <?php foreach ($projects as $proj): ?>
                                    <option value="<?php echo $proj['id']; ?>"><?php echo htmlspecialchars($proj['title']); ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Week Number *</label>
                                <input type="number" name="week_number" class="form-control" required min="1" placeholder="e.g., 1, 2, 3...">
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Work Done This Week *</label>
                                <textarea name="work_done" class="form-control" rows="3" required placeholder="Describe what you accomplished this week..."></textarea>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Challenges Faced</label>
                                <textarea name="challenges_faced" class="form-control" rows="2" placeholder="Any difficulties or obstacles..."></textarea>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Next Week Plan</label>
                                <textarea name="next_week_plan" class="form-control" rows="2" placeholder="What you plan to work on next week..."></textarea>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Hours Worked</label>
                                <input type="number" name="hours_worked" class="form-control" step="0.5" min="0" placeholder="e.g., 20.5">
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Attachment (Optional)</label>
                                <input type="file" name="attachment" class="form-control" accept=".pdf,.doc,.docx,.zip">
                                <small class="text-muted">Accepted formats: PDF, DOC, DOCX, ZIP (Max 10MB)</small>
                            </div>
                            <button type="submit" name="submit_report" class="btn btn-primary w-100">
                                <i class="fas fa-paper-plane"></i> Submit Report
                            </button>
                        </div>
                        <?php else: ?>
                        <div class="text-center py-4">
                            <div class="avatar-lg bg-light rounded-circle d-inline-flex align-items-center justify-content-center mb-3">
                                <i class="fas fa-project-diagram fa-2x text-muted"></i>
                            </div>
                            <p class="text-muted mb-3">No projects found. Please submit a project proposal first.</p>
                            <a href="submit-proposal.php" class="btn btn-primary">
                                <i class="fas fa-plus me-1"></i>Submit Proposal
                            </a>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>
                <div class="col-md-7">
                    <div class="card border-0 shadow-sm">
                        <div class="card-header bg-white border-0 pt-4 pb-3">
                            <h5 class="mb-0 fw-bold"><i class="fas fa-list text-success me-2"></i>My Project Reports</h5>
                        </div>
                        <div class="card-body">
                            <?php if (count($submissions) > 0): ?>
                            <div class="table-responsive">
                                <table class="table table-hover mb-0">
                                    <thead class="table-light">
                                        <tr>
                                            <th class="border-0">Project</th>
                                            <th class="border-0">Week</th>
                                            <th class="border-0">Status</th>
                                            <th class="border-0">Submitted</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($submissions as $sub): ?>
                                        <tr>
                                            <td class="align-middle"><?php echo htmlspecialchars($sub['project_title']); ?></td>
                                            <td class="align-middle"><span class="badge bg-secondary bg-opacity-10 text-secondary border border-secondary">Week <?php echo $sub['week_number']; ?></span></td>
                                            <td class="align-middle">
                                                <?php
                                                $color = $sub['status']=='reviewed'?'success':'warning';
                                                ?>
                                                <span class="badge bg-<?php echo $color; ?> bg-opacity-10 text-<?php echo $color; ?> border border-<?php echo $color; ?>"><?php echo ucfirst($sub['status']); ?></span>
                                            </td>
                                            <td class="align-middle"><?php echo formatDate($sub['submitted_at']); ?></td>
                                        </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                            <?php else: ?>
                            <div class="text-center py-5">
                                <div class="avatar-lg bg-light rounded-circle d-inline-flex align-items-center justify-content-center mb-3">
                                    <i class="fas fa-file-alt fa-2x text-muted"></i>
                                </div>
                                <p class="text-muted mb-0">No progress reports submitted yet</p>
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
