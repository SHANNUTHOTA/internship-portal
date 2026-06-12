<?php
session_start();
require_once '../config/config.php';
requireRole(['admin']);
$conn = getDBConnection();

// Get all internships
$stmt = $conn->query("SELECT i.*, u.name as posted_by_name FROM internships i JOIN users u ON i.posted_by = u.id ORDER BY i.created_at DESC");
$internships = $stmt->fetchAll();

// Get statistics
$stmt = $conn->query("SELECT COUNT(*) as count FROM internships WHERE status = 'active'");
$activeCount = $stmt->fetch()['count'];

$stmt = $conn->query("SELECT COUNT(*) as count FROM internships WHERE status = 'closed'");
$closedCount = $stmt->fetch()['count'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Internships - Admin Portal</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="../assets/css/style.css?v=2.0">
</head>
<body>
    <?php 
    $pageTitle = 'Manage Internships';
    include 'includes/sidebar.php'; 
    ?>
    <div class="main-content">
        <?php include 'includes/topbar.php'; ?>
        
        <!-- Statistics Cards -->
        <div class="row g-3 mb-4">
            <div class="col-md-4">
                <div class="card border-0 shadow-sm">
                    <div class="card-body">
                        <div class="d-flex align-items-center">
                            <div class="flex-shrink-0">
                                <i class="fas fa-briefcase fa-2x text-primary"></i>
                            </div>
                            <div class="flex-grow-1 ms-3">
                                <h6 class="mb-0 text-muted">Total Internships</h6>
                                <h3 class="mb-0"><?php echo count($internships); ?></h3>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card border-0 shadow-sm">
                    <div class="card-body">
                        <div class="d-flex align-items-center">
                            <div class="flex-shrink-0">
                                <i class="fas fa-check-circle fa-2x text-success"></i>
                            </div>
                            <div class="flex-grow-1 ms-3">
                                <h6 class="mb-0 text-muted">Active</h6>
                                <h3 class="mb-0"><?php echo $activeCount; ?></h3>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card border-0 shadow-sm">
                    <div class="card-body">
                        <div class="d-flex align-items-center">
                            <div class="flex-shrink-0">
                                <i class="fas fa-times-circle fa-2x text-danger"></i>
                            </div>
                            <div class="flex-grow-1 ms-3">
                                <h6 class="mb-0 text-muted">Closed</h6>
                                <h3 class="mb-0"><?php echo $closedCount; ?></h3>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="container-fluid">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-0 pt-4 pb-3">
                    <div class="d-flex justify-content-between align-items-center">
                        <h5 class="mb-0 fw-bold"><i class="fas fa-briefcase text-primary me-2"></i>All Internships</h5>
                        <a href="add-internship.php" class="btn btn-primary"><i class="fas fa-plus me-1"></i>Post Internship</a>
                    </div>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th class="border-0">Title</th>
                                    <th class="border-0">Company</th>
                                    <th class="border-0">Location</th>
                                    <th class="border-0">Duration</th>
                                    <th class="border-0">Status</th>
                                    <th class="border-0">Posted By</th>
                                    <th class="border-0 text-end">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($internships as $internship): ?>
                                <tr>
                                    <td class="align-middle"><strong><?php echo htmlspecialchars($internship['title']); ?></strong></td>
                                    <td class="align-middle"><?php echo htmlspecialchars($internship['company_name']); ?></td>
                                    <td class="align-middle"><?php echo htmlspecialchars($internship['location'] ?? 'Not specified'); ?></td>
                                    <td class="align-middle"><?php echo htmlspecialchars($internship['duration'] ?? 'N/A'); ?></td>
                                    <td class="align-middle">
                                        <?php
                                        $statusColors = ['active' => 'success', 'closed' => 'danger'];
                                        $color = $statusColors[$internship['status']] ?? 'secondary';
                                        ?>
                                        <span class="badge bg-<?php echo $color; ?> bg-opacity-10 text-<?php echo $color; ?> border border-<?php echo $color; ?>">
                                            <?php echo ucfirst($internship['status']); ?>
                                        </span>
                                    </td>
                                    <td class="align-middle"><?php echo htmlspecialchars($internship['posted_by_name']); ?></td>
                                    <td class="align-middle text-end">
                                        <div class="btn-group" role="group">
                                            <a href="view-internship.php?id=<?php echo $internship['id']; ?>" class="btn btn-sm btn-outline-primary" title="View Details">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            <a href="edit-internship.php?id=<?php echo $internship['id']; ?>" class="btn btn-sm btn-outline-warning" title="Edit">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                        <?php endforeach; ?>
                        <?php if (empty($internships)): ?>
                        <tr>
                            <td colspan="7" class="text-center text-muted">No internships posted yet</td>
                        </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
