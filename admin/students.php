<?php
session_start();
require_once '../config/config.php';
requireRole(['admin']);

$conn = getDBConnection();

// Handle actions
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    if ($_POST['action'] === 'delete' && isset($_POST['student_id'])) {
        $stmt = $conn->prepare("DELETE FROM users WHERE id = (SELECT user_id FROM students WHERE id = ?)");
        $stmt->execute([$_POST['student_id']]);
        $_SESSION['success'] = 'Student deleted successfully';
        header("Location: students.php");
        exit();
    }
}

// Get all students
$stmt = $conn->query("
    SELECT s.*, u.name, u.email, u.phone, u.status, u.created_at
    FROM students s
    JOIN users u ON s.user_id = u.id
    ORDER BY s.created_at DESC
");
$students = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Students - Admin Portal</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="../assets/css/style.css?v=<?php echo time(); ?>">
</head>
<body>
    <?php 
    $pageTitle = 'Manage Students';
    include 'includes/sidebar.php'; 
    ?>
    <div class="main-content">
        <?php include 'includes/topbar.php'; ?>

        <div class="container-fluid">
            <?php if (isset($_SESSION['success'])): ?>
                <div class="alert alert-success alert-dismissible fade show">
                    <?php echo $_SESSION['success']; unset($_SESSION['success']); ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-0 pt-4 pb-3">
                    <div class="d-flex justify-content-between align-items-center">
                        <h5 class="mb-0 fw-bold"><i class="fas fa-user-graduate text-primary me-2"></i>Manage Students</h5>
                        <a href="add-student.php" class="btn btn-primary">
                            <i class="fas fa-plus me-1"></i>Add New Student
                        </a>
                    </div>
                </div>
                <div class="card-body p-0">
                    <?php if (!empty($students)): ?>
                    <div class="table-responsive">
                        <table class="table table-hover mb-0" id="studentsTable">
                            <thead class="table-light">
                                <tr>
                                    <th class="border-0">Roll Number</th>
                                    <th class="border-0">Name</th>
                                    <th class="border-0">Email</th>
                                    <th class="border-0">Department</th>
                                    <th class="border-0">Year</th>
                                    <th class="border-0">Semester</th>
                                    <th class="border-0">Status</th>
                                    <th class="border-0 text-end">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($students as $student): ?>
                                    <tr>
                                        <td class="align-middle"><strong><?php echo htmlspecialchars($student['roll_number']); ?></strong></td>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <div class="avatar-sm bg-primary bg-opacity-10 rounded-circle d-flex align-items-center justify-content-center me-2">
                                                    <i class="fas fa-user-graduate text-primary"></i>
                                                </div>
                                                <div class="fw-semibold"><?php echo htmlspecialchars($student['name']); ?></div>
                                            </div>
                                        </td>
                                        <td class="align-middle"><small class="text-muted"><?php echo htmlspecialchars($student['email']); ?></small></td>
                                        <td class="align-middle"><?php echo htmlspecialchars($student['department']); ?></td>
                                        <td class="align-middle"><?php echo $student['year']; ?></td>
                                        <td class="align-middle"><?php echo $student['semester']; ?></td>
                                        <td class="align-middle">
                                            <span class="badge bg-<?php echo $student['status'] === 'active' ? 'success' : 'danger'; ?> bg-opacity-10 text-<?php echo $student['status'] === 'active' ? 'success' : 'danger'; ?> border border-<?php echo $student['status'] === 'active' ? 'success' : 'danger'; ?>">
                                                <?php echo ucfirst($student['status']); ?>
                                            </span>
                                        </td>
                                        <td class="align-middle text-end">
                                            <div class="btn-group" role="group">
                                                <a href="view-student.php?id=<?php echo $student['id']; ?>" class="btn btn-sm btn-light" title="View">
                                                    <i class="fas fa-eye"></i>
                                                </a>
                                                <a href="edit-student.php?id=<?php echo $student['id']; ?>" class="btn btn-sm btn-light" title="Edit">
                                                    <i class="fas fa-edit"></i>
                                                </a>
                                                <button onclick="deleteStudent(<?php echo $student['id']; ?>)" class="btn btn-sm btn-light text-danger" title="Delete">
                                                    <i class="fas fa-trash"></i>
                                                </button>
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
                        <h6 class="text-muted">No students found</h6>
                        <p class="text-muted small mb-3">Start by adding your first student</p>
                        <a href="add-student.php" class="btn btn-primary">
                            <i class="fas fa-plus me-1"></i>Add Student
                        </a>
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
        function deleteStudent(id) {
            if (confirm('Are you sure you want to delete this student?')) {
                const form = document.createElement('form');
                form.method = 'POST';
                form.innerHTML = `
                    <input type="hidden" name="action" value="delete">
                    <input type="hidden" name="student_id" value="${id}">
                `;
                document.body.appendChild(form);
                form.submit();
            }
        }
    </script>
</body>
</html>
