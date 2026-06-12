<?php
session_start();
require_once '../config/config.php';
requireRole(['admin']);

$conn = getDBConnection();
$error = '';
$user_id = $_GET['user_id'] ?? null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user_id = $_POST['user_id'];
    $roll_number = trim($_POST['roll_number']);
    $department = trim($_POST['department']);
    $year = $_POST['year'];
    $semester = $_POST['semester'];
    $date_of_birth = $_POST['date_of_birth'] ?: null;
    
    if (empty($roll_number) || empty($department) || empty($year) || empty($semester)) {
        $error = 'Please fill in all required fields.';
    } else {
        // Check if roll number exists
        $stmt = $conn->prepare("SELECT id FROM students WHERE roll_number = ?");
        $stmt->execute([$roll_number]);
        if ($stmt->fetch()) {
            $error = 'Roll number already exists.';
        } else {
            $stmt = $conn->prepare("INSERT INTO students (user_id, roll_number, department, year, semester, date_of_birth) VALUES (?, ?, ?, ?, ?, ?)");
            if ($stmt->execute([$user_id, $roll_number, $department, $year, $semester, $date_of_birth])) {
                $_SESSION['success'] = 'Student added successfully.';
                header('Location: students.php');
                exit;
            } else {
                $error = 'Failed to add student. Please try again.';
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add Student - Admin Portal</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <?php 
    $pageTitle = 'Add Student';
    include 'includes/sidebar.php'; 
    ?>
    <div class="main-content">
        <?php include 'includes/topbar.php'; ?>
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-8 offset-md-2">
                    <div class="table-card">
                        <h5 class="mb-4"><i class="fas fa-user-graduate text-primary"></i> Add Student Details</h5>
                        <?php if ($error): ?>
                            <div class="alert alert-danger"><?php echo $error; ?></div>
                        <?php endif; ?>
                        <?php if (isset($_SESSION['success'])): ?>
                            <div class="alert alert-success"><?php echo $_SESSION['success']; unset($_SESSION['success']); ?></div>
                        <?php endif; ?>
                        <form method="POST">
                            <input type="hidden" name="user_id" value="<?php echo htmlspecialchars($user_id ?? ''); ?>">
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Roll Number <span class="text-danger">*</span></label>
                                    <input type="text" name="roll_number" class="form-control" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Department <span class="text-danger">*</span></label>
                                    <input type="text" name="department" class="form-control" required>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-4 mb-3">
                                    <label class="form-label">Year <span class="text-danger">*</span></label>
                                    <select name="year" class="form-select" required>
                                        <option value="">Select</option>
                                        <option value="1">1st Year</option>
                                        <option value="2">2nd Year</option>
                                        <option value="3">3rd Year</option>
                                        <option value="4">4th Year</option>
                                    </select>
                                </div>
                                <div class="col-md-4 mb-3">
                                    <label class="form-label">Semester <span class="text-danger">*</span></label>
                                    <select name="semester" class="form-select" required>
                                        <option value="">Select</option>
                                        <?php for($i=1; $i<=8; $i++): ?>
                                            <option value="<?php echo $i; ?>"><?php echo $i; ?></option>
                                        <?php endfor; ?>
                                    </select>
                                </div>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Date of Birth</label>
                                <input type="date" name="date_of_birth" class="form-control">
                            </div>
                            <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Save Student</button>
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
