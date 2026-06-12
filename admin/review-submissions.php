<?php
session_start();
require_once '../config/config.php';
requireRole(['admin']);
$conn = getDBConnection();

// Get ALL submissions from ALL projects (admin sees everything)
$stmt = $conn->query("
    SELECT 
        ps.*, 
        p.title as project_title,
        p.id as project_id,
        s.roll_number,
        u.name as student_name,
        u.email as student_email
    FROM progress_submissions ps
    JOIN projects p ON ps.project_id = p.id
    JOIN students s ON p.student_id = s.id
    JOIN users u ON s.user_id = u.id
    ORDER BY ps.submitted_at DESC
");
$submissions = $stmt->fetchAll();

// Get submission stats
$pendingCount = count(array_filter($submissions, fn($s) => $s['status'] === 'pending'));
$approvedCount = count(array_filter($submissions, fn($s) => $s['status'] === 'reviewed'));
$rejectedCount = count(array_filter($submissions, fn($s) => $s['status'] === 'needs_revision'));
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Review Submissions - Admin Portal</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="../assets/css/style.css?v=<?php echo time(); ?>">
</head>
<body>
    <?php 
    $pageTitle = 'Review Submissions';
    include 'includes/sidebar.php'; 
    ?>
    
    <div class="main-content">
        <?php include 'includes/topbar.php'; ?>

        <div class="container-fluid">
            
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

            <!-- Stats Cards -->
            <div class="row g-3 mb-4">
                <div class="col-md-3">
                    <div class="card border-0 shadow-sm">
                        <div class="card-body">
                            <div class="d-flex align-items-center">
                                <div class="flex-shrink-0">
                                    <i class="fas fa-file-alt fa-2x text-primary"></i>
                                </div>
                                <div class="flex-grow-1 ms-3">
                                    <h6 class="mb-0 text-muted">Total Submissions</h6>
                                    <h3 class="mb-0"><?php echo count($submissions); ?></h3>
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
                                    <h6 class="mb-0 text-muted">Pending Review</h6>
                                    <h3 class="mb-0"><?php echo $pendingCount; ?></h3>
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
                                    <i class="fas fa-times-circle fa-2x text-danger"></i>
                                </div>
                                <div class="flex-grow-1 ms-3">
                                    <h6 class="mb-0 text-muted">Needs Revision</h6>
                                    <h3 class="mb-0"><?php echo $rejectedCount; ?></h3>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-0 pt-4 pb-3">
                    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
                        <h5 class="mb-0 fw-bold">
                            <i class="fas fa-file-alt text-warning me-2"></i>All Student Submissions
                        </h5>
                        <div class="btn-group" role="group">
                            <input type="radio" class="btn-check" name="statusFilter" id="filterAll" value="all" checked>
                            <label class="btn btn-outline-primary btn-sm" for="filterAll">All</label>
                            
                            <input type="radio" class="btn-check" name="statusFilter" id="filterPending" value="pending">
                            <label class="btn btn-outline-warning btn-sm" for="filterPending">
                                Pending (<?php echo $pendingCount; ?>)
                            </label>
                            
                            <input type="radio" class="btn-check" name="statusFilter" id="filterApproved" value="reviewed">
                            <label class="btn btn-outline-success btn-sm" for="filterApproved">Approved</label>
                            
                            <input type="radio" class="btn-check" name="statusFilter" id="filterRejected" value="needs_revision">
                            <label class="btn btn-outline-danger btn-sm" for="filterRejected">Needs Revision</label>
                        </div>
                    </div>
                </div>
                
                <div class="card-body p-0">
                    <?php if (count($submissions) > 0): ?>
                    <div class="table-responsive">
                        <table class="table table-hover mb-0" id="submissionsTable">
                            <thead class="table-light">
                                <tr>
                                    <th class="border-0">Student</th>
                                    <th class="border-0">Project</th>
                                    <th class="border-0">Week</th>
                                    <th class="border-0">Work Done</th>
                                    <th class="border-0">Hours</th>
                                    <th class="border-0">Status</th>
                                    <th class="border-0">Submitted</th>
                                    <th class="border-0">File</th>
                                    <th class="border-0 text-end">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($submissions as $submission): ?>
                                <tr data-status="<?php echo htmlspecialchars($submission['status']); ?>">
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="avatar-sm bg-primary bg-opacity-10 rounded-circle d-flex align-items-center justify-content-center me-2">
                                                <i class="fas fa-user text-primary"></i>
                                            </div>
                                            <div>
                                                <div class="fw-semibold"><?php echo htmlspecialchars($submission['student_name']); ?></div>
                                                <small class="text-muted"><?php echo htmlspecialchars($submission['roll_number']); ?></small>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="align-middle">
                                        <a href="project-details.php?id=<?php echo $submission['project_id']; ?>">
                                            <?php echo htmlspecialchars($submission['project_title']); ?>
                                        </a>
                                    </td>
                                    <td class="align-middle">
                                        <span class="badge bg-info bg-opacity-10 text-info border border-info">
                                            Week <?php echo $submission['week_number']; ?>
                                        </span>
                                    </td>
                                    <td class="align-middle">
                                        <span title="<?php echo htmlspecialchars($submission['work_done']); ?>">
                                            <?php echo htmlspecialchars(substr($submission['work_done'], 0, 50)) . (strlen($submission['work_done']) > 50 ? '...' : ''); ?>
                                        </span>
                                    </td>
                                    <td class="align-middle"><?php echo $submission['hours_worked'] ?? 'N/A'; ?> hrs</td>
                                    <td class="align-middle">
                                        <?php
                                        $statusColors = [
                                            'reviewed' => 'success',
                                            'needs_revision' => 'danger',
                                            'pending' => 'warning'
                                        ];
                                        $statusLabels = [
                                            'reviewed' => 'Approved',
                                            'needs_revision' => 'Needs Revision',
                                            'pending' => 'Pending'
                                        ];
                                        $color = $statusColors[$submission['status']] ?? 'secondary';
                                        $label = $statusLabels[$submission['status']] ?? ucfirst($submission['status']);
                                        ?>
                                        <span class="badge bg-<?php echo $color; ?> bg-opacity-10 text-<?php echo $color; ?> border border-<?php echo $color; ?>">
                                            <?php echo $label; ?>
                                        </span>
                                    </td>
                                    <td class="align-middle"><small><?php echo date('d M Y', strtotime($submission['submitted_at'])); ?></small></td>
                                    
                                    <!-- File Column -->
                                    <td class="align-middle">
                                        <?php if (!empty($submission['attachments'])): ?>
                                            <?php 
                                            $filePath = ltrim($submission['attachments'], '/');
                                            $fullPath = '../' . $filePath;
                                            $fileName = basename($filePath);
                                            $fileExists = file_exists($fullPath);
                                            ?>
                                            <?php if ($fileExists): ?>
                                                <a href="<?php echo htmlspecialchars($fullPath); ?>" class="btn btn-sm btn-outline-primary" target="_blank" title="View File">
                                                    <i class="fas fa-eye"></i>
                                                </a>
                                            <?php else: ?>
                                                <span class="text-danger"><i class="fas fa-exclamation-triangle"></i></span>
                                            <?php endif; ?>
                                        <?php else: ?>
                                            <span class="text-muted">-</span>
                                        <?php endif; ?>
                                    </td>
                                    
                                    <!-- Actions Column -->
                                    <td class="align-middle text-end">
                                        <div class="btn-group" role="group">
                                            <!-- View Details Button -->
                                            <button class="btn btn-sm btn-outline-info" 
                                                    onclick="viewDetails(<?php echo $submission['id']; ?>)"
                                                    title="View Details"
                                                    data-work="<?php echo htmlspecialchars($submission['work_done']); ?>"
                                                    data-challenges="<?php echo htmlspecialchars($submission['challenges_faced'] ?? 'N/A'); ?>"
                                                    data-plan="<?php echo htmlspecialchars($submission['next_week_plan'] ?? 'N/A'); ?>"
                                                    data-hours="<?php echo $submission['hours_worked'] ?? 'N/A'; ?>"
                                                    data-student="<?php echo htmlspecialchars($submission['student_name']); ?>"
                                                    data-project="<?php echo htmlspecialchars($submission['project_title']); ?>"
                                                    data-week="<?php echo $submission['week_number']; ?>"
                                                    id="detail-btn-<?php echo $submission['id']; ?>">
                                                <i class="fas fa-info-circle"></i>
                                            </button>
                                            
                                            <?php if ($submission['status'] === 'pending'): ?>
                                                <!-- Approve Button -->
                                                <button class="btn btn-sm btn-success" 
                                                        onclick="approveSubmission(<?php echo $submission['id']; ?>)"
                                                        title="Approve">
                                                    <i class="fas fa-check"></i>
                                                </button>
                                                <!-- Reject Button -->
                                                <button class="btn btn-sm btn-danger" 
                                                        onclick="showRejectModal(<?php echo $submission['id']; ?>)"
                                                        title="Reject / Needs Revision">
                                                    <i class="fas fa-times"></i>
                                                </button>
                                            <?php endif; ?>
                                        </div>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                    <?php else: ?>
                    <div class="text-center py-5">
                        <div class="avatar-xl bg-light rounded-circle d-inline-flex align-items-center justify-content-center mb-3">
                            <i class="fas fa-file-alt fa-2x text-muted"></i>
                        </div>
                        <h6 class="text-muted">No submissions yet</h6>
                        <p class="text-muted small mb-0">Student submissions will appear here once they submit their progress reports</p>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <!-- View Details Modal -->
    <div class="modal fade" id="detailsModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header bg-info text-white">
                    <h5 class="modal-title"><i class="fas fa-info-circle me-2"></i>Submission Details</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <small class="text-muted d-block">Student</small>
                            <strong id="detail-student"></strong>
                        </div>
                        <div class="col-md-6">
                            <small class="text-muted d-block">Project</small>
                            <strong id="detail-project"></strong>
                        </div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <small class="text-muted d-block">Week</small>
                            <span class="badge bg-info" id="detail-week"></span>
                        </div>
                        <div class="col-md-6">
                            <small class="text-muted d-block">Hours Worked</small>
                            <strong id="detail-hours"></strong>
                        </div>
                    </div>
                    <hr>
                    <div class="mb-3">
                        <h6 class="fw-bold"><i class="fas fa-tasks text-success me-2"></i>Work Done</h6>
                        <p class="bg-light p-3 rounded" id="detail-work"></p>
                    </div>
                    <div class="mb-3">
                        <h6 class="fw-bold"><i class="fas fa-exclamation-triangle text-warning me-2"></i>Challenges Faced</h6>
                        <p class="bg-light p-3 rounded" id="detail-challenges"></p>
                    </div>
                    <div class="mb-3">
                        <h6 class="fw-bold"><i class="fas fa-calendar-check text-primary me-2"></i>Next Week Plan</h6>
                        <p class="bg-light p-3 rounded" id="detail-plan"></p>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Rejection Modal -->
    <div class="modal fade" id="rejectModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header bg-danger text-white">
                    <h5 class="modal-title"><i class="fas fa-times-circle me-2"></i>Reject Submission</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <form action="admin-review-submission.php" method="POST">
                    <input type="hidden" name="submission_id" id="reject_submission_id">
                    <input type="hidden" name="status" value="rejected">
                    <div class="modal-body">
                        <div class="alert alert-warning">
                            <i class="fas fa-exclamation-triangle"></i> Please provide a reason for rejection. This will help the student improve.
                        </div>
                        <div class="mb-3">
                            <label for="rejection_reason" class="form-label">Reason for Rejection <span class="text-danger">*</span></label>
                            <textarea class="form-control" id="rejection_reason" name="rejection_reason" rows="4" required placeholder="Explain what needs to be improved..."></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-danger">
                            <i class="fas fa-times me-1"></i>Reject Submission
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="../assets/js/main.js"></script>
    <script>
        // Filter by status radio buttons
        document.querySelectorAll('input[name="statusFilter"]').forEach(function(radio) {
            radio.addEventListener('change', function() {
                const selectedStatus = this.value;
                const rows = document.querySelectorAll('#submissionsTable tbody tr');
                
                rows.forEach(function(row) {
                    if (selectedStatus === 'all' || row.getAttribute('data-status') === selectedStatus) {
                        row.style.display = '';
                    } else {
                        row.style.display = 'none';
                    }
                });
            });
        });

        // Approve submission directly
        function approveSubmission(submissionId) {
            if (confirm('Are you sure you want to approve this submission?')) {
                const form = document.createElement('form');
                form.method = 'POST';
                form.action = 'admin-review-submission.php';
                
                const idInput = document.createElement('input');
                idInput.type = 'hidden';
                idInput.name = 'submission_id';
                idInput.value = submissionId;
                
                const statusInput = document.createElement('input');
                statusInput.type = 'hidden';
                statusInput.name = 'status';
                statusInput.value = 'approved';
                
                form.appendChild(idInput);
                form.appendChild(statusInput);
                document.body.appendChild(form);
                form.submit();
            }
        }
        
        // Show rejection modal
        function showRejectModal(submissionId) {
            document.getElementById('reject_submission_id').value = submissionId;
            const modal = new bootstrap.Modal(document.getElementById('rejectModal'));
            modal.show();
        }
        
        // View submission details
        function viewDetails(submissionId) {
            const btn = document.getElementById('detail-btn-' + submissionId);
            document.getElementById('detail-student').textContent = btn.getAttribute('data-student');
            document.getElementById('detail-project').textContent = btn.getAttribute('data-project');
            document.getElementById('detail-week').textContent = 'Week ' + btn.getAttribute('data-week');
            document.getElementById('detail-hours').textContent = btn.getAttribute('data-hours') + ' hours';
            document.getElementById('detail-work').textContent = btn.getAttribute('data-work');
            document.getElementById('detail-challenges').textContent = btn.getAttribute('data-challenges');
            document.getElementById('detail-plan').textContent = btn.getAttribute('data-plan');
            
            const modal = new bootstrap.Modal(document.getElementById('detailsModal'));
            modal.show();
        }
    </script>
</body>
</html>
