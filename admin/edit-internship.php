<?php
session_start();
require_once '../config/config.php';
requireRole(['admin']);

$conn = getDBConnection();
$error = '';

// Get internship ID
$internship_id = $_GET['id'] ?? null;
if (!$internship_id) {
    $_SESSION['error'] = 'Invalid internship ID.';
    header('Location: internships.php');
    exit;
}

// Fetch internship data
$stmt = $conn->prepare("SELECT * FROM internships WHERE id = ?");
$stmt->execute([$internship_id]);
$internship = $stmt->fetch();

if (!$internship) {
    $_SESSION['error'] = 'Internship not found.';
    header('Location: internships.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title']);
    $company_name = trim($_POST['company_name']);
    $description = trim($_POST['description']);
    $requirements = trim($_POST['requirements']);
    $location = trim($_POST['location']);
    $duration = trim($_POST['duration']);
    $stipend = trim($_POST['stipend']);
    $start_date = $_POST['start_date'] ?: null;
    $end_date = $_POST['end_date'] ?: null;
    $application_deadline = $_POST['application_deadline'] ?: null;
    $status = $_POST['status'];
    
    if (empty($title) || empty($company_name) || empty($description)) {
        $error = 'Please fill in all required fields.';
    } else {
        $stmt = $conn->prepare("UPDATE internships SET title = ?, company_name = ?, description = ?, requirements = ?, location = ?, duration = ?, stipend = ?, start_date = ?, end_date = ?, application_deadline = ?, status = ? WHERE id = ?");
        
        if ($stmt->execute([$title, $company_name, $description, $requirements, $location, $duration, $stipend, $start_date, $end_date, $application_deadline, $status, $internship_id])) {
            $_SESSION['success'] = 'Internship updated successfully.';
            header('Location: internships.php');
            exit;
        } else {
            $error = 'Failed to update internship. Please try again.';
        }
    }
    
    // Refresh data
    $stmt = $conn->prepare("SELECT * FROM internships WHERE id = ?");
    $stmt->execute([$internship_id]);
    $internship = $stmt->fetch();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Internship - Admin Portal</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <?php 
    $pageTitle = 'Edit Internship';
    include 'includes/sidebar.php'; 
    ?>
    <div class="main-content">
        <?php include 'includes/topbar.php'; ?>
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-10 offset-md-1">
                    <div class="table-card">
                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <h5><i class="fas fa-edit text-primary"></i> Edit Internship</h5>
                            <a href="internships.php" class="btn btn-outline-secondary">
                                <i class="fas fa-arrow-left"></i> Back to Internships
                            </a>
                        </div>

                        <?php if ($error): ?>
                            <div class="alert alert-danger alert-dismissible fade show">
                                <?php echo $error; ?>
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                        <?php endif; ?>

                        <form method="POST" action="">
                            <div class="row">
                                <div class="col-md-8 mb-3">
                                    <label class="form-label">Internship Title <span class="text-danger">*</span></label>
                                    <input type="text" name="title" class="form-control" required 
                                           value="<?php echo htmlspecialchars($internship['title']); ?>">
                                </div>
                                <div class="col-md-4 mb-3">
                                    <label class="form-label">Status <span class="text-danger">*</span></label>
                                    <select name="status" class="form-select" required>
                                        <option value="active" <?php echo $internship['status'] === 'active' ? 'selected' : ''; ?>>Active</option>
                                        <option value="draft" <?php echo $internship['status'] === 'draft' ? 'selected' : ''; ?>>Draft</option>
                                        <option value="closed" <?php echo $internship['status'] === 'closed' ? 'selected' : ''; ?>>Closed</option>
                                    </select>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Company Name <span class="text-danger">*</span></label>
                                    <input type="text" name="company_name" class="form-control" required 
                                           value="<?php echo htmlspecialchars($internship['company_name']); ?>">
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Location</label>
                                    <input type="text" name="location" class="form-control" 
                                           value="<?php echo htmlspecialchars($internship['location'] ?? ''); ?>">
                                </div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Description <span class="text-danger">*</span></label>
                                <textarea name="description" class="form-control" rows="4" required><?php echo htmlspecialchars($internship['description']); ?></textarea>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Requirements</label>
                                <textarea name="requirements" class="form-control" rows="4"><?php echo htmlspecialchars($internship['requirements'] ?? ''); ?></textarea>
                            </div>

                            <div class="row">
                                <div class="col-md-4 mb-3">
                                    <label class="form-label">Duration</label>
                                    <input type="text" name="duration" class="form-control" 
                                           value="<?php echo htmlspecialchars($internship['duration'] ?? ''); ?>">
                                </div>
                                <div class="col-md-4 mb-3">
                                    <label class="form-label">Stipend</label>
                                    <input type="text" name="stipend" class="form-control" 
                                           value="<?php echo htmlspecialchars($internship['stipend'] ?? ''); ?>">
                                </div>
                                <div class="col-md-4 mb-3">
                                    <label class="form-label">Application Deadline</label>
                                    <input type="date" name="application_deadline" class="form-control" 
                                           value="<?php echo htmlspecialchars($internship['application_deadline'] ?? ''); ?>">
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Start Date</label>
                                    <input type="date" name="start_date" class="form-control" 
                                           value="<?php echo htmlspecialchars($internship['start_date'] ?? ''); ?>">
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">End Date</label>
                                    <input type="date" name="end_date" class="form-control" 
                                           value="<?php echo htmlspecialchars($internship['end_date'] ?? ''); ?>">
                                </div>
                            </div>

                            <div class="mt-4">
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-save"></i> Update Internship
                                </button>
                                <a href="internships.php" class="btn btn-secondary">
                                    <i class="fas fa-times"></i> Cancel
                                </a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
