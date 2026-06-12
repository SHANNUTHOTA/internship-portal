<?php
session_start();
require_once '../config/config.php';
requireRole(['student']);

$conn = getDBConnection();
$userId = $_SESSION['user_id'];

// Handle notification preferences update
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_notifications'])) {
    $email_notifications = isset($_POST['email_notifications']) ? 1 : 0;
    $project_updates = isset($_POST['project_updates']) ? 1 : 0;
    $evaluation_alerts = isset($_POST['evaluation_alerts']) ? 1 : 0;
    $internship_alerts = isset($_POST['internship_alerts']) ? 1 : 0;
    
    $success_message = "Notification preferences updated successfully!";
}

// Handle privacy settings
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_privacy'])) {
    $profile_visibility = sanitizeInput($_POST['profile_visibility']);
    
    $success_message = "Privacy settings updated successfully!";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Settings - Student Portal</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="../assets/css/style.css?v=<?php echo time(); ?>">
</head>
<body>
    <?php include 'includes/sidebar.php'; ?>
    <div class="main-content">
        <?php include 'includes/topbar.php'; ?>
        <div class="container-fluid">
            <h2 class="mb-4"><i class="fas fa-cog text-primary"></i> Settings</h2>

            <?php if (isset($success_message)): ?>
            <div class="alert alert-success alert-dismissible fade show">
                <i class="fas fa-check-circle"></i> <?php echo $success_message; ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
            <?php endif; ?>

            <div class="row">
                <!-- Notification Settings -->
                <div class="col-md-6">
                    <div class="card border-0 shadow-sm mb-4">
                        <div class="card-header bg-primary text-white">
                            <h5 class="mb-0"><i class="fas fa-bell"></i> Notification Preferences</h5>
                        </div>
                        <div class="card-body">
                            <form method="POST">
                                <div class="mb-3">
                                    <div class="form-check form-switch">
                                        <input class="form-check-input" type="checkbox" name="email_notifications" id="emailNotif" checked>
                                        <label class="form-check-label" for="emailNotif">
                                            <strong>Email Notifications</strong>
                                            <br><small class="text-muted">Receive updates via email</small>
                                        </label>
                                    </div>
                                </div>

                                <div class="mb-3">
                                    <div class="form-check form-switch">
                                        <input class="form-check-input" type="checkbox" name="project_updates" id="projectUpdates" checked>
                                        <label class="form-check-label" for="projectUpdates">
                                            <strong>Project Updates</strong>
                                            <br><small class="text-muted">Get notified about project status changes</small>
                                        </label>
                                    </div>
                                </div>

                                <div class="mb-3">
                                    <div class="form-check form-switch">
                                        <input class="form-check-input" type="checkbox" name="evaluation_alerts" id="evalAlerts" checked>
                                        <label class="form-check-label" for="evalAlerts">
                                            <strong>Evaluation Alerts</strong>
                                            <br><small class="text-muted">Notify when faculty evaluates your work</small>
                                        </label>
                                    </div>
                                </div>

                                <div class="mb-3">
                                    <div class="form-check form-switch">
                                        <input class="form-check-input" type="checkbox" name="internship_alerts" id="internshipAlerts" checked>
                                        <label class="form-check-label" for="internshipAlerts">
                                            <strong>Internship Alerts</strong>
                                            <br><small class="text-muted">Get alerts for new internship opportunities</small>
                                        </label>
                                    </div>
                                </div>

                                <button type="submit" name="update_notifications" class="btn btn-primary">
                                    <i class="fas fa-save"></i> Save Preferences
                                </button>
                            </form>
                        </div>
                    </div>

                    <!-- Privacy Settings -->
                    <div class="card border-0 shadow-sm mb-4">
                        <div class="card-header bg-success text-white">
                            <h5 class="mb-0"><i class="fas fa-shield-alt"></i> Privacy Settings</h5>
                        </div>
                        <div class="card-body">
                            <form method="POST">
                                <div class="mb-3">
                                    <label class="form-label">Profile Visibility</label>
                                    <select name="profile_visibility" class="form-select">
                                        <option value="public">Public - Visible to all</option>
                                        <option value="students">Students Only</option>
                                        <option value="faculty">Faculty Only</option>
                                        <option value="private" selected>Private - Only me</option>
                                    </select>
                                </div>

                                <div class="mb-3">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" id="showEmail">
                                        <label class="form-check-label" for="showEmail">
                                            Show email address in profile
                                        </label>
                                    </div>
                                </div>

                                <div class="mb-3">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" id="showPhone">
                                        <label class="form-check-label" for="showPhone">
                                            Show phone number in profile
                                        </label>
                                    </div>
                                </div>

                                <button type="submit" name="update_privacy" class="btn btn-success">
                                    <i class="fas fa-save"></i> Update Privacy
                                </button>
                            </form>
                        </div>
                    </div>
                </div>

                <!-- Account Actions -->
                <div class="col-md-6">
                    <!-- Quick Links -->
                    <div class="card border-0 shadow-sm mb-4">
                        <div class="card-header bg-info text-white">
                            <h5 class="mb-0"><i class="fas fa-link"></i> Quick Links</h5>
                        </div>
                        <div class="card-body">
                            <div class="d-grid gap-2">
                                <a href="edit-profile.php" class="btn btn-outline-primary">
                                    <i class="fas fa-user-edit"></i> Edit Profile
                                </a>
                                <a href="profile.php" class="btn btn-outline-info">
                                    <i class="fas fa-user"></i> View Profile
                                </a>
                                <a href="documents.php" class="btn btn-outline-success">
                                    <i class="fas fa-folder"></i> Internship Documents
                                </a>
                                <a href="projects.php" class="btn btn-outline-warning">
                                    <i class="fas fa-project-diagram"></i> My Projects
                                </a>
                            </div>
                        </div>
                    </div>

                    <!-- App Information -->
                    <div class="card border-0 shadow-sm mb-4">
                        <div class="card-header bg-secondary text-white">
                            <h5 class="mb-0"><i class="fas fa-info-circle"></i> About</h5>
                        </div>
                        <div class="card-body">
                            <h6>Internship & Project Management Portal</h6>
                            <p class="text-muted mb-2">Version 1.0.0</p>
                            <hr>
                            <div class="mb-2">
                                <i class="fas fa-envelope text-primary"></i> 
                                <a href="mailto:support@portal.com">support@portal.com</a>
                            </div>
                            <div class="mb-2">
                                <i class="fas fa-globe text-success"></i> 
                                <a href="#" target="_blank">www.portal.com</a>
                            </div>
                            <div>
                                <i class="fas fa-book text-info"></i> 
                                <a href="#" target="_blank">Documentation</a>
                            </div>
                        </div>
                    </div>

                    <!-- Danger Zone -->
                    <div class="card border-0 shadow-sm border-danger">
                        <div class="card-header bg-danger text-white">
                            <h5 class="mb-0"><i class="fas fa-exclamation-triangle"></i> Danger Zone</h5>
                        </div>
                        <div class="card-body">
                            <h6>Account Actions</h6>
                            <p class="text-muted">These actions are irreversible. Please be careful.</p>
                            <div class="d-grid gap-2">
                                <button class="btn btn-outline-warning" onclick="alert('This feature will be available soon.')">
                                    <i class="fas fa-archive"></i> Archive Account
                                </button>
                                <button class="btn btn-outline-danger" onclick="if(confirm('Are you sure? This action cannot be undone!')) alert('Account deletion feature will be available soon.')">
                                    <i class="fas fa-trash"></i> Delete Account
                                </button>
                            </div>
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
