<?php
session_start();
require_once '../config/config.php';
requireRole(['student']);

$conn = getDBConnection();
$student_id = $_SESSION['student_id'];

// Get all evaluations for student's projects
$stmt = $conn->prepare("
    SELECT e.*, 
           p.title as project_title, p.project_type,
           f.employee_id, f.department,
           fu.name as faculty_name,
           ps.week_number
    FROM evaluations e
    JOIN projects p ON e.project_id = p.id
    JOIN faculty f ON e.faculty_id = f.id
    JOIN users fu ON f.user_id = fu.id
    LEFT JOIN progress_submissions ps ON e.submission_id = ps.id
    WHERE p.student_id = ?
    ORDER BY e.evaluated_at DESC
");
$stmt->execute([$student_id]);
$evaluations = $stmt->fetchAll();

// Calculate statistics
$total_evaluations = count($evaluations);
$avg_marks = 0;
$total_marks = 0;
$total_max_marks = 0;

foreach ($evaluations as $eval) {
    if ($eval['marks'] && $eval['max_marks']) {
        $total_marks += $eval['marks'];
        $total_max_marks += $eval['max_marks'];
    }
}

if ($total_max_marks > 0) {
    $avg_percentage = ($total_marks / $total_max_marks) * 100;
} else {
    $avg_percentage = 0;
}

// Count by evaluation type
$weekly_count = 0;
$midterm_count = 0;
$final_count = 0;

foreach ($evaluations as $eval) {
    switch ($eval['evaluation_type']) {
        case 'weekly':
            $weekly_count++;
            break;
        case 'mid_term':
            $midterm_count++;
            break;
        case 'final':
            $final_count++;
            break;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Evaluations - Student Portal</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="../assets/css/style.css?v=<?php echo time(); ?>">
</head>
<body>
    <?php include 'includes/sidebar.php'; ?>
    <div class="main-content">
        <?php include 'includes/topbar.php'; ?>
        <div class="container-fluid">
            <h2 class="mb-4"><i class="fas fa-star text-warning"></i> My Evaluations</h2>
            
            <!-- Statistics Cards -->
            <div class="row g-3 mb-4">
                <div class="col-md-3">
                    <div class="card border-0 shadow-sm">
                        <div class="card-body">
                            <div class="d-flex align-items-center">
                                <div class="flex-shrink-0">
                                    <i class="fas fa-clipboard-check fa-2x text-primary"></i>
                                </div>
                                <div class="flex-grow-1 ms-3">
                                    <h6 class="mb-0 text-muted">Total Evaluations</h6>
                                    <h3 class="mb-0"><?php echo $total_evaluations; ?></h3>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card border-0 shadow-sm">
                        <div class="card-body">
                            <div class="d-flex align-items-center">
                                <div class="flex-shrink-0">
                                    <i class="fas fa-chart-line fa-2x text-success"></i>
                                </div>
                                <div class="flex-grow-1 ms-3">
                                    <h6 class="mb-0 text-muted">Average Score</h6>
                                    <h3 class="mb-0"><?php echo round($avg_percentage, 1); ?>%</h3>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-2">
                    <div class="card border-0 shadow-sm">
                        <div class="card-body">
                            <div class="d-flex align-items-center">
                                <div class="flex-shrink-0">
                                    <i class="fas fa-calendar-week fa-2x text-info"></i>
                                </div>
                                <div class="flex-grow-1 ms-3">
                                    <h6 class="mb-0 text-muted">Weekly</h6>
                                    <h3 class="mb-0"><?php echo $weekly_count; ?></h3>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-2">
                    <div class="card border-0 shadow-sm">
                        <div class="card-body">
                            <div class="d-flex align-items-center">
                                <div class="flex-shrink-0">
                                    <i class="fas fa-calendar-alt fa-2x text-warning"></i>
                                </div>
                                <div class="flex-grow-1 ms-3">
                                    <h6 class="mb-0 text-muted">Mid-Term</h6>
                                    <h3 class="mb-0"><?php echo $midterm_count; ?></h3>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-2">
                    <div class="card border-0 shadow-sm">
                        <div class="card-body">
                            <div class="d-flex align-items-center">
                                <div class="flex-shrink-0">
                                    <i class="fas fa-trophy fa-2x text-danger"></i>
                                </div>
                                <div class="flex-grow-1 ms-3">
                                    <h6 class="mb-0 text-muted">Final</h6>
                                    <h3 class="mb-0"><?php echo $final_count; ?></h3>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Evaluations List -->
            <?php if (count($evaluations) > 0): ?>
                <?php foreach ($evaluations as $evaluation): ?>
                <div class="card border-0 shadow-sm mb-3">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-8">
                                <div class="d-flex align-items-start mb-3">
                                    <div class="flex-shrink-0">
                                        <div class="avatar-circle bg-primary text-white">
                                            <?php echo strtoupper(substr($evaluation['faculty_name'], 0, 2)); ?>
                                        </div>
                                    </div>
                                    <div class="flex-grow-1 ms-3">
                                        <h5 class="mb-1"><?php echo htmlspecialchars($evaluation['project_title']); ?></h5>
                                        <div class="mb-2">
                                            <span class="badge bg-<?php 
                                                echo $evaluation['evaluation_type'] == 'weekly' ? 'info' : 
                                                    ($evaluation['evaluation_type'] == 'mid_term' ? 'warning' : 'danger'); 
                                            ?>">
                                                <?php echo ucfirst(str_replace('_', ' ', $evaluation['evaluation_type'])); ?>
                                            </span>
                                            <span class="badge bg-secondary">
                                                <?php echo ucfirst($evaluation['project_type']); ?>
                                            </span>
                                            <?php if ($evaluation['week_number']): ?>
                                            <span class="badge bg-light text-dark">
                                                Week <?php echo $evaluation['week_number']; ?>
                                            </span>
                                            <?php endif; ?>
                                        </div>
                                        <small class="text-muted">
                                            <i class="fas fa-user-tie"></i> <?php echo htmlspecialchars($evaluation['faculty_name']); ?> 
                                            (<?php echo htmlspecialchars($evaluation['employee_id']); ?>)
                                            • <i class="fas fa-calendar"></i> <?php echo formatDate($evaluation['evaluated_at']); ?>
                                        </small>
                                    </div>
                                </div>

                                <!-- Feedback Sections -->
                                <?php if ($evaluation['feedback']): ?>
                                <div class="mb-3">
                                    <h6 class="text-primary mb-2"><i class="fas fa-comment-alt"></i> Overall Feedback</h6>
                                    <p class="text-muted mb-0"><?php echo nl2br(htmlspecialchars($evaluation['feedback'])); ?></p>
                                </div>
                                <?php endif; ?>

                                <?php if ($evaluation['strengths']): ?>
                                <div class="mb-3">
                                    <h6 class="text-success mb-2"><i class="fas fa-thumbs-up"></i> Strengths</h6>
                                    <p class="text-muted mb-0"><?php echo nl2br(htmlspecialchars($evaluation['strengths'])); ?></p>
                                </div>
                                <?php endif; ?>

                                <?php if ($evaluation['improvements']): ?>
                                <div class="mb-0">
                                    <h6 class="text-warning mb-2"><i class="fas fa-lightbulb"></i> Areas for Improvement</h6>
                                    <p class="text-muted mb-0"><?php echo nl2br(htmlspecialchars($evaluation['improvements'])); ?></p>
                                </div>
                                <?php endif; ?>
                            </div>

                            <div class="col-md-4">
                                <!-- Score Card -->
                                <div class="card bg-light border-0 h-100">
                                    <div class="card-body text-center">
                                        <?php if ($evaluation['marks'] && $evaluation['max_marks']): ?>
                                            <?php 
                                            $percentage = ($evaluation['marks'] / $evaluation['max_marks']) * 100;
                                            $score_color = $percentage >= 80 ? 'success' : ($percentage >= 60 ? 'warning' : 'danger');
                                            ?>
                                            <h6 class="text-muted mb-3">Score</h6>
                                            <div class="position-relative d-inline-block mb-3">
                                                <svg width="120" height="120" class="circular-progress">
                                                    <circle cx="60" cy="60" r="50" fill="none" stroke="#e9ecef" stroke-width="10"></circle>
                                                    <circle cx="60" cy="60" r="50" fill="none" 
                                                            stroke="<?php echo $percentage >= 80 ? '#28a745' : ($percentage >= 60 ? '#ffc107' : '#dc3545'); ?>" 
                                                            stroke-width="10" 
                                                            stroke-dasharray="<?php echo (314 * $percentage / 100); ?> 314" 
                                                            stroke-linecap="round" 
                                                            transform="rotate(-90 60 60)">
                                                    </circle>
                                                </svg>
                                                <div class="position-absolute top-50 start-50 translate-middle">
                                                    <h2 class="mb-0 text-<?php echo $score_color; ?>">
                                                        <?php echo round($percentage); ?>%
                                                    </h2>
                                                </div>
                                            </div>
                                            <div class="mt-3">
                                                <h4 class="text-<?php echo $score_color; ?> mb-1">
                                                    <?php echo $evaluation['marks']; ?> / <?php echo $evaluation['max_marks']; ?>
                                                </h4>
                                                <small class="text-muted">Marks Obtained</small>
                                            </div>
                                            <div class="mt-3">
                                                <?php if ($percentage >= 80): ?>
                                                    <span class="badge bg-success"><i class="fas fa-trophy"></i> Excellent</span>
                                                <?php elseif ($percentage >= 60): ?>
                                                    <span class="badge bg-warning"><i class="fas fa-star"></i> Good</span>
                                                <?php else: ?>
                                                    <span class="badge bg-danger"><i class="fas fa-exclamation-triangle"></i> Needs Improvement</span>
                                                <?php endif; ?>
                                            </div>
                                        <?php else: ?>
                                            <div class="py-4">
                                                <i class="fas fa-star fa-3x text-muted mb-3"></i>
                                                <p class="text-muted">No marks assigned yet</p>
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            <?php else: ?>
            <div class="card border-0 shadow-sm">
                <div class="card-body text-center py-5">
                    <i class="fas fa-star fa-4x text-muted mb-3"></i>
                    <h5 class="text-muted">No Evaluations Yet</h5>
                    <p class="text-muted">Your faculty evaluations will appear here once they review your work.</p>
                    <a href="progress-reports.php" class="btn btn-primary mt-3">
                        <i class="fas fa-plus"></i> Submit Progress Report
                    </a>
                </div>
            </div>
            <?php endif; ?>
        </div>
    </div>

    <style>
        .avatar-circle {
            width: 60px;
            height: 60px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
            font-weight: bold;
        }
        .circular-progress {
            transform: rotate(-90deg);
        }
    </style>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="../assets/js/main.js"></script>
</body>
</html>

