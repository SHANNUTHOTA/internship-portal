<?php
session_start();
require_once '../config/config.php';
requireRole(['admin']);
$conn = getDBConnection();
$error = '';
$faculty_id = $_GET['id'] ?? null;
if (!$faculty_id) { $_SESSION['error'] = 'Invalid faculty ID.'; header('Location: faculty.php'); exit; }
$stmt = $conn->prepare("SELECT f.*, u.id as user_id FROM faculty f JOIN users u ON f.user_id = u.id WHERE f.id = ?");
$stmt->execute([$faculty_id]);
$faculty = $stmt->fetch();
if (!$faculty) { $_SESSION['error'] = 'Faculty not found.'; header('Location: faculty.php'); exit; }
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $employee_id = trim($_POST['employee_id']);
    $department = trim($_POST['department']);
    $designation = trim($_POST['designation']);
    $qualification = trim($_POST['qualification']);
    $specialization = trim($_POST['specialization']);
    $experience_years = $_POST['experience_years'] ?: null;
    $stmt = $conn->prepare("UPDATE faculty SET employee_id = ?, department = ?, designation = ?, qualification = ?, specialization = ?, experience_years = ? WHERE id = ?");
    if ($stmt->execute([$employee_id, $department, $designation, $qualification, $specialization, $experience_years, $faculty_id])) {
        $_SESSION['success'] = 'Faculty updated successfully.';
        header('Location: faculty.php');
        exit;
    } else {
        $error = 'Failed to update faculty.';
    }
    $stmt = $conn->prepare("SELECT f.*, u.id as user_id FROM faculty f JOIN users u ON f.user_id = u.id WHERE f.id = ?");
    $stmt->execute([$faculty_id]);
    $faculty = $stmt->fetch();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Faculty - Admin Portal</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <?php $pageTitle = 'Edit Faculty'; include 'includes/sidebar.php'; ?>
    <div class="main-content">
        <?php include 'includes/topbar.php'; ?>
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-8 offset-md-2">
                    <div class="table-card">
                        <h5 class="mb-4"><i class="fas fa-edit text-primary"></i> Edit Faculty</h5>
                        <?php if ($error): ?><div class="alert alert-danger"><?php echo $error; ?></div><?php endif; ?>
                        <form method="POST">
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Employee ID <span class="text-danger">*</span></label>
                                    <input type="text" name="employee_id" class="form-control" required value="<?php echo htmlspecialchars($faculty['employee_id']); ?>">
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Department <span class="text-danger">*</span></label>
                                    <input type="text" name="department" class="form-control" required value="<?php echo htmlspecialchars($faculty['department']); ?>">
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Designation <span class="text-danger">*</span></label>
                                    <input type="text" name="designation" class="form-control" required value="<?php echo htmlspecialchars($faculty['designation']); ?>">
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Experience (Years)</label>
                                    <input type="number" name="experience_years" class="form-control" min="0" value="<?php echo $faculty['experience_years']; ?>">
                                </div>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Qualification</label>
                                <input type="text" name="qualification" class="form-control" value="<?php echo htmlspecialchars($faculty['qualification'] ?? ''); ?>">
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Specialization</label>
                                <textarea name="specialization" class="form-control" rows="2"><?php echo htmlspecialchars($faculty['specialization'] ?? ''); ?></textarea>
                            </div>
                            <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Update</button>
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
