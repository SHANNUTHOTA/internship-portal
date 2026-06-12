<?php
session_start();
require_once '../config/config.php';
requireRole(['student']);

$conn = getDBConnection();
$studentId = $_SESSION['student_id'];

// Get all applications
$stmt = $conn->prepare("
    SELECT ia.*, i.title, i.company_name, i.location, i.duration, i.stipend
    FROM internship_applications ia
    JOIN internships i ON ia.internship_id = i.id
    WHERE ia.student_id = ?
    ORDER BY ia.applied_at DESC
");
$stmt->execute([$studentId]);
$applications = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Applications - Student Portal</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="../assets/css/style.css?v=<?php echo time(); ?>">
</head>
<body>
    <?php include 'includes/sidebar.php'; ?>
    
    <div class="main-content">
        <?php include 'includes/topbar.php'; ?>
        
        <div class="container-fluid">
            <!-- Page Header -->
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-body">
                    <h2 class="mb-1 fw-bold"><i class="fas fa-file-alt text-success me-2"></i>My Applications</h2>
                    <p class="text-muted mb-0 small">Track your internship applications</p>
                </div>
            </div>

            <?php if (empty($applications)): ?>
                <div class="card border-0 shadow-sm">
                    <div class="card-body text-center py-5">
                        <div class="avatar-xl bg-light rounded-circle d-inline-flex align-items-center justify-content-center mb-3">
                            <i class="fas fa-file-alt fa-3x text-muted"></i>
                        </div>
                        <h5 class="text-muted mb-2">No Applications Yet</h5>
                        <p class="text-muted mb-4">You haven't applied to any internships yet</p>
                        <a href="internships.php" class="btn btn-primary">
                            <i class="fas fa-briefcase me-1"></i>Browse Internships
                        </a>
                    </div>
                </div>
            <?php else: ?>
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-white border-0 pt-4 pb-3">
                        <h5 class="mb-0 fw-bold"><i class="fas fa-list text-primary me-2"></i>Application History</h5>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th class="border-0">Internship</th>
                                        <th class="border-0">Company</th>
                                        <th class="border-0">Location</th>
                                        <th class="border-0">Status</th>
                                        <th class="border-0">Applied On</th>
                                        <th class="border-0 text-end">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($applications as $app): ?>
                                        <tr>
                                            <td class="align-middle"><strong><?php echo htmlspecialchars($app['title']); ?></strong></td>
                                            <td class="align-middle"><?php echo htmlspecialchars($app['company_name']); ?></td>
                                            <td class="align-middle"><?php echo htmlspecialchars($app['location']); ?></td>
                                            <td class="align-middle">
                                                <?php
                                                $statusColors = [
                                                    'pending' => 'warning',
                                                    'approved' => 'success',
                                                    'rejected' => 'danger',
                                                    'withdrawn' => 'secondary'
                                                ];
                                                $color = $statusColors[$app['status']] ?? 'secondary';
                                                ?>
                                                <span class="badge bg-<?php echo $color; ?> bg-opacity-10 text-<?php echo $color; ?> border border-<?php echo $color; ?>">
                                                    <?php echo ucfirst($app['status']); ?>
                                                </span>
                                            </td>
                                            <td class="align-middle"><?php echo formatDate($app['applied_at']); ?></td>
                                            <td class="align-middle text-end">
                                                <a href="application-details.php?id=<?php echo $app['id']; ?>" class="btn btn-sm btn-light">
                                                    <i class="fas fa-eye"></i>
                                                </a>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="../assets/js/main.js"></script>
</body>
</html>
