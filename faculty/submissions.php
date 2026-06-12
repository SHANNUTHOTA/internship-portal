<?php
require_once 'includes/init.php';

// Get all submissions for projects assigned to this faculty
$stmt = $conn->prepare("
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
    WHERE p.faculty_id = ?
    ORDER BY ps.submitted_at DESC
");
$stmt->execute([$facultyId]);
$submissions = $stmt->fetchAll();

$pageTitle = 'Review Submissions';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Review Submissions - Faculty Portal</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="../assets/css/style.css?v=<?php echo time(); ?>">
</head>
<body>
    <?php include 'includes/sidebar.php'; ?>
    
    <!-- Main Content -->
    <div class="main-content">
        <?php include 'includes/topbar.php'; ?>

        <!-- Content Container -->
        <div class="container-fluid">
            
            <?php if (isset($_SESSION['success'])): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <?php 
                echo $_SESSION['success']; 
                unset($_SESSION['success']);
                ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
            <?php endif; ?>

            <?php if (isset($_SESSION['error'])): ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <?php 
                echo $_SESSION['error']; 
                unset($_SESSION['error']);
                ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
            <?php endif; ?>
            
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-0 pt-4 pb-3">
                    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
                        <h5 class="mb-0 fw-bold">
                            <i class="fas fa-file-alt text-warning me-2"></i>Progress Submissions
                        </h5>
                        <div class="d-flex gap-2">
                            <button class="btn btn-sm btn-outline-secondary" data-bs-toggle="collapse" data-bs-target="#filterSection">
                                <i class="fas fa-filter me-1"></i>Filter
                            </button>
                            <button class="btn btn-sm btn-outline-secondary" onclick="exportToCSV()">
                                <i class="fas fa-download me-1"></i>Export
                            </button>
                        </div>
                    </div>
                </div>
                
                <!-- Filter Section -->
                <div class="collapse" id="filterSection">
                    <div class="card-body border-bottom bg-light">
                        <div class="row g-3">
                            <div class="col-md-3">
                                <label class="form-label small">Status</label>
                                <select class="form-select form-select-sm" id="filterStatus">
                                    <option value="">All Status</option>
                                    <option value="pending">Pending</option>
                                    <option value="reviewed">Approved</option>
                                    <option value="needs_revision">Rejected</option>
                                </select>
                            </div>
                            <div class="col-md-3">
                                <label class="form-label small">Project</label>
                                <select class="form-select form-select-sm" id="filterProject">
                                    <option value="">All Projects</option>
                                    <?php 
                                    $projects = array_unique(array_column($submissions, 'project_title'));
                                    foreach ($projects as $project): 
                                    ?>
                                    <option value="<?php echo htmlspecialchars($project); ?>">
                                        <?php echo htmlspecialchars($project); ?>
                                    </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-md-3">
                                <label class="form-label small">Student</label>
                                <input type="text" class="form-control form-control-sm" id="filterStudent" placeholder="Search student...">
                            </div>
                            <div class="col-md-3">
                                <label class="form-label small">Week</label>
                                <select class="form-select form-select-sm" id="filterWeek">
                                    <option value="">All Weeks</option>
                                    <?php 
                                    $weeks = array_unique(array_column($submissions, 'week_number'));
                                    sort($weeks);
                                    foreach ($weeks as $week): 
                                    ?>
                                    <option value="<?php echo $week; ?>">Week <?php echo $week; ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                        <div class="row mt-2">
                            <div class="col-12">
                                <button class="btn btn-sm btn-primary" onclick="applyFilters()">
                                    <i class="fas fa-check"></i> Apply Filters
                                </button>
                                <button class="btn btn-sm btn-secondary" onclick="clearFilters()">
                                    <i class="fas fa-times"></i> Clear
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="card-body">
                    <?php if (count($submissions) > 0): ?>
                    <div class="table-responsive">
                        <table class="table table-hover" id="submissionsTable">
                            <thead class="table-light">
                                <tr>
                                    <th class="border-0">Student</th>
                                    <th class="border-0">Project</th>
                                    <th class="border-0">Week</th>
                                    <th class="border-0">Status</th>
                                    <th class="border-0">Submitted On</th>
                                    <th class="border-0">File</th>
                                    <th class="border-0 text-end">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($submissions as $submission): ?>
                                <tr data-status="<?php echo htmlspecialchars($submission['status']); ?>"
                                    data-project="<?php echo htmlspecialchars($submission['project_title']); ?>"
                                    data-student="<?php echo htmlspecialchars($submission['student_name']); ?>"
                                    data-week="<?php echo $submission['week_number']; ?>">
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="avatar-sm bg-warning bg-opacity-10 rounded-circle d-flex align-items-center justify-content-center me-2">
                                                <i class="fas fa-user text-warning"></i>
                                            </div>
                                            <div>
                                                <div class="fw-semibold"><?php echo htmlspecialchars($submission['student_name']); ?></div>
                                                <small class="text-muted"><?php echo htmlspecialchars($submission['roll_number']); ?></small>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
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
                                        <?php
                                        $statusColors = [
                                            'reviewed' => 'success',
                                            'needs_revision' => 'danger',
                                            'pending' => 'warning'
                                        ];
                                        $statusLabels = [
                                            'reviewed' => 'Approved',
                                            'needs_revision' => 'Rejected',
                                            'pending' => 'Pending'
                                        ];
                                        $color = $statusColors[$submission['status']] ?? 'secondary';
                                        $label = $statusLabels[$submission['status']] ?? ucfirst($submission['status']);
                                        ?>
                                        <span class="badge bg-<?php echo $color; ?> bg-opacity-10 text-<?php echo $color; ?> border border-<?php echo $color; ?>">
                                            <?php echo $label; ?>
                                        </span>
                                    </td>
                                    <td><?php echo date('d M Y H:i', strtotime($submission['submitted_at'])); ?></td>
                                    
                                    <!-- File Column -->
                                    <td>
                                        <?php if (!empty($submission['attachments'])): ?>
                                            <?php 
                                            // Get the file path - remove leading slash if present
                                            $filePath = ltrim($submission['attachments'], '/');
                                            $fullPath = '../' . $filePath;
                                            $fileName = basename($filePath);
                                            $fileExists = file_exists($fullPath);
                                            ?>
                                            <?php if ($fileExists): ?>
                                                <div class="btn-group" role="group">
                                                    <a href="<?php echo htmlspecialchars($fullPath); ?>" 
                                                       class="btn btn-sm btn-outline-primary" 
                                                       target="_blank"
                                                       title="View File">
                                                        <i class="fas fa-eye"></i>
                                                    </a>
                                                    <a href="<?php echo htmlspecialchars($fullPath); ?>" 
                                                       class="btn btn-sm btn-outline-success" 
                                                       download="<?php echo htmlspecialchars($fileName); ?>"
                                                       title="Download">
                                                        <i class="fas fa-download"></i>
                                                    </a>
                                                </div>
                                                <small class="d-block text-muted mt-1" title="<?php echo htmlspecialchars($filePath); ?>">
                                                    <?php echo htmlspecialchars($fileName); ?>
                                                </small>
                                            <?php else: ?>
                                                <span class="text-danger" title="Path: <?php echo htmlspecialchars($filePath); ?>">
                                                    <i class="fas fa-exclamation-triangle"></i> File Missing
                                                </span>
                                                <small class="d-block text-muted"><?php echo htmlspecialchars($fileName); ?></small>
                                            <?php endif; ?>
                                        <?php else: ?>
                                            <div class="text-center">
                                                <i class="fas fa-file-excel text-muted" style="font-size: 1.5rem;"></i>
                                                <small class="d-block text-muted">No attachment</small>
                                                <small class="d-block text-muted" style="font-size: 0.75rem;">Student didn't upload a file</small>
                                            </div>
                                        <?php endif; ?>
                                    </td>
                                    
                                    <!-- Actions Column -->
                                    <td>
                                        <div class="btn-group" role="group">
                                            <!-- View Details Button - Always show -->
                                            <button class="btn btn-sm btn-outline-info" 
                                                    onclick="viewSubmissionDetails(<?php echo $submission['id']; ?>)"
                                                    title="View Details">
                                                <i class="fas fa-info-circle"></i>
                                            </button>
                                            
                                            <?php if ($submission['status'] === 'pending'): ?>
                                                <!-- Approve Button - Only for pending -->
                                                <button class="btn btn-sm btn-success" 
                                                        onclick="approveSubmission(<?php echo $submission['id']; ?>)"
                                                        title="Approve">
                                                    <i class="fas fa-check"></i>
                                                </button>
                                                <!-- Reject Button - Only for pending -->
                                                <button class="btn btn-sm btn-danger" 
                                                        onclick="showRejectModal(<?php echo $submission['id']; ?>)"
                                                        title="Reject">
                                                    <i class="fas fa-times"></i>
                                                </button>
                                            <?php else: ?>
                                                <!-- View Feedback Button - For reviewed/rejected -->
                                                <button class="btn btn-sm btn-outline-secondary" 
                                                        onclick="viewFeedback(<?php echo $submission['id']; ?>)"
                                                        title="View Feedback">
                                                    <i class="fas fa-comment"></i>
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

    <!-- Rejection Feedback Modal -->
    <div class="modal fade" id="rejectModal" tabindex="-1" aria-labelledby="rejectModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="rejectModalLabel">Reject Submission</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form id="rejectForm" action="review-submission.php" method="POST">
                    <input type="hidden" name="submission_id" id="reject_submission_id">
                    <input type="hidden" name="status" value="rejected">
                    <div class="modal-body">
                        <div class="alert alert-warning">
                            <i class="fas fa-exclamation-triangle"></i> Please provide a reason for rejection. This will help the student improve their work.
                        </div>
                        <div class="mb-3">
                            <label for="rejection_reason" class="form-label">Reason for Rejection <span class="text-danger">*</span></label>
                            <textarea class="form-control" id="rejection_reason" name="rejection_reason" rows="4" required placeholder="Explain what needs to be improved..."></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-danger">Reject Submission</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="../assets/js/main.js"></script>
    <script>
        // Approve submission directly
        function approveSubmission(submissionId) {
            if (confirm('Are you sure you want to approve this submission?')) {
                const form = document.createElement('form');
                form.method = 'POST';
                form.action = 'review-submission.php';
                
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
        
        // View submission details (placeholder - can be enhanced)
        function viewSubmissionDetails(submissionId) {
            // Show details in a modal (to be implemented) or redirect
            alert('Submission Details for ID: ' + submissionId + '\n\nThis feature will show:\n- Work done\n- Challenges faced\n- Next week plan\n- Hours worked\n- Feedback (if any)\n\nFor now, you can approve/reject directly from the table.');
        }
        
        // View feedback for reviewed/rejected submissions
        function viewFeedback(submissionId) {
            // Show feedback in a modal or alert
            alert('View Feedback for Submission ID: ' + submissionId + '\n\nThis will show the feedback/comments given during review.\n\nNote: This is a placeholder. The full feedback system can be implemented later.');
        }
        
        // Filter functionality
        function applyFilters() {
            const statusFilter = document.getElementById('filterStatus').value.toLowerCase();
            const projectFilter = document.getElementById('filterProject').value.toLowerCase();
            const studentFilter = document.getElementById('filterStudent').value.toLowerCase();
            const weekFilter = document.getElementById('filterWeek').value;
            
            const table = document.getElementById('submissionsTable');
            const rows = table.getElementsByTagName('tbody')[0].getElementsByTagName('tr');
            
            let visibleCount = 0;
            
            for (let i = 0; i < rows.length; i++) {
                const row = rows[i];
                const status = row.getAttribute('data-status').toLowerCase();
                const project = row.getAttribute('data-project').toLowerCase();
                const student = row.getAttribute('data-student').toLowerCase();
                const week = row.getAttribute('data-week');
                
                let showRow = true;
                
                // Apply status filter
                if (statusFilter && status !== statusFilter) {
                    showRow = false;
                }
                
                // Apply project filter
                if (projectFilter && project !== projectFilter) {
                    showRow = false;
                }
                
                // Apply student search filter
                if (studentFilter && !student.includes(studentFilter)) {
                    showRow = false;
                }
                
                // Apply week filter
                if (weekFilter && week !== weekFilter) {
                    showRow = false;
                }
                
                row.style.display = showRow ? '' : 'none';
                if (showRow) visibleCount++;
            }
            
            // Show message if no results
            if (visibleCount === 0) {
                showNoResultsMessage();
            } else {
                hideNoResultsMessage();
            }
        }
        
        function clearFilters() {
            document.getElementById('filterStatus').value = '';
            document.getElementById('filterProject').value = '';
            document.getElementById('filterStudent').value = '';
            document.getElementById('filterWeek').value = '';
            
            const table = document.getElementById('submissionsTable');
            const rows = table.getElementsByTagName('tbody')[0].getElementsByTagName('tr');
            
            for (let i = 0; i < rows.length; i++) {
                rows[i].style.display = '';
            }
            
            hideNoResultsMessage();
        }
        
        function showNoResultsMessage() {
            const tbody = document.getElementById('submissionsTable').getElementsByTagName('tbody')[0];
            let msgRow = document.getElementById('noResultsRow');
            
            if (!msgRow) {
                msgRow = document.createElement('tr');
                msgRow.id = 'noResultsRow';
                msgRow.innerHTML = '<td colspan="6" class="text-center py-4 text-muted"><i class="fas fa-search"></i> No submissions match the selected filters.</td>';
                tbody.appendChild(msgRow);
            }
        }
        
        function hideNoResultsMessage() {
            const msgRow = document.getElementById('noResultsRow');
            if (msgRow) {
                msgRow.remove();
            }
        }
        
        // Export to CSV functionality
        function exportToCSV() {
            const table = document.getElementById('submissionsTable');
            const rows = table.getElementsByTagName('tbody')[0].getElementsByTagName('tr');
            
            // CSV headers
            let csv = 'Student Name,Roll Number,Project Title,Week,Status,Submitted On\n';
            
            // Get only visible rows
            for (let i = 0; i < rows.length; i++) {
                const row = rows[i];
                
                // Skip hidden rows and no results message
                if (row.style.display === 'none' || row.id === 'noResultsRow') {
                    continue;
                }
                
                const student = row.getAttribute('data-student');
                const project = row.getAttribute('data-project');
                const week = row.getAttribute('data-week');
                const status = row.getAttribute('data-status');
                
                // Get roll number and submitted date from cells
                const cells = row.getElementsByTagName('td');
                const rollNumber = cells[0].querySelector('small') ? cells[0].querySelector('small').textContent.trim() : 'N/A';
                const submittedOn = cells[4].textContent.trim();
                
                // Map status to display text
                let statusText = status;
                if (status === 'reviewed') statusText = 'Approved';
                if (status === 'needs_revision') statusText = 'Rejected';
                if (status === 'pending') statusText = 'Pending';
                
                // Escape commas and quotes in CSV
                const escapeCsv = (str) => {
                    if (str.includes(',') || str.includes('"') || str.includes('\n')) {
                        return '"' + str.replace(/"/g, '""') + '"';
                    }
                    return str;
                };
                
                csv += `${escapeCsv(student)},${escapeCsv(rollNumber)},${escapeCsv(project)},Week ${week},${statusText},${submittedOn}\n`;
            }
            
            // Create download link
            const blob = new Blob([csv], { type: 'text/csv;charset=utf-8;' });
            const link = document.createElement('a');
            const url = URL.createObjectURL(blob);
            
            link.setAttribute('href', url);
            link.setAttribute('download', 'submissions_export_' + new Date().toISOString().split('T')[0] + '.csv');
            link.style.visibility = 'hidden';
            
            document.body.appendChild(link);
            link.click();
            document.body.removeChild(link);
        }
        
        // Apply filters when filter inputs change
        document.addEventListener('DOMContentLoaded', function() {
            document.getElementById('filterStudent').addEventListener('input', applyFilters);
        });
    </script>
</body>
</html>
