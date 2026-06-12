<!-- Faculty Top Navbar -->
<div class="top-navbar">
    <div class="d-flex align-items-center">
        <button class="mobile-menu-toggle d-lg-none me-3" id="sidebarToggle">
            <i class="fas fa-bars"></i>
        </button>
        <h4 class="mb-0 fw-bold"><?php echo $pageTitle ?? 'Faculty Dashboard'; ?></h4>
    </div>
    <div class="d-flex align-items-center gap-2">
        <!-- Notifications -->
        <div class="dropdown">
            <button class="btn btn-light position-relative" type="button" id="notificationDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                <i class="fas fa-bell"></i>
                <?php if (isset($unreadNotifications) && $unreadNotifications > 0): ?>
                <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                    <?php echo $unreadNotifications > 9 ? '9+' : $unreadNotifications; ?>
                </span>
                <?php endif; ?>
            </button>
            <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="notificationDropdown" style="min-width: 350px; max-height: 450px; overflow-y: auto;">
                <li><h6 class="dropdown-header"><i class="fas fa-bell me-2"></i>Notifications</h6></li>
                <li><hr class="dropdown-divider"></li>
                <?php if (!empty($recentNotifications)): ?>
                    <?php foreach ($recentNotifications as $notif): ?>
                    <li>
                        <a class="dropdown-item <?php echo $notif['is_read'] ? '' : 'bg-light'; ?>" href="dashboard.php">
                            <div class="d-flex justify-content-between align-items-start">
                                <div class="flex-grow-1">
                                    <strong class="d-block text-dark"><?php echo htmlspecialchars($notif['title']); ?></strong>
                                    <small class="text-muted d-block"><?php echo htmlspecialchars(substr($notif['message'], 0, 60)) . (strlen($notif['message']) > 60 ? '...' : ''); ?></small>
                                    <small class="text-primary"><i class="fas fa-clock"></i> <?php echo $notif['formatted_date']; ?></small>
                                </div>
                                <?php if (!$notif['is_read']): ?>
                                <span class="badge bg-primary ms-2">New</span>
                                <?php endif; ?>
                            </div>
                        </a>
                    </li>
                    <?php endforeach; ?>
                    <li><hr class="dropdown-divider"></li>
                    <li><a class="dropdown-item text-center fw-bold text-primary" href="dashboard.php"><i class="fas fa-eye me-1"></i> View All Notifications</a></li>
                <?php else: ?>
                    <li><a class="dropdown-item text-center text-muted" href="#"><i class="fas fa-info-circle me-1"></i> No notifications</a></li>
                <?php endif; ?>
            </ul>
        </div>
        
        <!-- User Menu -->
        <div class="dropdown">
            <button class="btn btn-light dropdown-toggle" type="button" id="userDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                <i class="fas fa-user-circle me-1"></i> <?php echo htmlspecialchars($_SESSION['name'] ?? 'Faculty'); ?>
            </button>
            <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="userDropdown">
                <li><a class="dropdown-item" href="profile.php"><i class="fas fa-user me-2"></i> Profile</a></li>
                <li><hr class="dropdown-divider"></li>
                <li><a class="dropdown-item text-danger" href="../auth/logout.php"><i class="fas fa-sign-out-alt me-2"></i> Logout</a></li>
            </ul>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const notificationDropdown = document.getElementById('notificationDropdown');
    if (notificationDropdown) {
        notificationDropdown.addEventListener('show.bs.dropdown', function () {
            const badge = this.querySelector('.badge');
            if (badge) {
                fetch('ajax/mark-notifications-read.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/x-www-form-urlencoded',
                    }
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        badge.style.display = 'none';
                    }
                })
                .catch(error => console.error('Error:', error));
            }
        });
    }
});
</script>
