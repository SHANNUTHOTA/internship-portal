<?php
session_start();
require_once '../config/config.php';
requireRole(['student']);

$conn = getDBConnection();

// Get all active internships
$stmt = $conn->query("
    SELECT i.*, u.name as posted_by_name
    FROM internships i
    JOIN users u ON i.posted_by = u.id
    WHERE i.status = 'active'
    ORDER BY i.created_at DESC
");
$internships = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Browse Internships - Student Portal</title>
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
                                <i class="fas fa-graduation-cap text-primary me-2"></i>EduSkills Virtual Internship
                            </h2>
                            <p class="text-muted mb-0">Quality Virtual Internships powered by EduSkills Academy</p>
                        </div>
                        <a href="my-applications.php" class="btn btn-outline-primary">
                            <i class="fas fa-file-alt me-1"></i>My Applications
                        </a>
                    </div>
                </div>
            </div>

            <?php if (empty($internships)): ?>
                <div class="card border-0 shadow-sm">
                    <div class="card-body text-center py-5">
                        <div class="avatar-xl bg-light rounded-circle d-inline-flex align-items-center justify-content-center mb-3">
                            <i class="fas fa-briefcase fa-3x text-muted"></i>
                        </div>
                        <h5 class="text-muted mb-2">No Internships Available</h5>
                        <p class="text-muted mb-0">Check back later for new opportunities!</p>
                    </div>
                </div>
            <?php else: ?>
                <div class="row g-4">
                    <?php foreach ($internships as $internship): ?>
                        <div class="col-md-6 col-lg-4">
                            <div class="card border-0 shadow-sm h-100">
                                <div class="card-body d-flex flex-column">
                                    <div class="mb-3">
                                        <h5 class="card-title fw-bold mb-2"><?php echo htmlspecialchars($internship['title']); ?></h5>
                                        <h6 class="text-primary mb-0"><?php echo htmlspecialchars($internship['company_name']); ?></h6>
                                    </div>
                                    
                                    <p class="card-text text-muted mb-3 flex-grow-1"><?php echo nl2br(htmlspecialchars(substr($internship['description'], 0, 150))); ?>...</p>
                                    
                                    <div class="mb-3">
                                        <div class="d-flex align-items-center mb-2">
                                            <i class="fas fa-map-marker-alt text-danger me-2"></i>
                                            <small class="text-muted"><?php echo htmlspecialchars($internship['location'] ?? 'Not specified'); ?></small>
                                        </div>
                                        <div class="d-flex align-items-center mb-2">
                                            <i class="fas fa-clock text-info me-2"></i>
                                            <small class="text-muted"><?php echo htmlspecialchars($internship['duration'] ?? 'Not specified'); ?></small>
                                        </div>
                                        <div class="d-flex align-items-center">
                                            <i class="fas fa-money-bill-wave text-success me-2"></i>
                                            <small class="text-muted"><?php echo htmlspecialchars($internship['stipend'] ?? 'Not specified'); ?></small>
                                        </div>
                                    </div>
                                    
                                    <?php if ($internship['application_deadline']): ?>
                                        <div class="alert alert-warning py-2 mb-3">
                                            <small><i class="fas fa-calendar-alt me-1"></i>Apply by: <?php echo formatDate($internship['application_deadline']); ?></small>
                                        </div>
                                    <?php endif; ?>
                                    
                                    <a href="internship-details.php?id=<?php echo $internship['id']; ?>" class="btn btn-primary w-100 mt-auto">
                                        <i class="fas fa-eye me-1"></i>View Details & Apply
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
