<?php
session_start();
require_once '../config/config.php';
requireRole(['faculty']);
$conn = getDBConnection();
$facultyId = $_SESSION['faculty_id'];

// Get applications for students assigned to this faculty
$stmt = $conn->prepare("
    SELECT 
        ia.*, 
        i.title as internship_title, 
        i.company_name,
        u.name as student_name,
        s.roll_number,
        s.department,
        p.id as project_id
    FROM internship_applications ia
    JOIN internships i ON ia.internship_id = i.id
    JOIN students s ON ia.student_id = s.id
    JOIN users u ON s.user_id = u.id
    JOIN projects p ON s.id = p.student_id
    WHERE p.faculty_id = ?
    ORDER BY ia.applied_at DESC
");
$stmt->execute([$facultyId]);
$applications = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Track Student Internships - Faculty Portal</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="../assets/css/style.css?v=<?php echo time(); ?>">
</head>
<body>
    <?php 
    $pageTitle = 'Internship Tracking';
    include 'includes/sidebar.php'; 
    ?>
    
    <div class="main-content">
        <?php include 'includes/topbar.php'; ?>
        
        <div class="container-fluid">
            <div class="card border-0 shadow-sm rounded-4 overflow-hidden mt-2">
                <div class="card-header bg-white border-0 pt-4 pb-3">
                    <div class="d-flex justify-content-between align-items-center">
                        <h5 class="mb-0 fw-bold"><i class="fas fa-user-check text-success me-2"></i>My Students' Internships</h5>
                        <div class="badge bg-success bg-opacity-10 text-success rounded-pill px-3 py-2">
                            Tracking: <?php echo count($applications); ?> Applications
                        </div>
                    </div>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th class="ps-4 border-0">Student</th>
                                    <th class="border-0">Internship Program</th>
                                    <th class="border-0">Application Status</th>
                                    <th class="border-0">Applied On</th>
                                    <th class="border-0 text-end pe-4">Progress</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($applications as $app): ?>
                                <tr>
                                    <td class="ps-4">
                                        <div class="d-flex align-items-center">
                                            <div class="avatar-sm bg-info bg-opacity-10 text-info rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 40px; height: 40px;">
                                                <?php echo strtoupper(substr($app['student_name'], 0, 1)); ?>
                                            </div>
                                            <div>
                                                <div class="fw-bold mb-0"><?php echo htmlspecialchars($app['student_name']); ?></div>
                                                <small class="text-muted"><?php echo htmlspecialchars($app['roll_number']); ?></small>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="fw-semibold text-dark mb-0"><?php echo htmlspecialchars($app['internship_title']); ?></div>
                                        <small class="text-muted"><i class="fas fa-certificate me-1 text-primary"></i><?php echo htmlspecialchars($app['company_name']); ?></small>
                                    </td>
                                    <td>
                                        <?php
                                        $statusMap = [
                                            'pending' => ['bg' => 'warning', 'label' => 'Review Pending'],
                                            'approved' => ['bg' => 'success', 'label' => 'Approved'],
                                            'rejected' => ['bg' => 'danger', 'label' => 'Rejected'],
                                            'withdrawn' => ['bg' => 'secondary', 'label' => 'Withdrawn']
                                        ];
                                        $config = $statusMap[$app['status']] ?? $statusMap['pending'];
                                        ?>
                                        <div class="d-flex align-items-center">
                                            <span class="badge bg-<?php echo $config['bg']; ?> bg-opacity-10 text-<?php echo $config['bg']; ?> border border-<?php echo $config['bg']; ?> rounded-pill px-3">
                                                <?php echo $config['label']; ?>
                                            </span>
                                        </div>
                                    </td>
                                    <td class="small text-muted">
                                        <?php echo date('d M, Y', strtotime($app['applied_at'])); ?>
                                    </td>
                                    <td class="text-end pe-4">
                                        <a href="project-details.php?id=<?php echo $app['project_id']; ?>" class="btn btn-sm btn-outline-primary rounded-pill px-3 shadow-none">
                                            View Progress
                                        </a>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                                <?php if (empty($applications)): ?>
                                <tr>
                                    <td colspan="5" class="py-5 text-center">
                                        <div class="text-muted py-4">
                                            <i class="fas fa-chart-line fa-3x mb-3 opacity-25"></i>
                                            <p class="mb-0">No internship registrations found for your students.</p>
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

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
