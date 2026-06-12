<?php
session_start();
require_once '../config/config.php';
requireRole(['admin']);

$conn = getDBConnection();
$error = '';
$user_id = $_GET['user_id'] ?? null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user_id = $_POST['user_id'];
    $employee_id = trim($_POST['employee_id']);
    $department = trim($_POST['department']);
    $designation = trim($_POST['designation']);
    $qualification = trim($_POST['qualification']);
    $specialization = trim($_POST['specialization']);
    $experience_years = $_POST['experience_years'] ?: null;
    
    if (empty($employee_id) || empty($department) || empty($designation)) {
        $error = 'Please fill in all required fields.';
    } else {
        // Check if employee ID exists
        $stmt = $conn->prepare("SELECT id FROM faculty WHERE employee_id = ?");
        $stmt->execute([$employee_id]);
        if ($stmt->fetch()) {
            $error = 'Employee ID already exists.';
        } else {
            $stmt = $conn->prepare("INSERT INTO faculty (user_id, employee_id, department, designation, qualification, specialization, experience_years) VALUES (?, ?, ?, ?, ?, ?, ?)");
            if ($stmt->execute([$user_id, $employee_id, $department, $designation, $qualification, $specialization, $experience_years])) {
                $_SESSION['success'] = 'Faculty added successfully.';
                header('Location: faculty.php');
                exit;
            } else {
                $error = 'Failed to add faculty. Please try again.';
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add Faculty - Admin Portal</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <?php 
    $pageTitle = 'Add Faculty';
    include 'includes/sidebar.php'; 
    ?>
    <div class="main-content">
        <?php include 'includes/topbar.php'; ?>
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-8 offset-md-2">
                    <div class="table-card">
                        <h5 class="mb-4"><i class="fas fa-chalkboard-teacher text-primary"></i> Add Faculty Details</h5>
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
                                    <label class="form-label">Employee ID <span class="text-danger">*</span></label>
                                    <input type="text" name="employee_id" class="form-control" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Department <span class="text-danger">*</span></label>
                                    <input type="text" name="department" class="form-control" required>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Designation <span class="text-danger">*</span></label>
                                    <input type="text" name="designation" class="form-control" required placeholder="e.g., Assistant Professor">
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Experience (Years)</label>
                                    <input type="number" name="experience_years" class="form-control" min="0">
                                </div>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Qualification</label>
                                <input type="text" name="qualification" class="form-control" placeholder="e.g., PhD in Computer Science">
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Specialization</label>
                                <textarea name="specialization" class="form-control" rows="2" placeholder="e.g., Machine Learning, Data Science"></textarea>
                            </div>
                            <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Save Faculty</button>
                            <a href="faculty.php" class="btn btn-secondary"><i class="fas fa-times"></i> Cancel</a>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
