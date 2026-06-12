<?php
session_start();
require_once '../config/config.php';
requireRole(['admin']);
$conn = getDBConnection();
$error = '';
$student_id = $_GET['id'] ?? null;
if (!$student_id) { $_SESSION['error'] = 'Invalid student ID.'; header('Location: students.php'); exit; }
$stmt = $conn->prepare("SELECT s.*, u.id as user_id FROM students s JOIN users u ON s.user_id = u.id WHERE s.id = ?");
$stmt->execute([$student_id]);
$student = $stmt->fetch();
if (!$student) { $_SESSION['error'] = 'Student not found.'; header('Location: students.php'); exit; }
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $roll_number = trim($_POST['roll_number']);
    $department = trim($_POST['department']);
    $year = $_POST['year'];
    $semester = $_POST['semester'];
    $stmt = $conn->prepare("UPDATE students SET roll_number = ?, department = ?, year = ?, semester = ? WHERE id = ?");
    if ($stmt->execute([$roll_number, $department, $year, $semester, $student_id])) {
        $_SESSION['success'] = 'Student updated successfully.';
        header('Location: students.php');
        exit;
    } else {
        $error = 'Failed to update student.';
    }
    $stmt = $conn->prepare("SELECT s.*, u.id as user_id FROM students s JOIN users u ON s.user_id = u.id WHERE s.id = ?");
    $stmt->execute([$student_id]);
    $student = $stmt->fetch();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Student - Admin Portal</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <?php $pageTitle = 'Edit Student'; include 'includes/sidebar.php'; ?>
    <div class="main-content">
        <?php include 'includes/topbar.php'; ?>
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-8 offset-md-2">
                    <div class="table-card">
                        <h5 class="mb-4"><i class="fas fa-edit text-primary"></i> Edit Student</h5>
                        <?php if ($error): ?><div class="alert alert-danger"><?php echo $error; ?></div><?php endif; ?>
                        <form method="POST">
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Roll Number <span class="text-danger">*</span></label>
                                    <input type="text" name="roll_number" class="form-control" required value="<?php echo htmlspecialchars($student['roll_number']); ?>">
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Department <span class="text-danger">*</span></label>
                                    <input type="text" name="department" class="form-control" required value="<?php echo htmlspecialchars($student['department']); ?>">
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-4 mb-3">
                                    <label class="form-label">Year <span class="text-danger">*</span></label>
                                    <select name="year" class="form-select" required>
                                        <?php for($i=1; $i<=4; $i++): ?>
                                            <option value="<?php echo $i; ?>" <?php echo $student['year']==$i?'selected':''; ?>><?php echo $i; ?></option>
                                        <?php endfor; ?>
                                    </select>
                                </div>
                                <div class="col-md-4 mb-3">
                                    <label class="form-label">Semester <span class="text-danger">*</span></label>
                                    <select name="semester" class="form-select" required>
                                        <?php for($i=1; $i<=8; $i++): ?>
                                            <option value="<?php echo $i; ?>" <?php echo $student['semester']==$i?'selected':''; ?>><?php echo $i; ?></option>
                                        <?php endfor; ?>
                                    </select>
                                </div>
                                </div>
                            </div>
                            <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Update</button>
                            <a href="students.php" class="btn btn-secondary"><i class="fas fa-times"></i> Cancel</a>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
