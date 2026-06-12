<?php
session_start();
require_once '../config/config.php';
requireRole(['admin']);

$conn = getDBConnection();

// Get internship ID
$internship_id = $_GET['id'] ?? null;
if (!$internship_id) {
    $_SESSION['error'] = 'Invalid internship ID.';
    header('Location: internships.php');
    exit;
}

// Fetch internship data
$stmt = $conn->prepare("SELECT i.*, u.name as posted_by_name FROM internships i JOIN users u ON i.posted_by = u.id WHERE i.id = ?");
$stmt->execute([$internship_id]);
$internship = $stmt->fetch();

if (!$internship) {
    $_SESSION['error'] = 'Internship not found.';
    header('Location: internships.php');
    exit;
}

// Get applications count
$stmt = $conn->prepare("SELECT COUNT(*) as count FROM internship_applications WHERE internship_id = ?");
$stmt->execute([$internship_id]);
$applications_count = $stmt->fetch()['count'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>View Internship - Admin Portal</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <?php 
    $pageTitle = 'Internship Details';
    include 'includes/sidebar.php'; 
    ?>
    <div class="main-content">
        <?php include 'includes/topbar.php'; ?>
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-10 offset-md-1">
                    <div class="table-card">
                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <h5><i class="fas fa-briefcase text-primary"></i> Internship Details</h5>
                            <div>
                                <a href="edit-internship.php?id=<?php echo $internship['id']; ?>" class="btn btn-warning">
                                    <i class="fas fa-edit"></i> Edit
                                </a>
                                <a href="internships.php" class="btn btn-outline-secondary">
                                    <i class="fas fa-arrow-left"></i> Back
                                </a>
                            </div>
                        </div>

                        <div class="row mb-4">
                            <div class="col-md-8">
                                <h3><?php echo htmlspecialchars($internship['title']); ?></h3>
                                <h5 class="text-muted"><?php echo htmlspecialchars($internship['company_name']); ?></h5>
                            </div>
                            <div class="col-md-4 text-end">
                                <span class="badge bg-<?php echo $internship['status']=='active'?'success':($internship['status']=='closed'?'danger':'secondary'); ?> fs-6">
                                    <?php echo ucfirst($internship['status']); ?>
                                </span>
                            </div>
                        </div>

                        <div class="row mb-4">
                            <div class="col-md-3">
                                <p class="mb-1"><strong><i class="fas fa-map-marker-alt text-danger"></i> Location</strong></p>
                                <p><?php echo htmlspecialchars($internship['location'] ?? 'Not specified'); ?></p>
                            </div>
                            <div class="col-md-3">
                                <p class="mb-1"><strong><i class="fas fa-clock text-primary"></i> Duration</strong></p>
                                <p><?php echo htmlspecialchars($internship['duration'] ?? 'Not specified'); ?></p>
                            </div>
                            <div class="col-md-3">
                                <p class="mb-1"><strong><i class="fas fa-money-bill-wave text-success"></i> Stipend</strong></p>
                                <p><?php echo htmlspecialchars($internship['stipend'] ?? 'Not specified'); ?></p>
                            </div>
                            <div class="col-md-3">
                                <p class="mb-1"><strong><i class="fas fa-users text-info"></i> Applications</strong></p>
                                <p><?php echo $applications_count; ?></p>
                            </div>
                        </div>

                        <hr>

                        <div class="mb-4">
                            <h6><strong>Description</strong></h6>
                            <p><?php echo nl2br(htmlspecialchars($internship['description'])); ?></p>
                        </div>

                        <?php if ($internship['requirements']): ?>
                        <div class="mb-4">
                            <h6><strong>Requirements</strong></h6>
                            <p><?php echo nl2br(htmlspecialchars($internship['requirements'])); ?></p>
                        </div>
                        <?php endif; ?>

                        <hr>

                        <div class="row">
                            <div class="col-md-4">
                                <p class="mb-1"><strong>Start Date</strong></p>
                                <p><?php echo $internship['start_date'] ? date('M d, Y', strtotime($internship['start_date'])) : 'Not specified'; ?></p>
                            </div>
                            <div class="col-md-4">
                                <p class="mb-1"><strong>End Date</strong></p>
                                <p><?php echo $internship['end_date'] ? date('M d, Y', strtotime($internship['end_date'])) : 'Not specified'; ?></p>
                            </div>
                            <div class="col-md-4">
                                <p class="mb-1"><strong>Application Deadline</strong></p>
                                <p><?php echo $internship['application_deadline'] ? date('M d, Y', strtotime($internship['application_deadline'])) : 'Not specified'; ?></p>
                            </div>
                        </div>

                        <hr>

                        <div class="row">
                            <div class="col-md-6">
                                <p class="mb-1"><strong>Posted By</strong></p>
                                <p><?php echo htmlspecialchars($internship['posted_by_name']); ?></p>
                            </div>
                            <div class="col-md-6">
                                <p class="mb-1"><strong>Posted On</strong></p>
                                <p><?php echo date('M d, Y', strtotime($internship['created_at'])); ?></p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
