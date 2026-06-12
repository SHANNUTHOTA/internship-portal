<?php
session_start();
require_once '../config/config.php';
requireRole(['admin']);
$conn = getDBConnection();
$student_id = $_GET['id'] ?? null;
if (!$student_id) { $_SESSION['error'] = 'Invalid student ID.'; header('Location: students.php'); exit; }
$stmt = $conn->prepare("SELECT s.*, u.name, u.email, u.phone, u.status FROM students s JOIN users u ON s.user_id = u.id WHERE s.id = ?");
$stmt->execute([$student_id]);
$student = $stmt->fetch();
if (!$student) { $_SESSION['error'] = 'Student not found.'; header('Location: students.php'); exit; }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>View Student - Admin Portal</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <?php $pageTitle = 'Student Details'; include 'includes/sidebar.php'; ?>
    <div class="main-content">
        <?php include 'includes/topbar.php'; ?>
        <div class="container-fluid">
            <div class="table-card">
                <div class="d-flex justify-content-between mb-4">
                    <h5><i class="fas fa-user-graduate text-primary"></i> Student Details</h5>
                    <div>
                        <a href="edit-student.php?id=<?php echo $student['id']; ?>" class="btn btn-warning"><i class="fas fa-edit"></i> Edit</a>
                        <a href="students.php" class="btn btn-outline-secondary"><i class="fas fa-arrow-left"></i> Back</a>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6 mb-3"><p class="mb-1"><strong>Name</strong></p><p><?php echo htmlspecialchars($student['name']); ?></p></div>
                    <div class="col-md-6 mb-3"><p class="mb-1"><strong>Roll Number</strong></p><p><?php echo htmlspecialchars($student['roll_number']); ?></p></div>
                    <div class="col-md-6 mb-3"><p class="mb-1"><strong>Email</strong></p><p><?php echo htmlspecialchars($student['email']); ?></p></div>
                    <div class="col-md-6 mb-3"><p class="mb-1"><strong>Phone</strong></p><p><?php echo htmlspecialchars($student['phone'] ?? 'N/A'); ?></p></div>
                    <div class="col-md-6 mb-3"><p class="mb-1"><strong>Department</strong></p><p><?php echo htmlspecialchars($student['department']); ?></p></div>
                    <div class="col-md-6 mb-3"><p class="mb-1"><strong>Year/Semester</strong></p><p>Year <?php echo $student['year']; ?>, Semester <?php echo $student['semester']; ?></p></div>
                    <div class="col-md-6 mb-3"><p class="mb-1"><strong>Status</strong></p><p><span class="badge bg-<?php echo $student['status']=='active'?'success':'secondary'; ?>"><?php echo ucfirst($student['status']); ?></span></p></div>
                </div>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
