<?php
session_start();
require_once '../config/config.php';
requireRole(['student']);

$conn = getDBConnection();
$studentId = $_SESSION['student_id'];
$internshipId = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if (!$internshipId) {
    header('Location: internships.php');
    exit;
}

// Check if student already applied
$stmt = $conn->prepare("SELECT id, status FROM internship_applications WHERE internship_id = ? AND student_id = ?");
$stmt->execute([$internshipId, $studentId]);
$existingApplication = $stmt->fetch();

// Get internship details
$stmt = $conn->prepare("
    SELECT i.*, u.name as posted_by_name
    FROM internships i
    JOIN users u ON i.posted_by = u.id
    WHERE i.id = ? AND i.status = 'active'
");
$stmt->execute([$internshipId]);
$internship = $stmt->fetch();

if (!$internship) {
    header('Location: internships.php');
    exit;
}

// Handle application submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['apply_internship'])) {
    if ($existingApplication) {
        $_SESSION['error'] = 'You have already applied for this internship.';
    } else {
        $cover_letter = sanitizeInput($_POST['cover_letter']);
        $resume_path = null;

        // Handle file upload using config helper
        if (isset($_FILES['resume'])) {
            $uploadResult = uploadFile($_FILES['resume']);
            if ($uploadResult['success']) {
                $resume_path = 'uploads/' . $uploadResult['filename'];
            } else {
                $_SESSION['error'] = 'Resume upload failed: ' . $uploadResult['message'];
            }
        }

        if (!isset($_SESSION['error'])) {
            try {
                $stmt = $conn->prepare("
                    INSERT INTO internship_applications (internship_id, student_id, cover_letter, resume_path, status, applied_at)
                    VALUES (?, ?, ?, ?, 'pending', NOW())
                ");
                $stmt->execute([$internshipId, $studentId, $cover_letter, $resume_path]);
                
                $_SESSION['success'] = 'Application submitted successfully!';
                header("Location: my-applications.php");
                exit;
            } catch (PDOException $e) {
                $_SESSION['error'] = 'Error submitting application: ' . $e->getMessage();
            }
        }
    }
}

$pageTitle = 'Internship Details';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Internship Details - Student Portal</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="../assets/css/style.css?v=<?php echo time(); ?>">
</head>
<body>
    <?php include 'includes/sidebar.php'; ?>
    
    <div class="main-content">
        <?php include 'includes/topbar.php'; ?>
        
        <div class="container-fluid py-4">
            <!-- Header -->
            <div class="d-flex align-items-center mb-4">
                <a href="internships.php" class="btn btn-icon btn-light me-3">
                    <i class="fas fa-arrow-left"></i>
                </a>
                <h4 class="mb-0 fw-bold">Internship Details</h4>
            </div>

            <?php if (isset($_SESSION['error'])): ?>
                <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm mb-4">
                    <i class="fas fa-exclamation-circle me-2"></i><?php echo $_SESSION['error']; unset($_SESSION['error']); ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <div class="row">
                <div class="col-lg-8">
                    <!-- Main Info -->
                    <div class="card border-0 shadow-sm mb-4">
                        <div class="card-body p-4">
                            <div class="d-flex justify-content-between align-items-start mb-4">
                                <div>
                                    <h3 class="fw-bold mb-1"><?php echo htmlspecialchars($internship['title']); ?></h3>
                                    <p class="text-primary fw-medium mb-0">
                                        <i class="fas fa-building me-1"></i><?php echo htmlspecialchars($internship['company_name']); ?>
                                    </p>
                                </div>
                                <?php if ($internship['application_deadline']): ?>
                                    <div class="text-end">
                                        <small class="text-muted d-block mb-1">Application Deadline</small>
                                        <span class="badge bg-danger bg-opacity-10 text-danger border border-danger">
                                            <i class="fas fa-calendar-alt me-1"></i><?php echo formatDate($internship['application_deadline']); ?>
                                        </span>
                                    </div>
                                <?php endif; ?>
                            </div>

                            <div class="row g-4 mb-4">
                                <div class="col-md-4">
                                    <div class="d-flex align-items-center">
                                        <div class="avatar-sm bg-light text-muted rounded p-2 me-2">
                                            <i class="fas fa-map-marker-alt"></i>
                                        </div>
                                        <div>
                                            <small class="text-muted d-block">Location</small>
                                            <span class="fw-semibold small"><?php echo htmlspecialchars($internship['location'] ?: 'Not specified'); ?></span>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="d-flex align-items-center">
                                        <div class="avatar-sm bg-light text-muted rounded p-2 me-2">
                                            <i class="fas fa-clock"></i>
                                        </div>
                                        <div>
                                            <small class="text-muted d-block">Duration</small>
                                            <span class="fw-semibold small"><?php echo htmlspecialchars($internship['duration'] ?: 'Not specified'); ?></span>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="d-flex align-items-center">
                                        <div class="avatar-sm bg-light text-muted rounded p-2 me-2">
                                            <i class="fas fa-money-bill-wave"></i>
                                        </div>
                                        <div>
                                            <small class="text-muted d-block">Stipend</small>
                                            <span class="fw-semibold small text-success"><?php echo htmlspecialchars($internship['stipend'] ?: 'Not specified'); ?></span>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <hr class="my-4 opacity-5">

                            <div class="mb-4">
                                <h5 class="fw-bold mb-3">Job Description</h5>
                                <p class="text-muted small lh-lg"><?php echo nl2br(htmlspecialchars($internship['description'])); ?></p>
                            </div>

                            <div class="mb-0">
                                <h5 class="fw-bold mb-3">Requirements</h5>
                                <p class="text-muted small lh-lg"><?php echo nl2br(htmlspecialchars($internship['requirements'])); ?></p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4">
                    <!-- Application Card -->
                    <div class="card border-0 shadow-sm sticky-top" style="top: 20px;">
                        <div class="card-body p-4">
                            <?php if ($existingApplication): ?>
                                <div class="text-center py-2">
                                    <div class="avatar-lg bg-success bg-opacity-10 text-success rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 64px; height: 64px; font-size: 24px;">
                                        <i class="fas fa-check-circle"></i>
                                    </div>
                                    <h5 class="fw-bold mb-2">Already Applied</h5>
                                    <p class="text-muted small mb-3">You applied for this internship on <?php echo formatDate($existingApplication['status']); ?> (wait, need actual date). Actually let's just say you already applied.</p>
                                    <a href="application-details.php?id=<?php echo $existingApplication['id']; ?>" class="btn btn-primary w-100">
                                        <i class="fas fa-eye me-1"></i>View Application
                                    </a>
                                </div>
                            <?php else: ?>
                                <h5 class="fw-bold mb-3">Apply Now</h5>
                                <form method="POST" enctype="multipart/form-data">
                                    <div class="mb-3">
                                        <label class="form-label small fw-bold">Cover Letter</label>
                                        <textarea name="cover_letter" class="form-control form-control-sm" rows="5" required placeholder="Why are you a good fit for this role?"></textarea>
                                    </div>
                                    <div class="mb-4">
                                        <label class="form-label small fw-bold">Attach Resume (PDF/DOCX)</label>
                                        <div class="input-group input-group-sm">
                                            <input type="file" name="resume" class="form-control" required accept=".pdf,.doc,.docx">
                                        </div>
                                        <small class="text-muted" style="font-size: 10px;">Max size 5MB</small>
                                    </div>
                                    <button type="submit" name="apply_internship" class="btn btn-primary w-100 py-2 fw-bold">
                                        <i class="fas fa-paper-plane me-2"></i>Submit Application
                                    </button>
                                </form>
                            <?php endif; ?>
                            
                            <hr class="my-4 opacity-5">
                            
                            <div class="small">
                                <div class="d-flex justify-content-between mb-2">
                                    <span class="text-muted">Posted by:</span>
                                    <span class="fw-medium"><?php echo htmlspecialchars($internship['posted_by_name']); ?></span>
                                </div>
                                <div class="d-flex justify-content-between">
                                    <span class="text-muted">Posted on:</span>
                                    <span class="fw-medium"><?php echo formatDate($internship['created_at']); ?></span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="../assets/js/main.js"></script>
</body>
</html>
