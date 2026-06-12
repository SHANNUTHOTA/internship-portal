<?php
session_start();
require_once '../config/config.php';
requireRole(['admin']);
$conn = getDBConnection();

// Handle Status Update
if (isset($_POST['update_status'])) {
    $applicationId = $_POST['application_id'];
    $newStatus = $_POST['status'];
    $remarks = sanitizeInput($_POST['remarks']);
    
    try {
        $stmt = $conn->prepare("
            UPDATE internship_applications 
            SET status = ?, remarks = ?, reviewed_at = NOW(), reviewed_by = ? 
            WHERE id = ?
        ");
        $stmt->execute([$newStatus, $remarks, $_SESSION['user_id'], $applicationId]);
        
        // Notify Student
        $stmt = $conn->prepare("
            INSERT INTO notifications (user_id, title, message, type, related_id)
            SELECT u.id, 'Internship Application Updated', 
            CONCAT('Your application status has been updated to ', ?), 'info', ?
            FROM internship_applications ia
            JOIN students s ON ia.student_id = s.id
            JOIN users u ON s.user_id = u.id
            WHERE ia.id = ?
        ");
        $stmt->execute([$newStatus, $applicationId, $applicationId]);
        
        $_SESSION['success'] = "Application status updated successfully!";
    } catch (PDOException $e) {
        $_SESSION['error'] = "Error updating status: " . $e->getMessage();
    }
    header("Location: internship-applications.php");
    exit;
}

// Get all applications
$stmt = $conn->query("
    SELECT 
        ia.*, 
        i.title as internship_title, 
        i.company_name,
        u.name as student_name,
        s.roll_number,
        s.department
    FROM internship_applications ia
    JOIN internships i ON ia.internship_id = i.id
    JOIN students s ON ia.student_id = s.id
    JOIN users u ON s.user_id = u.id
    ORDER BY ia.applied_at DESC
");
$applications = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Internship Applications - Admin Portal</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="../assets/css/style.css?v=<?php echo time(); ?>">
</head>
<body>
    <?php 
    $pageTitle = 'Internship Applications';
    include 'includes/sidebar.php'; 
    ?>
    
    <div class="main-content">
        <?php include 'includes/topbar.php'; ?>
        
        <div class="container-fluid">
            <?php if (isset($_SESSION['success'])): ?>
                <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm" role="alert">
                    <i class="fas fa-check-circle me-2"></i><?php echo $_SESSION['success']; unset($_SESSION['success']); ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <?php if (isset($_SESSION['error'])): ?>
                <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm" role="alert">
                    <i class="fas fa-exclamation-circle me-2"></i><?php echo $_SESSION['error']; unset($_SESSION['error']); ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
                <div class="card-header bg-white border-0 pt-4 pb-3">
                    <div class="d-flex justify-content-between align-items-center">
                        <h5 class="mb-0 fw-bold"><i class="fas fa-file-signature text-primary me-2"></i>All Registrations</h5>
                        <div class="badge bg-primary bg-opacity-10 text-primary rounded-pill px-3 py-2">
                            Total: <?php echo count($applications); ?>
                        </div>
                    </div>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th class="ps-4 border-0">Student</th>
                                    <th class="border-0">Internship</th>
                                    <th class="border-0">Applied On</th>
                                    <th class="border-0">Status</th>
                                    <th class="border-0 text-end pe-4">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($applications as $app): ?>
                                <tr>
                                    <td class="ps-4">
                                        <div class="d-flex align-items-center">
                                            <div class="avatar-sm bg-primary bg-opacity-10 text-primary rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 40px; height: 40px;">
                                                <?php echo strtoupper(substr($app['student_name'], 0, 1)); ?>
                                            </div>
                                            <div>
                                                <div class="fw-bold mb-0"><?php echo htmlspecialchars($app['student_name']); ?></div>
                                                <small class="text-muted"><?php echo htmlspecialchars($app['roll_number']); ?> | <?php echo htmlspecialchars($app['department']); ?></small>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="fw-semibold text-dark mb-0"><?php echo htmlspecialchars($app['internship_title']); ?></div>
                                        <small class="text-muted"><i class="fas fa-building me-1"></i><?php echo htmlspecialchars($app['company_name']); ?></small>
                                    </td>
                                    <td class="small text-muted">
                                        <?php echo date('d M, Y', strtotime($app['applied_at'])); ?>
                                    </td>
                                    <td>
                                        <?php
                                        $statusMap = [
                                            'pending' => ['bg' => 'warning', 'label' => 'Pending'],
                                            'approved' => ['bg' => 'success', 'label' => 'Approved'],
                                            'rejected' => ['bg' => 'danger', 'label' => 'Rejected'],
                                            'withdrawn' => ['bg' => 'secondary', 'label' => 'Withdrawn']
                                        ];
                                        $config = $statusMap[$app['status']] ?? $statusMap['pending'];
                                        ?>
                                        <span class="badge bg-<?php echo $config['bg']; ?> bg-opacity-10 text-<?php echo $config['bg']; ?> border border-<?php echo $config['bg']; ?> rounded-pill px-3">
                                            <?php echo $config['label']; ?>
                                        </span>
                                    </td>
                                    <td class="text-end pe-4">
                                        <button class="btn btn-sm btn-light rounded-pill px-3 border shadow-none" 
                                                data-bs-toggle="modal" 
                                                data-bs-target="#reviewModal<?php echo $app['id']; ?>">
                                            Review
                                        </button>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                                <?php if (empty($applications)): ?>
                                <tr>
                                    <td colspan="5" class="py-5 text-center">
                                        <div class="text-muted">
                                            <i class="fas fa-folder-open fa-3x mb-3 opacity-25"></i>
                                            <p class="mb-0">No internship applications found.</p>
                                        </div>
                                    </td>
                                </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Modals (Outside Main Content for best rendering) -->
    <?php foreach ($applications as $app): ?>
    <div class="modal fade" id="reviewModal<?php echo $app['id']; ?>" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
                <form action="" method="POST">
                    <div class="modal-header border-0 pt-4 px-4 bg-white">
                        <h5 class="modal-title fw-bold">Review Application</h5>
                        <button type="button" class="btn-close shadow-none" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <input type="hidden" name="application_id" value="<?php echo $app['id']; ?>">
                    <div class="modal-body px-4 pb-4">
                        <div class="text-start mb-4">
                            <h6 class="fw-bold small text-muted text-uppercase mb-3" style="letter-spacing: 0.5px;">Applicant Details</h6>
                            <div class="p-4 bg-light rounded-4 border border-white">
                                <div class="row g-3">
                                    <div class="col-6">
                                        <small class="text-muted d-block mb-1">Student Name</small>
                                        <div class="fw-bold text-dark"><?php echo htmlspecialchars($app['student_name']); ?></div>
                                    </div>
                                    <div class="col-6">
                                        <small class="text-muted d-block mb-1">Department</small>
                                        <div class="fw-bold text-dark"><?php echo htmlspecialchars($app['department']); ?></div>
                                    </div>
                                    <div class="col-12 border-top pt-3 mt-3">
                                        <small class="text-muted d-block mb-1">Applied For</small>
                                        <div class="fw-semibold text-primary"><?php echo htmlspecialchars($app['internship_title']); ?></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="mb-4 text-start">
                            <label class="form-label fw-bold small text-muted text-uppercase mb-2" style="letter-spacing: 0.5px;">Application Status</label>
                            <select name="status" class="form-select border-0 bg-light rounded-3 py-2 px-3 shadow-none" required>
                                <option value="pending" <?php echo $app['status'] == 'pending' ? 'selected' : ''; ?>>Pending Decision</option>
                                <option value="approved" <?php echo $app['status'] == 'approved' ? 'selected' : ''; ?>>Approve Registration</option>
                                <option value="rejected" <?php echo $app['status'] == 'rejected' ? 'selected' : ''; ?>>Reject Application</option>
                            </select>
                        </div>
                        <div class="mb-0 text-start">
                            <label class="form-label fw-bold small text-muted text-uppercase mb-2" style="letter-spacing: 0.5px;">Admin Remarks / Feedback</label>
                            <textarea name="remarks" class="form-control border-0 bg-light rounded-3 py-2 px-3 shadow-none" rows="4" placeholder="Enter feedback for the student performance or registration status..."><?php echo htmlspecialchars($app['remarks'] ?? ''); ?></textarea>
                        </div>
                    </div>
                    <div class="modal-footer border-0 bg-light bg-opacity-50 py-3 px-4">
                        <button type="button" class="btn btn-white border-0 rounded-pill px-4" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" name="update_status" class="btn btn-primary rounded-pill px-4 py-2 fw-semibold">
                            <i class="fas fa-check-circle me-2"></i>Update Application
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <?php endforeach; ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="../assets/js/main.js"></script>
</body>
</html>
