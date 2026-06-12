<?php
session_start();
require_once '../config/config.php';
requireRole(['admin']);

$conn = getDBConnection();

// Get all faculty
$stmt = $conn->query("
    SELECT f.*, u.name, u.email, u.phone, u.status, u.created_at
    FROM faculty f
    JOIN users u ON f.user_id = u.id
    ORDER BY f.created_at DESC
");
$facultyList = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Faculty - Admin Portal</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="../assets/css/style.css?v=2.0">
</head>
<body>
    <?php 
    $pageTitle = 'Manage Faculty';
    include 'includes/sidebar.php'; 
    ?>
    <div class="main-content">
        <?php include 'includes/topbar.php'; ?>

        <div class="container-fluid">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-0 pt-4 pb-3">
                    <div class="d-flex justify-content-between align-items-center">
                        <h5 class="mb-0 fw-bold"><i class="fas fa-chalkboard-teacher text-success me-2"></i>Manage Faculty</h5>
                        <a href="add-faculty.php" class="btn btn-success">
                            <i class="fas fa-plus me-1"></i>Add New Faculty
                        </a>
                    </div>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th class="border-0">Employee ID</th>
                                    <th class="border-0">Name</th>
                                    <th class="border-0">Email</th>
                                    <th class="border-0">Department</th>
                                    <th class="border-0">Designation</th>
                                    <th class="border-0">Qualification</th>
                                    <th class="border-0">Status</th>
                                    <th class="border-0 text-end">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($facultyList as $faculty): ?>
                                    <tr>
                                        <td class="align-middle"><strong><?php echo htmlspecialchars($faculty['employee_id']); ?></strong></td>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <div class="avatar-sm bg-success bg-opacity-10 rounded-circle d-flex align-items-center justify-content-center me-2">
                                                    <i class="fas fa-chalkboard-teacher text-success"></i>
                                                </div>
                                                <div class="fw-semibold"><?php echo htmlspecialchars($faculty['name']); ?></div>
                                            </div>
                                        </td>
                                        <td class="align-middle"><small class="text-muted"><?php echo htmlspecialchars($faculty['email']); ?></small></td>
                                        <td class="align-middle"><?php echo htmlspecialchars($faculty['department']); ?></td>
                                        <td class="align-middle"><?php echo htmlspecialchars($faculty['designation']); ?></td>
                                        <td class="align-middle"><?php echo htmlspecialchars($faculty['qualification'] ?? 'N/A'); ?></td>
                                        <td class="align-middle">
                                            <span class="badge bg-<?php echo $faculty['status'] === 'active' ? 'success' : 'danger'; ?> bg-opacity-10 text-<?php echo $faculty['status'] === 'active' ? 'success' : 'danger'; ?> border border-<?php echo $faculty['status'] === 'active' ? 'success' : 'danger'; ?>">
                                                <?php echo ucfirst($faculty['status']); ?>
                                            </span>
                                        </td>
                                        <td class="align-middle text-end">
                                            <div class="btn-group" role="group">
                                                <a href="view-faculty.php?id=<?php echo $faculty['id']; ?>" class="btn btn-sm btn-light" title="View">
                                                    <i class="fas fa-eye"></i>
                                                </a>
                                                <a href="edit-faculty.php?id=<?php echo $faculty['id']; ?>" class="btn btn-sm btn-light" title="Edit">
                                                    <i class="fas fa-edit"></i>
                                                </a>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
