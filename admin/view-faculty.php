<?php
session_start();
require_once '../config/config.php';
requireRole(['admin']);
$conn = getDBConnection();
$faculty_id = $_GET['id'] ?? null;
if (!$faculty_id) { $_SESSION['error'] = 'Invalid faculty ID.'; header('Location: faculty.php'); exit; }
$stmt = $conn->prepare("SELECT f.*, u.name, u.email, u.phone, u.status FROM faculty f JOIN users u ON f.user_id = u.id WHERE f.id = ?");
$stmt->execute([$faculty_id]);
$faculty = $stmt->fetch();
if (!$faculty) { $_SESSION['error'] = 'Faculty not found.'; header('Location: faculty.php'); exit; }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>View Faculty - Admin Portal</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <?php $pageTitle = 'Faculty Details'; include 'includes/sidebar.php'; ?>
    <div class="main-content">
        <?php include 'includes/topbar.php'; ?>
        <div class="container-fluid">
            <div class="table-card">
                <div class="d-flex justify-content-between mb-4">
                    <h5><i class="fas fa-chalkboard-teacher text-primary"></i> Faculty Details</h5>
                    <div>
                        <a href="edit-faculty.php?id=<?php echo $faculty['id']; ?>" class="btn btn-warning"><i class="fas fa-edit"></i> Edit</a>
                        <a href="faculty.php" class="btn btn-outline-secondary"><i class="fas fa-arrow-left"></i> Back</a>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6 mb-3"><p class="mb-1"><strong>Name</strong></p><p><?php echo htmlspecialchars($faculty['name']); ?></p></div>
                    <div class="col-md-6 mb-3"><p class="mb-1"><strong>Employee ID</strong></p><p><?php echo htmlspecialchars($faculty['employee_id']); ?></p></div>
                    <div class="col-md-6 mb-3"><p class="mb-1"><strong>Email</strong></p><p><?php echo htmlspecialchars($faculty['email']); ?></p></div>
                    <div class="col-md-6 mb-3"><p class="mb-1"><strong>Phone</strong></p><p><?php echo htmlspecialchars($faculty['phone'] ?? 'N/A'); ?></p></div>
                    <div class="col-md-6 mb-3"><p class="mb-1"><strong>Department</strong></p><p><?php echo htmlspecialchars($faculty['department']); ?></p></div>
                    <div class="col-md-6 mb-3"><p class="mb-1"><strong>Designation</strong></p><p><?php echo htmlspecialchars($faculty['designation']); ?></p></div>
                    <div class="col-md-6 mb-3"><p class="mb-1"><strong>Qualification</strong></p><p><?php echo htmlspecialchars($faculty['qualification'] ?? 'N/A'); ?></p></div>
                    <div class="col-md-6 mb-3"><p class="mb-1"><strong>Experience</strong></p><p><?php echo $faculty['experience_years'] ? $faculty['experience_years'] . ' years' : 'N/A'; ?></p></div>
                    <div class="col-md-12 mb-3"><p class="mb-1"><strong>Specialization</strong></p><p><?php echo htmlspecialchars($faculty['specialization'] ?? 'N/A'); ?></p></div>
                    <div class="col-md-6 mb-3"><p class="mb-1"><strong>Status</strong></p><p><span class="badge bg-<?php echo $faculty['status']=='active'?'success':'secondary'; ?>"><?php echo ucfirst($faculty['status']); ?></span></p></div>
                </div>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
