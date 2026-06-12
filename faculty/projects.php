<?php
require_once 'includes/init.php';

$stmt = $conn->prepare("SELECT p.*, s.roll_number, u.name as student_name FROM projects p JOIN students s ON p.student_id = s.id JOIN users u ON s.user_id = u.id WHERE p.faculty_id = ? ORDER BY p.created_at DESC");
$stmt->execute([$facultyId]);
$projects = $stmt->fetchAll();

$pageTitle = 'My Projects';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Projects - Faculty Portal</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="../assets/css/style.css?v=<?php echo time(); ?>">
</head>
<body>
    <?php include 'includes/sidebar.php'; ?>

    <!-- Main Content -->
    <div class="main-content">
        <?php include 'includes/topbar.php'; ?>

        <div class="container-fluid">
            <!-- Projects Card -->
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-0 pt-4 pb-3">
                    <div class="d-flex justify-content-between align-items-center">
                        <h5 class="mb-0 fw-bold">
                            <i class="fas fa-project-diagram text-primary me-2"></i>Projects Under My Guidance
                        </h5>
                        <span class="badge bg-primary bg-opacity-10 text-primary border border-primary">
                            <?php echo count($projects); ?> Total
                        </span>
                    </div>
                </div>
                <div class="card-body p-0">
                    <?php if (count($projects) > 0): ?>
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th class="border-0">Student</th>
                                    <th class="border-0">Project Title</th>
                                    <th class="border-0">Type</th>
                                    <th class="border-0">Status</th>
                                    <th class="border-0">Created</th>
                                    <th class="border-0 text-end">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($projects as $proj): ?>
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="avatar-sm bg-primary bg-opacity-10 rounded-circle d-flex align-items-center justify-content-center me-2">
                                                <i class="fas fa-user text-primary"></i>
                                            </div>
                                            <div>
                                                <div class="fw-semibold"><?php echo htmlspecialchars($proj['student_name']); ?></div>
                                                <small class="text-muted"><?php echo htmlspecialchars($proj['roll_number']); ?></small>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="align-middle">
                                        <span class="text-dark"><?php echo htmlspecialchars($proj['title']); ?></span>
                                    </td>
                                    <td class="align-middle">
                                        <span class="badge bg-info bg-opacity-10 text-info border border-info">
                                            <?php echo ucfirst($proj['project_type']); ?>
                                        </span>
                                    </td>
                                    <td class="align-middle">
                                        <?php
                                        $statusColors = [
                                            'proposed' => 'warning',
                                            'approved' => 'success',
                                            'in_progress' => 'info',
                                            'completed' => 'primary',
                                            'rejected' => 'danger'
                                        ];
                                        $color = $statusColors[$proj['status']] ?? 'secondary';
                                        ?>
                                        <span class="badge bg-<?php echo $color; ?> bg-opacity-10 text-<?php echo $color; ?> border border-<?php echo $color; ?>">
                                            <?php echo ucfirst(str_replace('_', ' ', $proj['status'])); ?>
                                        </span>
                                    </td>
                                    <td class="align-middle">
                                        <small class="text-muted"><?php echo formatDate($proj['created_at']); ?></small>
                                    </td>
                                    <td class="align-middle text-end">
                                        <a href="project-details.php?id=<?php echo $proj['id']; ?>" class="btn btn-sm btn-light">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                    <?php else: ?>
                    <div class="text-center py-5">
                        <div class="avatar-xl bg-light rounded-circle d-inline-flex align-items-center justify-content-center mb-3">
                            <i class="fas fa-project-diagram fa-2x text-muted"></i>
                        </div>
                        <h6 class="text-muted">No projects assigned yet</h6>
                        <p class="text-muted small mb-0">Projects will appear here once they are assigned to you</p>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="../assets/js/main.js"></script>
</body>
</html>
