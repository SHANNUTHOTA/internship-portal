<?php
session_start();
require_once '../config/config.php';
requireRole(['student']);

$conn = getDBConnection();
$student_id = $_SESSION['student_id'];

// Handle file upload
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['upload_document'])) {
    $internship_name = sanitizeInput($_POST['internship_name']);
    $title = sanitizeInput($_POST['title']);
    $document_type = sanitizeInput($_POST['document_type']);
    
    // Handle file upload
    if (isset($_FILES['document_file']) && $_FILES['document_file']['error'] == 0) {
        $upload_dir = '../uploads/documents/';
        
        // Create directory if it doesn't exist
        if (!file_exists($upload_dir)) {
            mkdir($upload_dir, 0777, true);
        }
        
        $file_name = $_FILES['document_file']['name'];
        $file_tmp = $_FILES['document_file']['tmp_name'];
        $file_size = $_FILES['document_file']['size'];
        $file_ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));
        
        // Allowed file types
        $allowed_extensions = ['pdf', 'doc', 'docx', 'ppt', 'pptx', 'xls', 'xlsx', 'txt', 'zip', 'rar'];
        
        if (in_array($file_ext, $allowed_extensions)) {
            if ($file_size <= 10485760) { // 10MB max
                // Generate unique filename
                $new_filename = uniqid() . '_' . time() . '.' . $file_ext;
                $file_path = $upload_dir . $new_filename;
                
                if (move_uploaded_file($file_tmp, $file_path)) {
                    // Save to database
                    $file_size_kb = round($file_size / 1024); // Convert to KB
                    $stmt = $conn->prepare("
                        INSERT INTO documents (internship_name, user_id, title, document_type, file_path, file_type, file_size) 
                        VALUES (?, ?, ?, ?, ?, ?, ?)
                    ");
                    
                    if ($stmt->execute([$internship_name, $_SESSION['user_id'], $title, $document_type, $file_path, $file_ext, $file_size_kb])) {
                        $success_message = "Document uploaded successfully!";
                    } else {
                        $error_message = "Failed to save document information.";
                    }
                } else {
                    $error_message = "Failed to upload file. Please try again.";
                }
            } else {
                $error_message = "File size exceeds 10MB limit.";
            }
        } else {
            $error_message = "Invalid file type. Allowed: " . implode(', ', $allowed_extensions);
        }
    } else {
        $error_message = "Please select a file to upload.";
    }
}

// Handle document deletion
if (isset($_GET['delete']) && is_numeric($_GET['delete'])) {
    $doc_id = (int)$_GET['delete'];
    
    // Get document info to delete file
    $stmt = $conn->prepare("SELECT * FROM documents WHERE id = ? AND user_id = ?");
    $stmt->execute([$doc_id, $_SESSION['user_id']]);
    $doc = $stmt->fetch();
    
    if ($doc) {
        // Delete file from server
        if (file_exists($doc['file_path'])) {
            unlink($doc['file_path']);
        }
        
        // Delete from database
        $stmt = $conn->prepare("DELETE FROM documents WHERE id = ?");
        if ($stmt->execute([$doc_id])) {
            $success_message = "Document deleted successfully!";
        }
    }
}

