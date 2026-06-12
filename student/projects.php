<?php
session_start();
require_once '../config/config.php';
requireRole(['student']);

$conn = getDBConnection();
$studentId = $_SESSION['student_id'];

// Get all projects
$stmt = $conn->prepare("
    SELECT p.*, f.name as faculty_name, u.email as faculty_email
    FROM projects p
    LEFT JOIN faculty fac ON p.faculty_id = fac.id
    LEFT JOIN users f ON fac.user_id = f.id
    LEFT JOIN users u ON fac.user_id = u.id
    WHERE p.student_id = ?
    ORDER BY p.created_at DESC
");
$stmt->execute([$studentId]);
$projects = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Projects - Student Portal</title>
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
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h2 class="mb-1 fw-bold">
                                <i class="fas fa-project-diagram text-primary me-2"></i>My Projects
                            </h2>
                            <p class="text-muted mb-0">View and manage all your project proposals</p>
                        </div>
                        <a href="submit-proposal.php" class="btn btn-primary">
                            <i class="fas fa-plus-circle me-1"></i>Submit New Proposal
                        </a>
                    </div>
                </div>
            </div>

            <?php if (empty($projects)): ?>
                <div class="card border-0 shadow-sm">
                    <div class="card-body text-center py-5">
                        <div class="avatar-xl bg-light rounded-circle d-inline-flex align-items-center justify-content-center mb-3">
                            <i class="fas fa-project-diagram fa-3x text-muted"></i>
                        </div>
                        <h5 class="text-muted mb-2">No Projects Yet</h5>
                        <p class="text-muted mb-4">You haven't submitted any project proposals yet.<br>Get started by submitting your first project!</p>
                        <a href="submit-proposal.php" class="btn btn-primary">
                            <i class="fas fa-plus-circle me-1"></i>Submit Your First Project
                        </a>
                    </div>
                </div>
            <?php else: ?>
                <div class="row g-4">
                    <?php foreach ($projects as $project): ?>
                        <div class="col-lg-6">
                            <div class="card border-0 shadow-sm h-100">
                                <div class="card-body">
                                    <div class="d-flex justify-content-between align-items-start mb-3">
                                        <h5 class="card-title mb-0 fw-bold"><?php echo htmlspecialchars($project['title']); ?></h5>
                                        <?php
                                        $statusColors = [
                                            'proposed' => 'warning',
                                            'approved' => 'success',
                                            'in_progress' => 'info',
                                            'completed' => 'primary',
                                            'rejected' => 'danger'
                                        ];
                                        $color = $statusColors[$project['status']] ?? 'secondary';
                                        ?>
                                        <span class="badge bg-<?php echo $color; ?> bg-opacity-10 text-<?php echo $color; ?> border border-<?php echo $color; ?>">
                                            <?php echo ucfirst(str_replace('_', ' ', $project['status'])); ?>
                                        </span>
                                    </div>
                                    
                                    <p class="card-text text-muted mb-3"><?php echo nl2br(htmlspecialchars(substr($project['description'], 0, 150))); ?>...</p>
                                    
                                    <div class="mb-3">
                                        <span class="badge bg-info bg-opacity-10 text-info border border-info me-2">
                                            <i class="fas fa-tag me-1"></i><?php echo htmlspecialchars(ucfirst($project['project_type'])); ?>
                                        </span>
                                        <span class="badge bg-secondary bg-opacity-10 text-secondary border border-secondary">
                                            <i class="fas fa-calendar me-1"></i><?php echo formatDate($project['created_at']); ?>
                                        </span>
                                    </div>
                                    
                                    <?php if ($project['faculty_name']): ?>
                                        <div class="d-flex align-items-center mb-3">
                                            <div class="avatar-sm bg-primary bg-opacity-10 rounded-circle d-flex align-items-center justify-content-center me-2">
                                                <i class="fas fa-chalkboard-teacher text-primary"></i>
                                            </div>
                                            <div>
                                                <small class="text-muted d-block">Faculty Guide</small>
                                                <span class="fw-semibold"><?php echo htmlspecialchars($project['faculty_name']); ?></span>
                                            </div>
                                        </div>
                                    <?php else: ?>
                                        <div class="alert alert-warning py-2 mb-3">
                                            <i class="fas fa-exclamation-circle me-1"></i>
                                            <small>No faculty guide assigned yet</small>
                                        </div>
                                    <?php endif; ?>
                                    
                                    <a href="project-details.php?id=<?php echo $project['id']; ?>" class="btn btn-outline-primary w-100">
                                        <i class="fas fa-eye me-1"></i>View Details
                                    </a>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="../assets/js/main.js"></script>
</body>
</html>
