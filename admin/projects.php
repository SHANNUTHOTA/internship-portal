<?php
session_start();
require_once '../config/config.php';
requireRole(['admin']);
$conn = getDBConnection();

// Get all projects with student and faculty details
$stmt = $conn->query("
    SELECT p.*, s.roll_number, u.name as student_name, 
           f.employee_id, fu.name as faculty_name
    FROM projects p 
    JOIN students s ON p.student_id = s.id 
    JOIN users u ON s.user_id = u.id 
    LEFT JOIN faculty f ON p.faculty_id = f.id
    LEFT JOIN users fu ON f.user_id = fu.id
    ORDER BY p.created_at DESC
");
$projects = $stmt->fetchAll();

// Get all faculty for assignment dropdown
$stmt = $conn->query("
    SELECT f.id, u.name, f.employee_id, f.department 
    FROM faculty f 
    JOIN users u ON f.user_id = u.id
    WHERE u.status = 'active'
    ORDER BY u.name
");
$facultyList = $stmt->fetchAll();

// Get statistics
$stmt = $conn->query("SELECT COUNT(*) as count FROM projects WHERE status = 'approved'");
$approvedCount = $stmt->fetch()['count'];

$stmt = $conn->query("SELECT COUNT(*) as count FROM projects WHERE status = 'proposed'");
$proposedCount = $stmt->fetch()['count'];

$stmt = $conn->query("SELECT COUNT(*) as count FROM projects WHERE status = 'in_progress'");
$inProgressCount = $stmt->fetch()['count'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>All Projects - Admin Portal</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="../assets/css/style.css?v=<?php echo time(); ?>">
</head>
<body>
    <?php 
    $pageTitle = 'All Projects';
    include 'includes/sidebar.php'; 
    ?>
    <div class="main-content">
        <?php include 'includes/topbar.php'; ?>
        
        <!-- Statistics Cards -->
        <div class="row g-3 mb-4">
            <div class="col-md-3">
                <div class="card border-0 shadow-sm">
                    <div class="card-body">
                        <div class="d-flex align-items-center">
                            <div class="flex-shrink-0">
                                <i class="fas fa-project-diagram fa-2x text-primary"></i>
                            </div>
                            <div class="flex-grow-1 ms-3">
                                <h6 class="mb-0 text-muted">Total Projects</h6>
                                <h3 class="mb-0"><?php echo count($projects); ?></h3>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card border-0 shadow-sm">
                    <div class="card-body">
                        <div class="d-flex align-items-center">
                            <div class="flex-shrink-0">
                                <i class="fas fa-check-circle fa-2x text-success"></i>
                            </div>
                            <div class="flex-grow-1 ms-3">
                                <h6 class="mb-0 text-muted">Approved</h6>
                                <h3 class="mb-0"><?php echo $approvedCount; ?></h3>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card border-0 shadow-sm">
                    <div class="card-body">
                        <div class="d-flex align-items-center">
                            <div class="flex-shrink-0">
                                <i class="fas fa-spinner fa-2x text-info"></i>
                            </div>
                            <div class="flex-grow-1 ms-3">
                                <h6 class="mb-0 text-muted">In Progress</h6>
                                <h3 class="mb-0"><?php echo $inProgressCount; ?></h3>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card border-0 shadow-sm">
                    <div class="card-body">
                        <div class="d-flex align-items-center">
                            <div class="flex-shrink-0">
                                <i class="fas fa-clock fa-2x text-warning"></i>
                            </div>
                            <div class="flex-grow-1 ms-3">
                                <h6 class="mb-0 text-muted">Proposed</h6>
                                <h3 class="mb-0"><?php echo $proposedCount; ?></h3>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="container-fluid">
            <?php if (isset($_SESSION['success'])): ?>
                <div class="alert alert-success alert-dismissible fade show">
                    <?php echo $_SESSION['success']; unset($_SESSION['success']); ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>
            
            <?php if (isset($_SESSION['error'])): ?>
                <div class="alert alert-danger alert-dismissible fade show">
                    <?php echo $_SESSION['error']; unset($_SESSION['error']); ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>
            
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-0 pt-4 pb-3">
                    <div class="d-flex justify-content-between align-items-center">
                        <h5 class="mb-0 fw-bold"><i class="fas fa-project-diagram text-primary me-2"></i>All Student Projects</h5>
                        <div class="btn-group" role="group">
                            <input type="radio" class="btn-check" name="statusFilter" id="filterAll" value="all" checked>
                            <label class="btn btn-outline-primary btn-sm" for="filterAll">All</label>
                            
                            <input type="radio" class="btn-check" name="statusFilter" id="filterProposed" value="proposed">
                            <label class="btn btn-outline-warning btn-sm" for="filterProposed">
                                Proposed (<?php echo $proposedCount; ?>)
                            </label>
                            
                            <input type="radio" class="btn-check" name="statusFilter" id="filterApproved" value="approved">
                            <label class="btn btn-outline-success btn-sm" for="filterApproved">Approved</label>
                            
                            <input type="radio" class="btn-check" name="statusFilter" id="filterInProgress" value="in_progress">
                            <label class="btn btn-outline-info btn-sm" for="filterInProgress">In Progress</label>
                        </div>
                    </div>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th class="border-0">Student</th>
                                    <th class="border-0">Project Title</th>
                                    <th class="border-0">Type</th>
                                    <th class="border-0">Faculty Guide</th>
                                    <th class="border-0">Status</th>
                                    <th class="border-0">Start Date</th>
                                    <th class="border-0 text-end">Actions</th>
                                </tr>
                            </thead>
                            <tbody id="projectsTableBody">
                                <?php foreach ($projects as $project): ?>
                                <tr data-status="<?php echo $project['status']; ?>">
                                    <td class="align-middle">
                                        <strong><?php echo htmlspecialchars($project['student_name']); ?></strong><br>
                                        <small class="text-muted"><?php echo htmlspecialchars($project['roll_number']); ?></small>
                                    </td>
                                    <td class="align-middle"><strong><?php echo htmlspecialchars($project['title']); ?></strong></td>
                                    <td class="align-middle">
                                        <span class="badge bg-info bg-opacity-10 text-info border border-info">
                                            <?php echo ucfirst(str_replace('_', ' ', $project['project_type'])); ?>
                                        </span>
                                    </td>
                                    <td class="align-middle">
                                        <?php if ($project['faculty_name']): ?>
                                            <?php echo htmlspecialchars($project['faculty_name']); ?><br>
                                            <small class="text-muted"><?php echo htmlspecialchars($project['employee_id']); ?></small>
                                        <?php else: ?>
                                            <span class="text-muted">Not assigned</span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="align-middle">
                                        <?php
                                        $statusColors = [
                                            'approved' => 'success',
                                            'in_progress' => 'info',
                                            'completed' => 'primary',
                                            'rejected' => 'danger',
                                            'proposed' => 'warning'
                                        ];
                                        $color = $statusColors[$project['status']] ?? 'secondary';
                                        ?>
                                        <span class="badge bg-<?php echo $color; ?> bg-opacity-10 text-<?php echo $color; ?> border border-<?php echo $color; ?>">
                                            <?php echo ucfirst(str_replace('_', ' ', $project['status'])); ?>
                                        </span>
                                    </td>
                                    <td class="align-middle"><?php echo $project['start_date'] ? formatDate($project['start_date']) : '-'; ?></td>
                                    <td class="align-middle text-end">
                                <?php if ($project['status'] === 'proposed'): ?>
                                    <button class="btn btn-sm btn-success" 
                                            onclick="approveProject(<?php echo $project['id']; ?>, '<?php echo addslashes($project['title']); ?>')"
                                            title="Approve & Assign Faculty">
                                        <i class="fas fa-check"></i>
                                    </button>
                                    <button class="btn btn-sm btn-danger" 
                                            onclick="rejectProject(<?php echo $project['id']; ?>, '<?php echo addslashes($project['title']); ?>')"
                                            title="Reject Proposal">
                                        <i class="fas fa-times"></i>
                                    </button>
                                <?php endif; ?>
                                <button class="btn btn-sm btn-outline-primary" 
                                        onclick="viewProject(<?php echo $project['id']; ?>)"
                                        title="View Details">
                                    <i class="fas fa-eye"></i>
                                </button>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                        <?php if (empty($projects)): ?>
                        <tr>
                            <td colspan="7" class="text-center text-muted">No projects found</td>
                        </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    
    <!-- Approve Project Modal -->
    <div class="modal fade" id="approveModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header bg-success text-white">
                    <h5 class="modal-title"><i class="fas fa-check-circle"></i> Approve Project</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <form action="approve-project.php" method="POST">
                    <div class="modal-body">
                        <input type="hidden" name="project_id" id="approve_project_id">
                        <input type="hidden" name="action" value="approve">
                        
                        <div class="alert alert-info">
                            <i class="fas fa-info-circle"></i> You are approving: <strong id="approve_project_title"></strong>
                        </div>
                        
                        <div class="mb-3">
                            <label for="faculty_id" class="form-label">Assign Faculty Guide <span class="text-danger">*</span></label>
                            <select class="form-select" id="faculty_id" name="faculty_id" required>
                                <option value="">Select Faculty</option>
                                <?php foreach ($facultyList as $faculty): ?>
                                    <option value="<?php echo $faculty['id']; ?>">
                                        <?php echo htmlspecialchars($faculty['name']); ?> 
                                        (<?php echo htmlspecialchars($faculty['department']); ?>)
                                    </option>
                                <?php endforeach; ?>
                            </select>
                            <small class="text-muted">A faculty guide must be assigned to approve the project</small>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-success">
                            <i class="fas fa-check"></i> Approve & Assign
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    
    <!-- Reject Project Modal -->
    <div class="modal fade" id="rejectModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header bg-danger text-white">
                    <h5 class="modal-title"><i class="fas fa-times-circle"></i> Reject Project</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <form action="approve-project.php" method="POST">
                    <div class="modal-body">
                        <input type="hidden" name="project_id" id="reject_project_id">
                        <input type="hidden" name="action" value="reject">
                        
                        <div class="alert alert-warning">
                            <i class="fas fa-exclamation-triangle"></i> You are rejecting: <strong id="reject_project_title"></strong>
                        </div>
                        
                        <div class="mb-3">
                            <label for="rejection_reason" class="form-label">Reason for Rejection <span class="text-danger">*</span></label>
                            <textarea class="form-control" id="rejection_reason" name="rejection_reason" rows="4" required 
                                      placeholder="Explain why this project is being rejected. This will help the student improve..."></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-danger">
                            <i class="fas fa-times"></i> Reject Project
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Filter projects by status
        document.querySelectorAll('input[name="statusFilter"]').forEach(function(radio) {
            radio.addEventListener('change', function() {
                const selectedStatus = this.value;
                const rows = document.querySelectorAll('#projectsTableBody tr');
                
                rows.forEach(function(row) {
                    if (selectedStatus === 'all' || row.getAttribute('data-status') === selectedStatus) {
                        row.style.display = '';
                    } else {
                        row.style.display = 'none';
                    }
                });
            });
        });
        
        function approveProject(id, title) {
            document.getElementById('approve_project_id').value = id;
            document.getElementById('approve_project_title').textContent = title;
            new bootstrap.Modal(document.getElementById('approveModal')).show();
        }
        
        function rejectProject(id, title) {
            document.getElementById('reject_project_id').value = id;
            document.getElementById('reject_project_title').textContent = title;
            new bootstrap.Modal(document.getElementById('rejectModal')).show();
        }
        
        function viewProject(id) {
            window.location.href = 'project-details.php?id=' + id;
        }
    </script>
</body>
</html>
