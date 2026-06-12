<?php
require_once 'includes/init.php';

// Get all evaluations given by this faculty
$stmt = $conn->prepare("
    SELECT 
        e.*, 
        p.title as project_title,
        p.id as project_id,
        s.roll_number,
        u.name as student_name
    FROM evaluations e
    JOIN projects p ON e.project_id = p.id
    JOIN students s ON p.student_id = s.id
    JOIN users u ON s.user_id = u.id
    WHERE e.faculty_id = ?
    ORDER BY e.evaluated_at DESC
");
$stmt->execute([$facultyId]);
$evaluations = $stmt->fetchAll();

// Calculate statistics
$totalEvaluations = count($evaluations);
$avgMarks = $totalEvaluations > 0 ? array_sum(array_column($evaluations, 'marks')) / $totalEvaluations : 0;
$highMarks = count(array_filter($evaluations, function($e) { return $e['marks'] >= 75; }));
$lowMarks = count(array_filter($evaluations, function($e) { return $e['marks'] < 50; }));

$pageTitle = 'Evaluations';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Evaluations - Faculty Portal</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="../assets/css/style.css?v=<?php echo time(); ?>">
</head>
<body>
    <?php include 'includes/sidebar.php'; ?>

    <!-- Main Content -->
    <div class="main-content">
        <?php include 'includes/topbar.php'; ?>

        <!-- Content Container -->
        <div class="container-fluid">
            <!-- Statistics Cards -->
            <div class="row g-4 mb-4">
                <div class="col-xl-3 col-md-6">
                    <div class="card border-0 shadow-sm h-100">
                        <div class="card-body">
                            <div class="d-flex align-items-center">
                                <div class="flex-shrink-0">
                                    <div class="avatar-icon rounded-circle bg-primary bg-opacity-10 p-3">
                                        <i class="fas fa-star fa-2x text-primary"></i>
                                    </div>
                                </div>
                                <div class="flex-grow-1 ms-3">
                                    <p class="text-muted mb-1 small">Total Evaluations</p>
                                    <h3 class="mb-0 fw-bold"><?php echo $totalEvaluations; ?></h3>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-xl-3 col-md-6">
                    <div class="card border-0 shadow-sm h-100">
                        <div class="card-body">
                            <div class="d-flex align-items-center">
                                <div class="flex-shrink-0">
                                    <div class="avatar-icon rounded-circle bg-success bg-opacity-10 p-3">
                                        <i class="fas fa-chart-line fa-2x text-success"></i>
                                    </div>
                                </div>
                                <div class="flex-grow-1 ms-3">
                                    <p class="text-muted mb-1 small">Average Marks</p>
                                    <h3 class="mb-0 fw-bold"><?php echo number_format($avgMarks ?? 0, 1); ?>%</h3>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-xl-3 col-md-6">
                    <div class="card border-0 shadow-sm h-100">
                        <div class="card-body">
                            <div class="d-flex align-items-center">
                                <div class="flex-shrink-0">
                                    <div class="avatar-icon rounded-circle bg-info bg-opacity-10 p-3">
                                        <i class="fas fa-trophy fa-2x text-info"></i>
                                    </div>
                                </div>
                                <div class="flex-grow-1 ms-3">
                                    <p class="text-muted mb-1 small">High Performers</p>
                                    <h3 class="mb-0 fw-bold"><?php echo $highMarks; ?></h3>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-xl-3 col-md-6">
                    <div class="card border-0 shadow-sm h-100">
                        <div class="card-body">
                            <div class="d-flex align-items-center">
                                <div class="flex-shrink-0">
                                    <div class="avatar-icon rounded-circle bg-warning bg-opacity-10 p-3">
                                        <i class="fas fa-exclamation-triangle fa-2x text-warning"></i>
                                    </div>
                                </div>
                                <div class="flex-grow-1 ms-3">
                                    <p class="text-muted mb-1 small">Need Attention</p>
                                    <h3 class="mb-0 fw-bold"><?php echo $lowMarks; ?></h3>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Evaluations List -->
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-0 pt-4 pb-3">
                    <div class="d-flex justify-content-between align-items-center">
                        <h5 class="mb-0 fw-bold">
                            <i class="fas fa-star text-success me-2"></i>Evaluation History
                        </h5>
                        <a href="add-evaluation.php" class="btn btn-sm btn-primary">
                            <i class="fas fa-plus me-1"></i>Add Evaluation
                        </a>
                    </div>
                </div>
                <div class="card-body p-0">
                    <?php if (count($evaluations) > 0): ?>
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th class="border-0">Student</th>
                                    <th class="border-0">Project</th>
                                    <th class="border-0">Marks</th>
                                    <th class="border-0">Evaluated On</th>
                                    <th class="border-0 text-end">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($evaluations as $evaluation): ?>
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="avatar-sm bg-success bg-opacity-10 rounded-circle d-flex align-items-center justify-content-center me-2">
                                                <i class="fas fa-user text-success"></i>
                                            </div>
                                            <div>
                                                <div class="fw-semibold"><?php echo htmlspecialchars($evaluation['student_name']); ?></div>
                                                <small class="text-muted"><?php echo htmlspecialchars($evaluation['roll_number']); ?></small>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="align-middle">
                                        <a href="project-details.php?id=<?php echo $evaluation['project_id']; ?>">
                                            <?php echo htmlspecialchars($evaluation['project_title']); ?>
                                        </a>
                                    </td>
                                    <td class="align-middle">
                                        <?php
                                        $marksColor = $evaluation['marks'] >= 75 ? 'success' : 
                                            ($evaluation['marks'] >= 50 ? 'warning' : 'danger');
                                        ?>
                                        <span class="badge bg-<?php echo $marksColor; ?> bg-opacity-10 text-<?php echo $marksColor; ?> border border-<?php echo $marksColor; ?>" style="font-size: 0.9rem;">
                                            <?php echo $evaluation['marks']; ?>/100
                                        </span>
                                    </td>
                                    <td class="align-middle">
                                        <small class="text-muted"><?php echo date('d M Y', strtotime($evaluation['evaluated_at'])); ?></small>
                                    </td>
                                    <td class="align-middle text-end">
                                        <button type="button" class="btn btn-sm btn-light view-evaluation-btn" 
                                                data-evaluation-id="<?php echo $evaluation['id']; ?>">
                                            <i class="fas fa-eye"></i>
                                        </button>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                    <?php else: ?>
                    <div class="text-center py-5">
                        <div class="avatar-xl bg-light rounded-circle d-inline-flex align-items-center justify-content-center mb-3">
                            <i class="fas fa-star fa-2x text-muted"></i>
                        </div>
                        <h6 class="text-muted">No evaluations yet</h6>
                        <p class="text-muted small mb-3">Evaluations you provide to students will appear here</p>
                        <a href="add-evaluation.php" class="btn btn-primary">
                            <i class="fas fa-plus me-1"></i>Add Your First Evaluation
                        </a>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <!-- Evaluation Modals -->
    <?php if (count($evaluations) > 0): ?>
        <?php foreach ($evaluations as $evaluation): ?>
        <div class="modal fade" id="viewEvaluationModal<?php echo $evaluation['id']; ?>" tabindex="-1" aria-labelledby="modalLabel<?php echo $evaluation['id']; ?>" aria-hidden="true">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="modalLabel<?php echo $evaluation['id']; ?>">Evaluation Details</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <p><strong>Student:</strong> <?php echo htmlspecialchars($evaluation['student_name']); ?></p>
                                <p><strong>Roll Number:</strong> <?php echo htmlspecialchars($evaluation['roll_number']); ?></p>
                            </div>
                            <div class="col-md-6">
                                <p><strong>Project:</strong> <?php echo htmlspecialchars($evaluation['project_title']); ?></p>
                                <p><strong>Date:</strong> <?php echo date('d M Y', strtotime($evaluation['evaluated_at'])); ?></p>
                            </div>
                        </div>
                        <hr>
                        <div class="mb-3">
                            <h6>Marks Awarded</h6>
                            <h3 class="text-primary"><?php echo $evaluation['marks']; ?>/100</h3>
                        </div>
                        <div class="mb-3">
                            <h6>Feedback</h6>
                            <p><?php echo nl2br(htmlspecialchars($evaluation['feedback'])); ?></p>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    </div>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    <?php endif; ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="../assets/js/main.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const viewButtons = document.querySelectorAll('.view-evaluation-btn');
            
            viewButtons.forEach(function(button) {
                button.addEventListener('click', function(e) {
                    e.preventDefault();
                    e.stopPropagation();
                    
                    const evaluationId = this.getAttribute('data-evaluation-id');
                    const modalId = 'viewEvaluationModal' + evaluationId;
                    const modalElement = document.getElementById(modalId);
                    
                    if (modalElement) {
                        const modal = new bootstrap.Modal(modalElement, {
                            backdrop: true,
                            keyboard: true
                        });
                        modal.show();
                    }
                });
            });
        });
    </script>
</body>
</html>
