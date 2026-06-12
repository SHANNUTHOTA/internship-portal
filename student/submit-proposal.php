<?php
session_start();
require_once '../config/config.php';
requireRole(['student']);

$conn = getDBConnection();
$studentId = $_SESSION['student_id'];

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = sanitizeInput($_POST['title']);
    $description = sanitizeInput($_POST['description']);
    $objectives = sanitizeInput($_POST['objectives']);
    $technology_stack = sanitizeInput($_POST['technology_stack']);
    $project_type = sanitizeInput($_POST['project_type']);
    
    try {
        $stmt = $conn->prepare("
            INSERT INTO projects (student_id, title, description, objectives, technology_stack, project_type, status, submitted_at)
            VALUES (?, ?, ?, ?, ?, ?, 'proposed', NOW())
        ");
        $stmt->execute([$studentId, $title, $description, $objectives, $technology_stack, $project_type]);
        
        $_SESSION['success'] = 'Project proposal submitted successfully! Waiting for faculty approval.';
        header("Location: projects.php");
        exit();
    } catch(PDOException $e) {
        $_SESSION['error'] = 'Error submitting proposal: ' . $e->getMessage();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Submit Proposal - Student Portal</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="../assets/css/style.css?v=<?php echo time(); ?>">
</head>
<body>
    <?php include 'includes/sidebar.php'; ?>
    
    <div class="main-content">
        <?php include 'includes/topbar.php'; ?>
        
        <div class="container-fluid">
            <h2 class="mb-4"><i class="fas fa-plus-circle text-success"></i> Submit Project Proposal</h2>

            <?php if (isset($_SESSION['error'])): ?>
                <div class="alert alert-danger alert-dismissible fade show">
                    <?php echo $_SESSION['error']; unset($_SESSION['error']); ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <div class="card shadow-sm">
                <div class="card-body">
                    <form method="POST" action="" class="needs-validation" novalidate>
                        <div class="row">
                            <div class="col-md-8 mb-3">
                                <label for="title" class="form-label">Project Title *</label>
                                <input type="text" class="form-control" id="title" name="title" required>
                            </div>
                            <div class="col-md-4 mb-3">
                                <label for="project_type" class="form-label">Project Type *</label>
                                <select class="form-select" id="project_type" name="project_type" required>
                                    <option value="">Select Type</option>
                                    <option value="internship">Internship</option>
                                    <option value="academic">Academic</option>
                                    <option value="research">Research</option>
                                    <option value="industry">Industry</option>
                                </select>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="description" class="form-label">Project Description *</label>
                            <textarea class="form-control" id="description" name="description" rows="4" required></textarea>
                            <small class="text-muted">Provide a detailed description of your project</small>
                        </div>

                        <div class="mb-3">
                            <label for="objectives" class="form-label">Project Objectives *</label>
                            <textarea class="form-control" id="objectives" name="objectives" rows="3" required></textarea>
                            <small class="text-muted">List the main objectives of your project</small>
                        </div>

                        <div class="mb-3">
                            <label for="technology_stack" class="form-label">Technology Stack *</label>
                            <input type="text" class="form-control" id="technology_stack" name="technology_stack" required>
                            <small class="text-muted">e.g., PHP, MySQL, Bootstrap, JavaScript</small>
                        </div>

                        <div class="alert alert-info">
                            <i class="fas fa-info-circle"></i> Your proposal will be reviewed by faculty. You'll be notified once it's approved.
                        </div>

                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-paper-plane"></i> Submit Proposal
                            </button>
                            <a href="projects.php" class="btn btn-outline-secondary">
                                <i class="fas fa-times"></i> Cancel
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="../assets/js/main.js"></script>
    <script>
        // Form validation
        (function() {
            'use strict';
            var forms = document.querySelectorAll('.needs-validation');
            Array.prototype.slice.call(forms).forEach(function(form) {
                form.addEventListener('submit', function(event) {
                    if (!form.checkValidity()) {
                        event.preventDefault();
                        event.stopPropagation();
                    }
                    form.classList.add('was-validated');
                }, false);
            });
        })();
    </script>
</body>
</html>
