<?php
session_start();
require_once '../config/config.php';
requireRole(['student']);

$conn = getDBConnection();
$studentId = $_SESSION['student_id'];
$applicationId = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if (!$applicationId) {
    header('Location: my-applications.php');
    exit;
}

// Get application and internship details
$stmt = $conn->prepare("
    SELECT ia.*, i.title, i.company_name, i.description, i.requirements, i.location, 
           i.duration, i.stipend, i.start_date, i.end_date, i.application_deadline,
           u.name as reviewer_name
    FROM internship_applications ia
    JOIN internships i ON ia.internship_id = i.id
    LEFT JOIN users u ON ia.reviewed_by = u.id
    WHERE ia.id = ? AND ia.student_id = ?
");
$stmt->execute([$applicationId, $studentId]);
$application = $stmt->fetch();

if (!$application) {
    header('Location: my-applications.php');
    exit;
}

// Handle application withdrawal
if (isset($_POST['withdraw_application'])) {
    if ($application['status'] == 'pending') {
        $stmt = $conn->prepare("UPDATE internship_applications SET status = 'withdrawn' WHERE id = ? AND student_id = ?");
        if ($stmt->execute([$applicationId, $studentId])) {
            $_SESSION['success'] = "Application withdrawn successfully.";
            header("Location: application-details.php?id=" . $applicationId);
            exit;
        }
    }
}

$pageTitle = 'Application Details';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Application Details - Student Portal</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="../assets/css/style.css?v=<?php echo time(); ?>">
</head>
<body>
    <?php include 'includes/sidebar.php'; ?>
    
    <div class="main-content">
        <?php include 'includes/topbar.php'; ?>
        
        <div class="container-fluid py-4">
            <?php if (isset($_SESSION['success'])): ?>
                <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm mb-4" role="alert">
                    <i class="fas fa-check-circle me-2"></i><?php echo $_SESSION['success']; unset($_SESSION['success']); ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>

            <!-- Header -->
            <div class="d-flex align-items-center mb-4">
                <a href="my-applications.php" class="btn btn-icon btn-light me-3">
                    <i class="fas fa-arrow-left"></i>
                </a>
                <h4 class="mb-0 fw-bold">Application Details</h4>
            </div>

            <div class="row">
                <!-- Main Details -->
                <div class="col-lg-8">
                    <!-- Status Card -->
                    <div class="card border-0 shadow-sm mb-4 overflow-hidden">
                        <?php
                        $statusMeta = [
                            'pending' => ['color' => 'warning', 'icon' => 'clock', 'text' => 'Under Review'],
                            'approved' => ['color' => 'success', 'icon' => 'check-circle', 'text' => 'Accepted'],
                            'rejected' => ['color' => 'danger', 'icon' => 'times-circle', 'text' => 'Not Selected'],
                            'withdrawn' => ['color' => 'secondary', 'icon' => 'arrow-circle-left', 'text' => 'Withdrawn']
                        ];
                        $meta = $statusMeta[$application['status']] ?? $statusMeta['pending'];
                        ?>
                        <div class="card-body p-4 border-start border-4 border-<?php echo $meta['color']; ?>">
                            <div class="d-flex align-items-center justify-content-between">
                                <div class="d-flex align-items-center">
                                    <div class="avatar-sm bg-<?php echo $meta['color']; ?> bg-opacity-10 text-<?php echo $meta['color']; ?> rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 48px; height: 48px; font-size: 20px;">
                                        <i class="fas fa-<?php echo $meta['icon']; ?>"></i>
                                    </div>
                                    <div>
                                        <h5 class="mb-1 fw-bold">Status: <?php echo $meta['text']; ?></h5>
                                        <p class="text-muted small mb-0">Applied on <?php echo formatDate($application['applied_at']); ?></p>
                                    </div>
                                </div>
                                <?php if ($application['status'] == 'pending'): ?>
                                    <form method="POST" onsubmit="return confirm('Withdraw this application?')">
                                        <button type="submit" name="withdraw_application" class="btn btn-outline-danger btn-sm rounded-pill px-3">
                                            Withdraw Application
                                        </button>
                                    </form>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>

                    <!-- Internship Info -->
                    <div class="card border-0 shadow-sm mb-4">
                        <div class="card-header bg-white border-0 pt-4 pb-0">
                            <h5 class="mb-0 fw-bold"><i class="fas fa-briefcase text-primary me-2"></i>Internship Information</h5>
                        </div>
                        <div class="card-body p-4">
                            <h4 class="mb-2 fw-bold text-dark"><?php echo htmlspecialchars($application['title']); ?></h4>
                            <p class="text-primary fw-medium mb-4"><i class="fas fa-building me-1"></i><?php echo htmlspecialchars($application['company_name']); ?></p>
                            
                            <div class="row g-4 mb-4">
                                <div class="col-md-4">
                                    <div class="d-flex align-items-center">
                                        <div class="avatar-sm bg-light text-muted rounded p-2 me-2">
                                            <i class="fas fa-map-marker-alt"></i>
                                        </div>
                                        <div>
                                            <small class="text-muted d-block">Location</small>
                                            <span class="fw-semibold"><?php echo htmlspecialchars($application['location']); ?></span>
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
                                            <span class="fw-semibold"><?php echo htmlspecialchars($application['duration']); ?></span>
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
                                            <span class="fw-semibold text-success"><?php echo htmlspecialchars($application['stipend']); ?></span>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="mb-4">
                                <h6 class="fw-bold mb-2">Description</h6>
                                <p class="text-muted small"><?php echo nl2br(htmlspecialchars($application['description'])); ?></p>
                            </div>

                            <div>
                                <h6 class="fw-bold mb-2">Requirements</h6>
                                <p class="text-muted small mb-0"><?php echo nl2br(htmlspecialchars($application['requirements'])); ?></p>
                            </div>
                        </div>
                    </div>

                    <!-- Your Submission -->
                    <div class="card border-0 shadow-sm mb-4">
                        <div class="card-header bg-white border-0 pt-4 pb-0">
                            <h5 class="mb-0 fw-bold"><i class="fas fa-user-edit text-info me-2"></i>Your Submission</h5>
                        </div>
                        <div class="card-body p-4">
                            <div class="mb-4">
                                <h6 class="fw-semibold mb-2 text-dark">Cover Letter</h6>
                                <div class="bg-light p-3 rounded small text-muted" style="min-height: 100px;">
                                    <?php echo nl2br(htmlspecialchars($application['cover_letter'])); ?>
                                </div>
                            </div>
                            
                            <div>
                                <h6 class="fw-semibold mb-2 text-dark">Attached Resume</h6>
                                <?php if ($application['resume_path']): ?>
                                    <a href="<?php echo APP_URL . '/' . htmlspecialchars($application['resume_path']); ?>" target="_blank" class="btn btn-outline-info d-inline-flex align-items-center p-3 rounded-4 w-100">
                                        <i class="fas fa-file-pdf fa-2x me-3"></i>
                                        <div class="text-start">
                                            <p class="mb-0 fw-bold text-dark">Resume_Application_<?php echo $application['id']; ?>.pdf</p>
                                            <small class="text-muted">Click to view/download</small>
                                        </div>
                                        <i class="fas fa-external-link-alt ms-auto"></i>
                                    </a>
                                <?php else: ?>
                                    <div class="alert alert-warning py-2 mb-0">
                                        <i class="fas fa-exclamation-triangle me-2"></i>No resume was attached to this application.
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Sidebar Details -->
                <div class="col-lg-4">
                    <!-- Review Panel -->
                    <?php if ($application['reviewed_at']): ?>
                        <div class="card border-0 shadow-sm mb-4">
                            <div class="card-header bg-white border-0 pt-4 pb-0">
                                <h5 class="mb-0 fw-bold"><i class="fas fa-clipboard-check text-warning me-2"></i>Review Feedback</h5>
                            </div>
                            <div class="card-body p-4">
                                <div class="d-flex align-items-center mb-3">
                                    <div class="avatar-sm bg-light text-primary rounded-circle d-flex align-items-center justify-content-center me-2" style="width: 32px; height: 32px;">
                                        <i class="fas fa-user-tie small"></i>
                                    </div>
                                    <div>
                                        <small class="text-muted d-block">Reviewed by</small>
                                        <span class="fw-bold small text-dark"><?php echo htmlspecialchars($application['reviewer_name'] ?? 'Administrator'); ?></span>
                                    </div>
                                </div>
                                <div class="p-3 bg-light rounded-3">
                                    <small class="text-muted d-block mb-2"><i class="fas fa-quote-left opacity-25 me-1"></i> Remarks:</small>
                                    <p class="mb-0 small text-dark fst-italic">"<?php echo htmlspecialchars($application['remarks'] ?: 'No specific remarks provided.'); ?>"</p>
                                </div>
                                <small class="text-muted d-block mt-3 text-end" style="font-size: 11px;">
                                    Reviewed on <?php echo date('M d, Y', strtotime($application['reviewed_at'])); ?>
                                </small>
                            </div>
                        </div>
                    <?php endif; ?>

                    <!-- Timeline -->
                    <div class="card border-0 shadow-sm">
                        <div class="card-header bg-white border-0 pt-4 pb-0">
                            <h5 class="mb-0 fw-bold"><i class="fas fa-history text-secondary me-2"></i>Application Timeline</h5>
                        </div>
                        <div class="card-body p-4">
                            <div class="timeline-v2">
                                <div class="timeline-item pb-3 mb-3 border-start pb-4 ps-4 position-relative">
                                    <div class="timeline-dot bg-success"></div>
                                    <div>
                                        <h6 class="mb-1 fw-bold small">Application Submitted</h6>
                                        <p class="mb-0 text-muted" style="font-size: 12px;"><?php echo date('M d, Y - h:i A', strtotime($application['applied_at'])); ?></p>
                                    </div>
                                </div>
                                <?php if ($application['reviewed_at']): ?>
                                    <div class="timeline-item pb-3 mb-3 border-start ps-4 position-relative">
                                        <div class="timeline-dot bg-<?php echo $meta['color']; ?>"></div>
                                        <div>
                                            <h6 class="mb-1 fw-bold small">Review Processed</h6>
                                            <p class="mb-0 text-muted" style="font-size: 12px;"><?php echo date('M d, Y - h:i A', strtotime($application['reviewed_at'])); ?></p>
                                            <span class="badge bg-<?php echo $meta['color']; ?> bg-opacity-10 text-<?php echo $meta['color']; ?> mt-2" style="font-size: 10px;"><?php echo ucfirst($application['status']); ?></span>
                                        </div>
                                    </div>
                                <?php else: ?>
                                    <div class="timeline-item ps-4 position-relative text-muted opacity-50">
                                        <div class="timeline-dot bg-secondary"></div>
                                        <div>
                                            <h6 class="mb-1 fw-bold small">Pending Review</h6>
                                            <p class="mb-0" style="font-size: 12px;">Waiting for coordinator approval</p>
                                        </div>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <style>
    .avatar-sm { width: 40px; height: 40px; }
    .timeline-dot {
        position: absolute;
        width: 12px;
        height: 12px;
        border-radius: 50%;
        left: -6px;
        top: 4px;
        border: 2px solid #fff;
        z-index: 1;
    }
    .timeline-item { border-left: 2px dashed #e2e8f0; }
    .timeline-item:last-child { border-left-color: transparent !important; }
    </style>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="../assets/js/main.js"></script>
</body>
</html>
