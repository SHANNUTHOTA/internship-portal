<?php
require_once 'includes/init.php';

$conn = getDBConnection();
$facultyId = $_SESSION['faculty_id'];

// Get all students assigned to this faculty
$stmt = $conn->prepare("
    SELECT DISTINCT 
        s.id,
        s.roll_number,
        u.name,
        u.email,
        s.department,
        s.semester,
        COUNT(DISTINCT p.id) as total_projects,
        COUNT(DISTINCT CASE WHEN p.status = 'in_progress' THEN p.id END) as active_projects,
        COUNT(DISTINCT CASE WHEN p.status = 'completed' THEN p.id END) as completed_projects,
        MAX(p.created_at) as last_project_date
    FROM students s
    JOIN users u ON s.user_id = u.id
    LEFT JOIN projects p ON s.id = p.student_id AND p.faculty_id = ?
    WHERE EXISTS (
        SELECT 1 FROM projects 
        WHERE student_id = s.id AND faculty_id = ?
    )
    GROUP BY s.id, s.roll_number, u.name, u.email, s.department, s.semester
    ORDER BY u.name ASC
");
$stmt->execute([$facultyId, $facultyId]);
$students = $stmt->fetchAll();

// Get total statistics
$totalStudents = count($students);
$totalActiveProjects = array_sum(array_column($students, 'active_projects'));
$totalCompletedProjects = array_sum(array_column($students, 'completed_projects'));
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Students - Faculty Portal</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <?php 
    $pageTitle = 'My Students';
    include 'includes/sidebar.php'; 
    ?>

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
                                        <i class="fas fa-user-graduate fa-2x text-primary"></i>
                                    </div>
                                </div>
                                <div class="flex-grow-1 ms-3">
                                    <p class="text-muted mb-1 small">Total Students</p>
                                    <h3 class="mb-0 fw-bold"><?php echo $totalStudents; ?></h3>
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
                                        <i class="fas fa-tasks fa-2x text-success"></i>
                                    </div>
                                </div>
                                <div class="flex-grow-1 ms-3">
                                    <p class="text-muted mb-1 small">Active Projects</p>
                                    <h3 class="mb-0 fw-bold"><?php echo $totalActiveProjects; ?></h3>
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
                                        <i class="fas fa-check-circle fa-2x text-info"></i>
                                    </div>
                                </div>
                                <div class="flex-grow-1 ms-3">
                                    <p class="text-muted mb-1 small">Completed</p>
                                    <h3 class="mb-0 fw-bold"><?php echo $totalCompletedProjects; ?></h3>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>

            <!-- Students List -->
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-0 pt-4 pb-3">
                    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
                        <h5 class="mb-0 fw-bold">
                            <i class="fas fa-users text-primary me-2"></i>Students List
                        </h5>
                        <div class="input-group" style="width: 300px;">
                            <input type="text" class="form-control" id="searchStudent" placeholder="Search students...">
                            <button class="btn btn-outline-secondary" type="button">
                                <i class="fas fa-search"></i>
                            </button>
                        </div>
                    </div>
                </div>
                <div class="card-body p-0">
                    <?php if (count($students) > 0): ?>
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th class="border-0">Roll No.</th>
                                    <th class="border-0">Name</th>
                                    <th class="border-0">Department</th>
                                    <th class="border-0">Semester</th>

                                    <th class="border-0">Projects</th>
                                    <th class="border-0">Active</th>
                                    <th class="border-0">Completed</th>
                                    <th class="border-0 text-end">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($students as $student): ?>
                                <tr>
                                    <td class="align-middle">
                                        <strong><?php echo htmlspecialchars($student['roll_number']); ?></strong>
                                    </td>
                                    <td class="align-middle">
                                        <div class="d-flex align-items-center">
                                            <div class="avatar-sm bg-primary bg-opacity-10 rounded-circle d-flex align-items-center justify-content-center me-2">
                                                <i class="fas fa-user text-primary"></i>
                                            </div>
                                            <div>
                                                <div class="fw-semibold"><?php echo htmlspecialchars($student['name']); ?></div>
                                                <small class="text-muted"><?php echo htmlspecialchars($student['email']); ?></small>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="align-middle"><?php echo htmlspecialchars($student['department']); ?></td>
                                    <td class="align-middle"><?php echo htmlspecialchars($student['semester']); ?></td>

                                    <td class="align-middle"><?php echo $student['total_projects']; ?></td>
                                    <td class="align-middle">
                                        <?php if ($student['active_projects'] > 0): ?>
                                            <span class="badge bg-success bg-opacity-10 text-success border border-success">
                                                <?php echo $student['active_projects']; ?>
                                            </span>
                                        <?php else: ?>
                                            <span class="text-muted">0</span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="align-middle">
                                        <?php if ($student['completed_projects'] > 0): ?>
                                            <span class="badge bg-info bg-opacity-10 text-info border border-info">
                                                <?php echo $student['completed_projects']; ?>
                                            </span>
                                        <?php else: ?>
                                            <span class="text-muted">0</span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="align-middle text-end">
                                        <div class="btn-group" role="group">
                                            <a href="student-details.php?id=<?php echo $student['id']; ?>" 
                                               class="btn btn-sm btn-light" 
                                               title="View Details">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            <a href="projects.php?student=<?php echo $student['id']; ?>" 
                                               class="btn btn-sm btn-light" 
                                               title="View Projects">
                                                <i class="fas fa-project-diagram"></i>
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                    <?php else: ?>
                    <div class="text-center py-5">
                        <div class="avatar-xl bg-light rounded-circle d-inline-flex align-items-center justify-content-center mb-3">
                            <i class="fas fa-user-graduate fa-2x text-muted"></i>
                        </div>
                        <h6 class="text-muted">No students assigned yet</h6>
                        <p class="text-muted small mb-0">Students will appear here once projects are assigned to them.</p>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="../assets/js/main.js"></script>
    <script>
        // Search functionality
        document.getElementById('searchStudent').addEventListener('keyup', function() {
            const searchTerm = this.value.toLowerCase();
            const rows = document.querySelectorAll('tbody tr');
            
            rows.forEach(row => {
                const text = row.textContent.toLowerCase();
                row.style.display = text.includes(searchTerm) ? '' : 'none';
            });
        });
    </script>
</body>
</html>
