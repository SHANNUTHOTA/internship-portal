<?php
session_start();
require_once '../config/config.php';

// Check if user is logged in and is a faculty
requireRole(['faculty']);

$conn = getDBConnection();
$facultyId = $_SESSION['faculty_id'];

// Get all scheduled reviews
$stmt = $conn->prepare("
    SELECT 
        r.*,
        p.title as project_title,
        s.roll_number,
        u.name as student_name,
        u.email as student_email
    FROM reviews r
    JOIN projects p ON r.project_id = p.id
    JOIN students s ON p.student_id = s.id
    JOIN users u ON s.user_id = u.id
    WHERE r.faculty_id = ?
    ORDER BY r.scheduled_at DESC
");
$stmt->execute([$facultyId]);
$reviews = $stmt->fetchAll();

// Separate into upcoming and past reviews
$upcomingReviews = [];
$pastReviews = [];
$now = date('Y-m-d H:i:s');

foreach ($reviews as $review) {
    $reviewDateTime = $review['scheduled_at'];
    if ($reviewDateTime >= $now) {
        $upcomingReviews[] = $review;
    } else {
        $pastReviews[] = $review;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Schedule Reviews - Faculty Portal</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <!-- Sidebar -->
    <div class="sidebar">
        <div class="sidebar-brand">
            <i class="fas fa-chalkboard-teacher"></i> Faculty Portal
        </div>
        <ul class="nav flex-column">
            <li class="nav-item">
                <a class="nav-link" href="dashboard.php">
                    <i class="fas fa-home"></i> Dashboard
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="my-students.php">
                    <i class="fas fa-users"></i> My Students
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="projects.php">
                    <i class="fas fa-project-diagram"></i> Assigned Projects
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="submissions.php">
                    <i class="fas fa-file-alt"></i> Review Submissions
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="evaluations.php">
                    <i class="fas fa-star"></i> Evaluations
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link active" href="reviews.php">
                    <i class="fas fa-calendar-alt"></i> Schedule Reviews
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="reports.php">
                    <i class="fas fa-chart-bar"></i> Reports
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="profile.php">
                    <i class="fas fa-user"></i> Profile
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="../auth/logout.php">
                    <i class="fas fa-sign-out-alt"></i> Logout
                </a>
            </li>
        </ul>
    </div>

    <!-- Main Content -->
    <div class="main-content">
        <!-- Top Navbar -->
        <div class="top-navbar">
            <div>
                <button class="btn btn-outline-secondary d-md-none" id="sidebarToggle">
                    <i class="fas fa-bars"></i>
                </button>
                <h4 class="mb-0 d-inline ms-3">Schedule Reviews</h4>
            </div>
            <div class="d-flex align-items-center gap-3">
                <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#scheduleReviewModal">
                    <i class="fas fa-plus"></i> Schedule New Review
                </button>
                <div class="dropdown">
                    <button class="btn btn-light dropdown-toggle" type="button" data-bs-toggle="dropdown">
                        <i class="fas fa-user-circle"></i> <?php echo htmlspecialchars($_SESSION['name']); ?>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li><a class="dropdown-item" href="profile.php"><i class="fas fa-user"></i> Profile</a></li>
                        <li><a class="dropdown-item" href="../auth/logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
                    </ul>
                </div>
            </div>
        </div>

        <!-- Content Container -->
        <div class="container-fluid">

            <!-- Upcoming Reviews -->
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="mb-0"><i class="fas fa-calendar-alt"></i> Upcoming Reviews (<?php echo count($upcomingReviews); ?>)</h5>
                </div>
                <div class="card-body">
                    <?php if (count($upcomingReviews) > 0): ?>
                    <div class="row">
                        <?php foreach ($upcomingReviews as $review): ?>
                        <div class="col-md-6 mb-3">
                            <div class="card border-primary h-100">
                                <div class="card-body">
                                    <div class="d-flex justify-content-between align-items-start mb-2">
                                        <h6 class="mb-0"><?php echo htmlspecialchars($review['project_title']); ?></h6>
                                        <span class="badge bg-<?php 
                                            echo $review['status'] === 'scheduled' ? 'primary' : 
                                                ($review['status'] === 'completed' ? 'success' : 'warning'); 
                                        ?>">
                                            <?php echo ucfirst($review['status']); ?>
                                        </span>
                                    </div>
                                    <p class="text-muted small mb-2">
                                        <i class="fas fa-user"></i> <?php echo htmlspecialchars($review['student_name']); ?> 
                                        (<?php echo htmlspecialchars($review['roll_number']); ?>)
                                    </p>
                                    <p class="mb-2">
                                        <i class="fas fa-calendar"></i> <?php echo date('d M Y', strtotime($review['scheduled_at'])); ?>
                                        <i class="fas fa-clock ms-2"></i> <?php echo date('h:i A', strtotime($review['scheduled_at'])); ?>
                                    </p>
                                    <?php if ($review['location']): ?>
                                    <p class="mb-2">
                                        <i class="fas fa-map-marker-alt"></i> <?php echo htmlspecialchars($review['location']); ?>
                                    </p>
                                    <?php endif; ?>
                                    <?php if ($review['notes']): ?>
                                    <p class="small text-muted mb-2"><?php echo nl2br(htmlspecialchars($review['notes'])); ?></p>
                                    <?php endif; ?>
                                    <div class="mt-3">
                                        <a href="project-details.php?id=<?php echo $review['project_id']; ?>" 
                                           class="btn btn-sm btn-outline-primary">
                                            <i class="fas fa-eye"></i> View Project
                                        </a>
                                        <button class="btn btn-sm btn-success" 
                                                onclick="markCompleted(<?php echo $review['id']; ?>)">
                                            <i class="fas fa-check"></i> Mark Complete
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                    <?php else: ?>
                    <div class="text-center py-5">
                        <i class="fas fa-calendar-times fa-3x text-muted mb-3"></i>
                        <h5 class="text-muted">No upcoming reviews scheduled</h5>
                        <p class="text-muted">Click "Schedule New Review" to add a review session.</p>
                    </div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Past Reviews -->
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0"><i class="fas fa-history"></i> Past Reviews (<?php echo count($pastReviews); ?>)</h5>
                </div>
                <div class="card-body">
                    <?php if (count($pastReviews) > 0): ?>
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Project</th>
                                    <th>Student</th>
                                    <th>Date & Time</th>
                                    <th>Location</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($pastReviews as $review): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($review['project_title']); ?></td>
                                    <td>
                                        <?php echo htmlspecialchars($review['student_name']); ?>
                                        <small class="d-block text-muted"><?php echo htmlspecialchars($review['roll_number']); ?></small>
                                    </td>
                                    <td>
                                        <?php echo date('d M Y', strtotime($review['scheduled_at'])); ?><br>
                                        <small class="text-muted"><?php echo date('h:i A', strtotime($review['scheduled_at'])); ?></small>
                                    </td>
                                    <td><?php echo htmlspecialchars($review['location'] ?: 'N/A'); ?></td>
                                    <td>
                                        <span class="badge bg-<?php 
                                            echo $review['status'] === 'completed' ? 'success' : 'secondary'; 
                                        ?>">
                                            <?php echo ucfirst($review['status']); ?>
                                        </span>
                                    </td>
                                    <td>
                                        <a href="project-details.php?id=<?php echo $review['project_id']; ?>" 
                                           class="btn btn-sm btn-outline-primary">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                    <?php else: ?>
                    <p class="text-center text-muted py-4">No past reviews</p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <!-- Schedule Review Modal -->
    <div class="modal fade" id="scheduleReviewModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Schedule Review</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form action="schedule-review.php" method="POST">
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label">Select Project</label>
                            <select name="project_id" class="form-select" required>
                                <option value="">Choose project...</option>
                                <?php
                                // Get active projects
                                $stmt = $conn->prepare("
                                    SELECT p.id, p.title, s.roll_number, u.name 
                                    FROM projects p
                                    JOIN students s ON p.student_id = s.id
                                    JOIN users u ON s.user_id = u.id
                                    WHERE p.faculty_id = ? AND p.status IN ('approved', 'in_progress')
                                    ORDER BY p.title
                                ");
                                $stmt->execute([$facultyId]);
                                $activeProjects = $stmt->fetchAll();
                                
                                foreach ($activeProjects as $proj):
                                ?>
                                <option value="<?php echo $proj['id']; ?>">
                                    <?php echo htmlspecialchars($proj['title']); ?> - <?php echo htmlspecialchars($proj['name']); ?>
                                </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Review Date & Time</label>
                            <input type="datetime-local" name="scheduled_at" class="form-control" 
                                   min="<?php echo date('Y-m-d\TH:i'); ?>" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Duration (minutes)</label>
                            <input type="number" name="duration" class="form-control" value="30" min="15" max="180">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Location</label>
                            <input type="text" name="location" class="form-control" placeholder="e.g., Room 301, Online, etc.">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Meeting Link (Optional)</label>
                            <input type="url" name="meeting_link" class="form-control" placeholder="https://meet.google.com/...">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Notes (Optional)</label>
                            <textarea name="notes" class="form-control" rows="3" placeholder="Any additional notes for the student"></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary">Schedule Review</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="../assets/js/main.js"></script>
    <script>
        function markCompleted(reviewId) {
            if (confirm('Mark this review as completed?')) {
                window.location.href = 'update-review.php?id=' + reviewId + '&status=completed';
            }
        }
    </script>
</body>
</html>