// Get all documents
$stmt = $conn->prepare("
    SELECT * 
    FROM documents 
    WHERE user_id = ? 
    ORDER BY uploaded_at DESC
");
$stmt->execute([$_SESSION['user_id']]);
$documents = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Internship Documents - Student Portal</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="../assets/css/style.css?v=<?php echo time(); ?>">
</head>
<body>
    <?php include 'includes/sidebar.php'; ?>
    <div class="main-content">
        <?php include 'includes/topbar.php'; ?>
        <div class="container-fluid py-4">
            <!-- Breadcrumb Navigation (Mobile Only) -->
            <nav aria-label="breadcrumb" class="d-md-none mb-3">
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item"><a href="dashboard.php" class="text-decoration-none text-muted">Portal</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Internship Documents</li>
                </ol>
            </nav>

            <?php if (isset($success_message)): ?>
            <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm mb-4" role="alert" style="border-left: 4px solid #10b981 !important;">
                <div class="d-flex align-items-center">
                    <div class="flex-shrink-0 avatar-sm bg-success text-white rounded-circle d-flex align-items-center justify-content-center me-3">
                        <i class="fas fa-check"></i>
                    </div>
                    <div>
                        <h6 class="alert-heading mb-1 fw-bold">Success!</h6>
                        <p class="mb-0 small"><?php echo $success_message; ?></p>
                    </div>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
            <?php endif; ?>
            
            <?php if (isset($error_message)): ?>
            <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm mb-4" role="alert" style="border-left: 4px solid #ef4444 !important;">
                <div class="d-flex align-items-center">
                    <div class="flex-shrink-0 avatar-sm bg-danger text-white rounded-circle d-flex align-items-center justify-content-center me-3">
                        <i class="fas fa-exclamation"></i>
                    </div>
                    <div>
                        <h6 class="alert-heading mb-1 fw-bold">Error</h6>
                        <p class="mb-0 small"><?php echo $error_message; ?></p>
                    </div>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
            <?php endif; ?>
            
            <div class="row">
                <!-- Upload Form -->
                <div class="col-md-4">
                    <div class="card border-0 shadow-sm">
                        <div class="card-header bg-white border-0 pt-4 pb-3">
                            <h5 class="mb-0 fw-bold"><i class="fas fa-upload text-primary me-2"></i>Upload Internship Document</h5>
                        </div>
                        <div class="card-body">
                        
                        <form method="POST" enctype="multipart/form-data">
                            <div class="mb-3">
                                <label class="form-label fw-semibold"><i class="fas fa-building text-primary me-1"></i> Internship Name *</label>
                                <input type="text" name="internship_name" class="form-control" required placeholder="Enter internship/company name">
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label fw-semibold"><i class="fas fa-heading text-primary me-1"></i> Document Title *</label>
                                <input type="text" name="title" class="form-control" required placeholder="e.g., Project Report">
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label fw-semibold"><i class="fas fa-tag text-primary me-1"></i> Document Type *</label>
                                <select name="document_type" class="form-select" required>
                                    <option value="">Select Type...</option>
                                    <option value="proposal">📄 Proposal</option>
                                    <option value="report">📊 Report</option>
                                    <option value="certificate">🏆 Certificate</option>
                                    <option value="resume">📝 Resume</option>
                                    <option value="other">📁 Other</option>
                                </select>
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label fw-semibold"><i class="fas fa-file text-primary me-1"></i> Choose File *</label>
                                <input type="file" name="document_file" class="form-control" required accept=".pdf,.doc,.docx,.ppt,.pptx,.xls,.xlsx,.txt,.zip,.rar">
                                <div class="form-text">
                                    <i class="fas fa-info-circle"></i> Max size: 10MB<br>
                                    <small>Allowed: PDF, DOC, DOCX, PPT, PPTX, XLS, XLSX, TXT, ZIP, RAR</small>
                                </div>
                            </div>
                            
                            <button type="submit" name="upload_document" class="btn btn-primary w-100">
                                <i class="fas fa-cloud-upload-alt me-2"></i>Upload Document
                            </button>
                        </form>
                    </div>
                </div> <!-- End of Upload Card -->
            </div> <!-- End of col-md-4 -->
            
            <div class="col-md-8">
                <!-- Documents List -->
                <div class="card border-0 shadow-sm">
                        <div class="card-header bg-white border-0 pt-4 pb-3">
                            <h5 class="mb-0 fw-bold"><i class="fas fa-list text-success me-2"></i>My Internship Documents</h5>
                        </div>
                        <div class="card-body p-0">
                            <?php if (count($documents) > 0): ?>
                            <div class="table-responsive">
                                <table class="table table-hover mb-0">
                                    <thead class="table-light">
                                        <tr>
                                            <th class="border-0">Document</th>
                                            <th class="border-0">Internship/Project</th>
                                            <th class="border-0">Type</th>
                                            <th class="border-0">Size</th>
                                            <th class="border-0">Uploaded</th>
                                            <th class="border-0 text-end">Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($documents as $doc): ?>
                                        <tr>
                                            <td class="align-middle">
                                                <i class="fas fa-file-<?php 
                                                    $ext = strtolower($doc['file_type'] ?? 'alt');
                                                    echo in_array($ext, ['pdf']) ? 'pdf' : 
                                                        (in_array($ext, ['doc', 'docx']) ? 'word' : 
                                                        (in_array($ext, ['xls', 'xlsx']) ? 'excel' : 
                                                        (in_array($ext, ['ppt', 'pptx']) ? 'powerpoint' : 
                                                        (in_array($ext, ['zip', 'rar']) ? 'archive' : 'alt'))));
                                                ?> text-primary me-2"></i>
                                                <strong><?php echo htmlspecialchars($doc['title']); ?></strong>
                                            </td>
                                            <td class="align-middle"><?php echo htmlspecialchars($doc['internship_name'] ?? ''); ?></td>
                                            <td class="align-middle"><span class="badge bg-info bg-opacity-10 text-info border border-info"><?php echo ucfirst($doc['document_type']); ?></span></td>
                                            <td class="align-middle"><?php echo $doc['file_size']; ?> KB</td>
                                            <td class="align-middle"><?php echo formatDate($doc['uploaded_at']); ?></td>
                                            <td class="align-middle text-end">
                                                <div class="btn-group" role="group">
                                                    <a href="<?php echo APP_URL . '/' . htmlspecialchars($doc['file_path']); ?>" class="btn btn-sm btn-light" download title="Download">
                                                        <i class="fas fa-download"></i>
                                                    </a>
                                                    <a href="<?php echo APP_URL . '/' . htmlspecialchars($doc['file_path']); ?>" class="btn btn-sm btn-light" target="_blank" title="View">
                                                        <i class="fas fa-eye"></i>
                                                    </a>
                                                    <a href="?delete=<?php echo $doc['id']; ?>" class="btn btn-sm btn-light text-danger" onclick="return confirm('Are you sure you want to delete this document?')" title="Delete">
                                                        <i class="fas fa-trash"></i>
                                                    </a>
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
                                    <i class="fas fa-folder-open fa-3x text-muted"></i>
                                </div>
                                <h6 class="text-muted mb-2">No Documents Yet</h6>
                                <p class="text-muted small mb-0">Use the form to upload your first document</p>
                            </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="../assets/js/main.js"></script>
</body>
</html>

