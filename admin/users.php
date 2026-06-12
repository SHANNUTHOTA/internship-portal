<?php
session_start();
require_once '../config/config.php';
requireRole(['admin']);
$conn = getDBConnection();
$stmt = $conn->query("SELECT u.*, CASE WHEN s.id IS NOT NULL THEN 'Student' WHEN f.id IS NOT NULL THEN 'Faculty' ELSE 'Admin' END as user_type FROM users u LEFT JOIN students s ON u.id = s.user_id LEFT JOIN faculty f ON u.id = f.user_id ORDER BY u.created_at DESC");
$users = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Users - Admin Portal</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="../assets/css/style.css?v=<?php echo time(); ?>">
</head>
<body>
    <?php 
    $pageTitle = 'Manage Users';
    include 'includes/sidebar.php'; 
    ?>
    <div class="main-content">
        <?php include 'includes/topbar.php'; ?>
        <div class="container-fluid">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-0 pt-4 pb-3">
                    <div class="d-flex justify-content-between align-items-center">
                        <h5 class="mb-0 fw-bold"><i class="fas fa-users text-primary me-2"></i>All Users</h5>
                        <a href="add-user.php" class="btn btn-primary"><i class="fas fa-plus me-1"></i>Add User</a>
                    </div>
                </div>
                <div class="card-body p-0">
                    <?php if (!empty($users)): ?>
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th class="border-0">Name</th>
                                    <th class="border-0">Email</th>
                                    <th class="border-0">Role</th>
                                    <th class="border-0">Status</th>
                                    <th class="border-0 text-end">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($users as $user): ?>
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="avatar-sm bg-<?php echo $user['role']=='admin'?'danger':($user['role']=='faculty'?'success':'primary'); ?> bg-opacity-10 rounded-circle d-flex align-items-center justify-content-center me-2">
                                                <i class="fas fa-user text-<?php echo $user['role']=='admin'?'danger':($user['role']=='faculty'?'success':'primary'); ?>"></i>
                                            </div>
                                            <div class="fw-semibold"><?php echo htmlspecialchars($user['name']); ?></div>
                                        </div>
                                    </td>
                                    <td class="align-middle"><small class="text-muted"><?php echo htmlspecialchars($user['email']); ?></small></td>
                                    <td class="align-middle">
                                        <?php
                                        $roleColors = ['admin' => 'danger', 'faculty' => 'success', 'student' => 'primary'];
                                        $color = $roleColors[$user['role']] ?? 'secondary';
                                        ?>
                                        <span class="badge bg-<?php echo $color; ?> bg-opacity-10 text-<?php echo $color; ?> border border-<?php echo $color; ?>">
                                            <?php echo ucfirst($user['role']); ?>
                                        </span>
                                    </td>
                                    <td class="align-middle">
                                        <span class="badge bg-<?php echo $user['status']=='active'?'success':'secondary'; ?> bg-opacity-10 text-<?php echo $user['status']=='active'?'success':'secondary'; ?> border border-<?php echo $user['status']=='active'?'success':'secondary'; ?>">
                                            <?php echo ucfirst($user['status']); ?>
                                        </span>
                                    </td>
                                    <td class="align-middle text-end">
                                        <a href="edit-user.php?id=<?php echo $user['id']; ?>" class="btn btn-sm btn-light" title="Edit User">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                    <?php else: ?>
                    <div class="text-center py-5">
                        <div class="avatar-xl bg-light rounded-circle d-inline-flex align-items-center justify-content-center mb-3">
                            <i class="fas fa-users fa-2x text-muted"></i>
                        </div>
                        <h6 class="text-muted">No users found</h6>
                        <p class="text-muted small mb-3">Start by adding your first user</p>
                        <a href="add-user.php" class="btn btn-primary">
                            <i class="fas fa-plus me-1"></i>Add User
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
</body>
</html>
