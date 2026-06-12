<?php
session_start();
require_once '../config/config.php';

// Check if user is admin
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    $_SESSION['error'] = 'Unauthorized access';
    header("Location: ../login.php");
    exit();
}

$conn = getDBConnection();

// Fetch pending users
$stmt = $conn->prepare("
    SELECT u.*, 
           CASE 
               WHEN u.role = 'student' THEN s.department 
               WHEN u.role = 'faculty' THEN f.department 
               ELSE NULL 
           END as department,
           CASE 
               WHEN u.role = 'student' THEN s.roll_number 
               WHEN u.role = 'faculty' THEN f.employee_id 
               ELSE NULL 
           END as identifier
    FROM users u
    LEFT JOIN students s ON u.id = s.user_id AND u.role = 'student'
    LEFT JOIN faculty f ON u.id = f.user_id AND u.role = 'faculty'
    WHERE u.approval_status = 'pending'
    ORDER BY u.created_at DESC
");
$stmt->execute();
$pendingUsers = $stmt->fetchAll();

// Fetch approved users
$stmt = $conn->prepare("
    SELECT u.*, 
           CASE 
               WHEN u.role = 'student' THEN s.department 
               WHEN u.role = 'faculty' THEN f.department 
               ELSE NULL 
           END as department
    FROM users u
    LEFT JOIN students s ON u.id = s.user_id AND u.role = 'student'
    LEFT JOIN faculty f ON u.id = f.user_id AND u.role = 'faculty'
    WHERE u.approval_status = 'approved'
    ORDER BY u.approved_at DESC
    LIMIT 20
");
$stmt->execute();
$approvedUsers = $stmt->fetchAll();

// Fetch rejected users
$stmt = $conn->prepare("
    SELECT u.*, 
           CASE 
               WHEN u.role = 'student' THEN s.department 
               WHEN u.role = 'faculty' THEN f.department 
               ELSE NULL 
           END as department
    FROM users u
    LEFT JOIN students s ON u.id = s.user_id AND u.role = 'student'
    LEFT JOIN faculty f ON u.id = f.user_id AND u.role = 'faculty'
    WHERE u.approval_status = 'rejected'
    ORDER BY u.updated_at DESC
    LIMIT 10
");
$stmt->execute();
$rejectedUsers = $stmt->fetchAll();

$pageTitle = 'User Approvals';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $pageTitle; ?> - Admin Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <div class="wrapper">
        <?php include 'includes/sidebar.php'; ?>

        <div class="main-content">
            <?php include 'includes/topbar.php'; ?>

            <div class="container-fluid px-4 py-4">
                <!-- Header -->
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <div>
                        <h1 class="h3 mb-0">User Approvals</h1>
                        <p class="text-muted">Manage pending user registrations</p>
                    </div>
                </div>

                <?php if (isset($_SESSION['success'])): ?>
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <i class="fas fa-check-circle me-2"></i><?php echo $_SESSION['success']; unset($_SESSION['success']); ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>

                <?php if (isset($_SESSION['error'])): ?>
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <i class="fas fa-exclamation-circle me-2"></i><?php echo $_SESSION['error']; unset($_SESSION['error']); ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>

                <!-- Statistics Cards -->
                <div class="row g-4 mb-4">
                    <div class="col-md-4">
                        <div class="card border-0 shadow-sm h-100">
                            <div class="card-body">
                                <div class="d-flex align-items-center">
                                    <div class="flex-shrink-0">
                                        <div class="rounded-circle bg-warning bg-opacity-10 p-3">
                                            <i class="fas fa-clock fa-2x text-warning"></i>
                                        </div>
                                    </div>
                                    <div class="flex-grow-1 ms-3">
                                        <h6 class="mb-0 text-muted">Pending Approvals</h6>
                                        <h2 class="mb-0 fw-bold"><?php echo count($pendingUsers); ?></h2>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card border-0 shadow-sm h-100">
                            <div class="card-body">
                                <div class="d-flex align-items-center">
                                    <div class="flex-shrink-0">
                                        <div class="rounded-circle bg-success bg-opacity-10 p-3">
                                            <i class="fas fa-check fa-2x text-success"></i>
                                        </div>
                                    </div>
                                    <div class="flex-grow-1 ms-3">
                                        <h6 class="mb-0 text-muted">Recently Approved</h6>
                                        <h2 class="mb-0 fw-bold"><?php echo count($approvedUsers); ?></h2>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card border-0 shadow-sm h-100">
                            <div class="card-body">
                                <div class="d-flex align-items-center">
                                    <div class="flex-shrink-0">
                                        <div class="rounded-circle bg-danger bg-opacity-10 p-3">
                                            <i class="fas fa-times fa-2x text-danger"></i>
                                        </div>
                                    </div>
                                    <div class="flex-grow-1 ms-3">
                                        <h6 class="mb-0 text-muted">Recently Rejected</h6>
                                        <h2 class="mb-0 fw-bold"><?php echo count($rejectedUsers); ?></h2>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Pending Users -->
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-header bg-white border-bottom py-3">
                        <div class="d-flex align-items-center">
                            <div class="flex-shrink-0">
                                <div class="rounded-circle bg-warning bg-opacity-10 p-2">
                                    <i class="fas fa-clock text-warning"></i>
                                </div>
                            </div>
                            <div class="flex-grow-1 ms-3">
                                <h5 class="mb-0 fw-bold">Pending Approvals</h5>
                                <small class="text-muted">Review and approve new user registrations</small>
                            </div>
                            <?php if (count($pendingUsers) > 0): ?>
                            <span class="badge bg-warning rounded-pill"><?php echo count($pendingUsers); ?> pending</span>
                            <?php endif; ?>
                        </div>
                    </div>
                    <div class="card-body p-0">
                        <?php if (count($pendingUsers) > 0): ?>
                            <div class="table-responsive">
                                <table class="table table-hover align-middle mb-0">
                                    <thead class="table-light">
                                        <tr>
                                            <th class="ps-4">User</th>
                                            <th>Role</th>
                                            <th>Department</th>
                                            <th>ID Number</th>
                                            <th>Contact</th>
                                            <th>Registered</th>
                                            <th class="text-center pe-4">Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($pendingUsers as $user): ?>
                                            <tr>
                                                <td class="ps-4">
                                                    <div class="d-flex align-items-center">
                                                        <div class="flex-shrink-0">
                                                            <?php if ($user['profile_photo']): ?>
                                                                <img src="../<?php echo $user['profile_photo']; ?>" alt="Avatar" class="rounded-circle" style="width: 40px; height: 40px; object-fit: cover;">
                                                            <?php else: ?>
                                                                <div class="rounded-circle bg-primary bg-opacity-10 d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
                                                                    <span class="text-primary fw-bold"><?php echo strtoupper(substr($user['name'], 0, 1)); ?></span>
                                                                </div>
                                                            <?php endif; ?>
                                                        </div>
                                                        <div class="flex-grow-1 ms-3">
                                                            <div class="fw-semibold"><?php echo htmlspecialchars($user['name']); ?></div>
                                                            <small class="text-muted"><?php echo htmlspecialchars($user['email']); ?></small>
                                                        </div>
                                                    </div>
                                                </td>
                                                <td>
                                                    <span class="badge rounded-pill bg-<?php 
                                                        echo $user['role'] === 'student' ? 'primary' : 
                                                            ($user['role'] === 'faculty' ? 'info' : 'secondary'); 
                                                    ?>">
                                                        <i class="fas fa-<?php 
                                                            echo $user['role'] === 'student' ? 'user-graduate' : 
                                                                ($user['role'] === 'faculty' ? 'chalkboard-teacher' : 'user-shield'); 
                                                        ?> me-1"></i>
                                                        <?php echo ucfirst($user['role']); ?>
                                                    </span>
                                                </td>
                                                <td><?php echo htmlspecialchars($user['department'] ?? '-'); ?></td>
                                                <td>
                                                    <?php if ($user['identifier']): ?>
                                                        <code class="text-dark"><?php echo htmlspecialchars($user['identifier']); ?></code>
                                                    <?php else: ?>
                                                        <span class="text-muted">-</span>
                                                    <?php endif; ?>
                                                </td>
                                                <td>
                                                    <?php if ($user['phone']): ?>
                                                        <small><i class="fas fa-phone text-muted me-1"></i><?php echo htmlspecialchars($user['phone']); ?></small>
                                                    <?php else: ?>
                                                        <span class="text-muted">-</span>
                                                    <?php endif; ?>
                                                </td>
                                                <td>
                                                    <small class="text-muted">
                                                        <i class="far fa-calendar me-1"></i>
                                                        <?php echo date('M d, Y', strtotime($user['created_at'])); ?>
                                                    </small>
                                                </td>
                                                <td class="text-center pe-4">
                                                    <div class="btn-group" role="group">
                                                        <button class="btn btn-sm btn-success" onclick="approveUser(<?php echo $user['id']; ?>)" title="Approve">
                                                            <i class="fas fa-check"></i>
                                                        </button>
                                                        <button class="btn btn-sm btn-danger" onclick="showRejectModal(<?php echo $user['id']; ?>, '<?php echo htmlspecialchars($user['name']); ?>')" title="Reject">
                                                            <i class="fas fa-times"></i>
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
                                <div class="mb-3">
                                    <i class="fas fa-inbox fa-4x text-muted opacity-50"></i>
                                </div>
                                <h5 class="text-muted">No Pending Approvals</h5>
                                <p class="text-muted mb-0">All user registrations have been processed</p>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Approved Users -->
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-header bg-white border-bottom py-3">
                        <div class="d-flex align-items-center">
                            <div class="flex-shrink-0">
                                <div class="rounded-circle bg-success bg-opacity-10 p-2">
                                    <i class="fas fa-check text-success"></i>
                                </div>
                            </div>
                            <div class="flex-grow-1 ms-3">
                                <h5 class="mb-0 fw-bold">Recently Approved Users</h5>
                                <small class="text-muted">Last 20 approved registrations</small>
                            </div>
                        </div>
                    </div>
                    <div class="card-body p-0">
                        <?php if (count($approvedUsers) > 0): ?>
                            <div class="table-responsive">
                                <table class="table table-hover align-middle mb-0">
                                    <thead class="table-light">
                                        <tr>
                                            <th class="ps-4">Name</th>
                                            <th>Email</th>
                                            <th>Role</th>
                                            <th>Department</th>
                                            <th class="pe-4">Approved On</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($approvedUsers as $user): ?>
                                            <tr>
                                                <td class="ps-4">
                                                    <div class="d-flex align-items-center">
                                                        <i class="fas fa-check-circle text-success me-2"></i>
                                                        <span class="fw-semibold"><?php echo htmlspecialchars($user['name']); ?></span>
                                                    </div>
                                                </td>
                                                <td><small class="text-muted"><?php echo htmlspecialchars($user['email']); ?></small></td>
                                                <td>
                                                    <span class="badge rounded-pill bg-<?php 
                                                        echo $user['role'] === 'student' ? 'primary' : 
                                                            ($user['role'] === 'faculty' ? 'info' : 'secondary'); 
                                                    ?>"><?php echo ucfirst($user['role']); ?></span>
                                                </td>
                                                <td><?php echo htmlspecialchars($user['department'] ?? '-'); ?></td>
                                                <td class="pe-4">
                                                    <small class="text-muted">
                                                        <i class="far fa-calendar me-1"></i>
                                                        <?php echo date('M d, Y', strtotime($user['approved_at'] ?? $user['created_at'])); ?>
                                                    </small>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        <?php else: ?>
                            <div class="text-center py-5">
                                <div class="mb-3">
                                    <i class="fas fa-user-check fa-4x text-muted opacity-50"></i>
                                </div>
                                <p class="text-muted mb-0">No approved users yet</p>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Reject Modal -->
    <div class="modal fade" id="rejectModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <form id="rejectForm" method="POST" action="approve-user.php">
                    <div class="modal-header bg-danger text-white">
                        <h5 class="modal-title"><i class="fas fa-times-circle me-2"></i>Reject User Registration</h5>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <input type="hidden" name="action" value="reject">
                        <input type="hidden" name="user_id" id="rejectUserId">
                        <p>Are you sure you want to reject the registration of <strong id="rejectUserName"></strong>?</p>
                        <div class="mb-3">
                            <label for="rejectionReason" class="form-label">Reason for Rejection</label>
                            <textarea class="form-control" name="rejection_reason" id="rejectionReason" rows="3" required placeholder="Please provide a reason for rejection..."></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-danger">
                            <i class="fas fa-times me-2"></i>Reject User
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="../assets/js/main.js"></script>
    <script>
        function approveUser(userId) {
            if (confirm('Are you sure you want to approve this user?')) {
                const form = document.createElement('form');
                form.method = 'POST';
                form.action = 'approve-user.php';
                
                const actionInput = document.createElement('input');
                actionInput.type = 'hidden';
                actionInput.name = 'action';
                actionInput.value = 'approve';
                
                const userIdInput = document.createElement('input');
                userIdInput.type = 'hidden';
                userIdInput.name = 'user_id';
                userIdInput.value = userId;
                
                form.appendChild(actionInput);
                form.appendChild(userIdInput);
                document.body.appendChild(form);
                form.submit();
            }
        }
        
        function showRejectModal(userId, userName) {
            document.getElementById('rejectUserId').value = userId;
            document.getElementById('rejectUserName').textContent = userName;
            new bootstrap.Modal(document.getElementById('rejectModal')).show();
        }
    </script>
</body>
</html>
