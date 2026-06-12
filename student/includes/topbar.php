<?php
// Get notifications for the logged-in user
$notif_stmt = $conn->prepare("
    SELECT * FROM notifications 
    WHERE user_id = ? 
    ORDER BY created_at DESC 
    LIMIT 10
");
$notif_stmt->execute([$_SESSION['user_id']]);
$user_notifications = $notif_stmt->fetchAll();

// Count ALL unread notifications
$count_stmt = $conn->prepare("SELECT COUNT(*) FROM notifications WHERE user_id = ? AND is_read = 0");
$count_stmt->execute([$_SESSION['user_id']]);
$unread_count = $count_stmt->fetchColumn();
?>
<?php
// Get current page name for dynamic title
$current_page = basename($_SERVER['PHP_SELF'], ".php");
$page_titles = [
    'dashboard' => 'Dashboard',
    'projects' => 'My Projects',
    'internships' => 'Browse Internships',
    'my-applications' => 'My Applications',
    'submit-proposal' => 'Submit Proposal',
    'progress-reports' => 'Project Reports',
    'documents' => 'Internship Documents',
    'evaluations' => 'My Evaluations',
    'profile' => 'My Profile',
    'edit-profile' => 'Edit Profile',
    'settings' => 'Account Settings'
];
$display_title = isset($pageTitle) ? $pageTitle : (isset($page_titles[$current_page]) ? $page_titles[$current_page] : 'Student Portal');
?>

<div class="top-navbar">
    <div class="d-flex align-items-center">
        <button class="mobile-menu-toggle d-lg-none me-3" id="sidebarToggle">
            <i class="fas fa-bars"></i>
        </button>
        <div class="page-title-box">
            <h4 class="mb-0 fw-bold text-dark"><?php echo $display_title; ?></h4>
            <nav aria-label="breadcrumb" class="d-none d-md-block">
                <ol class="breadcrumb mb-0 small text-muted">
                    <li class="breadcrumb-item"><a href="dashboard.php" class="text-decoration-none text-muted">Portal</a></li>
                    <li class="breadcrumb-item active" aria-current="page"><?php echo $display_title; ?></li>
                </ol>
            </nav>
        </div>
    </div>
    
    <div class="d-flex align-items-center gap-2 gap-md-3">
        <!-- Notifications -->
        <div class="dropdown">
            <button class="btn btn-icon btn-light position-relative border-0 shadow-sm" type="button" id="notificationDropdownToggle" data-bs-toggle="dropdown" aria-expanded="false" style="width: 40px; height: 40px; border-radius: 10px;">
                <i class="fas fa-bell text-secondary"></i>
                <?php if ($unread_count > 0): ?>
                <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger border border-white" style="font-size: 9px; padding: 3px 5px; margin-top: 5px; margin-left: -5px;">
                    <?php echo $unread_count; ?>
                </span>
                <?php endif; ?>
            </button>
            <ul class="dropdown-menu dropdown-menu-end notification-dropdown shadow-lg border-0 mt-3" style="width: 320px; max-height: 400px; overflow-y: auto; border-radius: 12px; z-index: 1060;">
                <li class="px-3 py-2 bg-light border-bottom">
                    <div class="d-flex justify-content-between align-items-center">
                        <h6 class="mb-0 fw-bold">Notifications</h6>
                        <div>
                            <?php if ($unread_count > 0): ?>
                            <a href="javascript:void(0)" id="markAllReadLink" class="text-primary small text-decoration-none me-2" style="font-size: 11px;">Mark all as read</a>
                            <span class="badge bg-danger bg-opacity-10 text-danger rounded-pill px-2 py-1" style="font-size: 10px;">
                                <?php echo $unread_count; ?> New
                            </span>
                            <?php endif; ?>
                        </div>
                    </div>
                </li>
                <?php if (count($user_notifications) > 0): ?>
                    <?php foreach ($user_notifications as $notification): ?>
                    <li>
                        <a class="dropdown-item notification-item <?php echo !$notification['is_read'] ? 'unread' : ''; ?> px-3 py-2 border-bottom" href="#">
                            <div class="d-flex">
                                <div class="flex-shrink-0 avatar-sm bg-primary bg-opacity-10 text-primary rounded-circle d-flex align-items-center justify-content-center me-2" style="width: 32px; height: 32px;">
                                    <i class="fas fa-<?php 
                                        echo strpos(strtolower($notification['message']), 'project') !== false ? 'project-diagram' : 
                                            (strpos(strtolower($notification['message']), 'evaluation') !== false ? 'star' : 
                                            (strpos(strtolower($notification['message']), 'internship') !== false ? 'briefcase' : 'bell')); 
                                    ?> fa-xs"></i>
                                </div>
                                <div class="flex-grow-1 overflow-hidden">
                                    <p class="mb-0 text-dark small" style="white-space: normal; line-height: 1.3; font-size: 12px;">
                                        <?php echo htmlspecialchars($notification['message']); ?>
                                    </p>
                                    <small class="text-muted" style="font-size: 10px;">
                                        <i class="far fa-clock me-1"></i><?php echo getTimeAgo($notification['created_at']); ?>
                                    </small>
                                </div>
                            </div>
                        </a>
                    </li>
                    <?php endforeach; ?>
                <?php else: ?>
                    <li class="text-center py-4">
                        <i class="fas fa-bell-slash fa-2x text-light mb-2 d-inline-block"></i>
                        <p class="text-muted small mb-0">No notifications yet</p>
                    </li>
                <?php endif; ?>
            </ul>
        </div>

        <div class="vr mx-1 opacity-10"></div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const notificationDropdown = document.getElementById('notificationDropdownToggle');
    const markAllReadLink = document.getElementById('markAllReadLink');
    
    function markAsRead() {
        const badge = notificationDropdown.querySelector('.badge');
        // Send AJAX request to mark notifications as read
        fetch('ajax/mark-notifications-read.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                // Successfully marked as read, hide the badge and mark-all link
                if (badge) badge.style.display = 'none';
                if (markAllReadLink) markAllReadLink.style.display = 'none';
                
                // Remove New badge in header
                const headerBadge = document.querySelector('.notification-dropdown .badge');
                if (headerBadge) headerBadge.style.display = 'none';
                
                // Also update any internal notification items to 'read' styling
                const unreadItems = document.querySelectorAll('.notification-item.unread');
                unreadItems.forEach(item => {
                    item.classList.remove('unread');
                });
            }
        })
        .catch(error => console.error('Error marking notifications as read:', error));
    }

    if (notificationDropdown) {
        notificationDropdown.addEventListener('show.bs.dropdown', function () {
            const badge = this.querySelector('.badge');
            if (badge && badge.style.display !== 'none') {
                markAsRead();
            }
        });
    }

    if (markAllReadLink) {
        markAllReadLink.addEventListener('click', function(e) {
            e.preventDefault();
            e.stopPropagation();
            markAsRead();
        });
    }
});
</script>

        <!-- User Profile -->
        <div class="dropdown">
            <button class="btn btn-light d-flex align-items-center gap-2 p-1 pe-3 border-0 bg-white shadow-sm rounded-pill" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                <div class="avatar-sm bg-primary text-white rounded-circle d-flex align-items-center justify-content-center fw-bold shadow-sm" style="width: 32px; height: 32px; font-size: 14px;">
                    <?php echo substr($_SESSION['name'], 0, 1); ?>
                </div>
                <div class="text-start d-none d-md-block">
                    <p class="mb-0 fw-bold text-dark lh-1" style="font-size: 13px;"><?php echo htmlspecialchars($_SESSION['name']); ?></p>
                </div>
                <i class="fas fa-chevron-down small text-muted d-none d-md-block" style="font-size: 10px;"></i>
            </button>
            <ul class="dropdown-menu dropdown-menu-end shadow-lg border-0 mt-3" style="border-radius: 12px; min-width: 210px; z-index: 1060;">
                <li class="px-3 py-3 bg-light border-bottom mb-2 rounded-top">
                    <p class="mb-0 small text-muted">Registered as</p>
                    <p class="mb-0 fw-bold text-dark text-truncate"><?php echo htmlspecialchars($_SESSION['email'] ?? $_SESSION['name']); ?></p>
                </li>
                <li><a class="dropdown-item py-2 px-3" href="profile.php"><i class="fas fa-user-circle me-3 text-primary"></i>My Profile</a></li>
                <li><a class="dropdown-item py-2 px-3" href="settings.php"><i class="fas fa-cog me-3 text-primary"></i>Settings</a></li>
                <li><hr class="dropdown-divider mx-3"></li>
                <li><a class="dropdown-item py-2 px-3 text-danger" href="../auth/logout.php"><i class="fas fa-sign-out-alt me-3"></i>Logout</a></li>
            </ul>
        </div>
    </div>
</div>

<style>
.notification-item {
    padding: 0.75rem 1rem;
    border-left: 3px solid transparent;
    transition: all 0.2s;
}
.notification-item:hover {
    background-color: #f8f9fa;
    border-left-color: #0d6efd;
}
.notification-item.unread {
    background-color: #e7f3ff;
    border-left-color: #0d6efd;
}
.notification-dropdown {
    box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15);
}
</style>

