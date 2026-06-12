<!-- Admin Sidebar -->
<div class="sidebar">
    <div class="sidebar-brand">
        <i class="fas fa-user-shield"></i> Admin Portal
    </div>
    <ul class="nav flex-column">
        <li class="nav-item">
            <a class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'dashboard.php' ? 'active' : ''; ?>" href="dashboard.php">
                <i class="fas fa-tachometer-alt"></i> Dashboard
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'users.php' ? 'active' : ''; ?>" href="users.php">
                <i class="fas fa-users-cog"></i> Manage Users
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'user-approvals.php' ? 'active' : ''; ?>" href="user-approvals.php">
                <i class="fas fa-user-check"></i> User Approvals
                <?php
                // Show pending count badge
                try {
                    $conn = getDBConnection();
                    $stmt = $conn->query("SELECT COUNT(*) FROM users WHERE approval_status = 'pending'");
                    $pendingCount = $stmt->fetchColumn();
                    if ($pendingCount > 0) {
                        echo '<span class="badge bg-warning text-dark ms-2">' . $pendingCount . '</span>';
                    }
                } catch (PDOException $e) {}
                ?>
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'students.php' ? 'active' : ''; ?>" href="students.php">
                <i class="fas fa-user-graduate"></i> Students
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'faculty.php' ? 'active' : ''; ?>" href="faculty.php">
                <i class="fas fa-chalkboard-teacher"></i> Faculty
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'internships.php' ? 'active' : ''; ?>" href="internships.php">
                <i class="fas fa-briefcase"></i> Internships
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'internship-applications.php' ? 'active' : ''; ?>" href="internship-applications.php">
                <i class="fas fa-file-signature"></i> Internship Applications
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'projects.php' ? 'active' : ''; ?>" href="projects.php">
                <i class="fas fa-project-diagram"></i> All Projects
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'review-submissions.php' ? 'active' : ''; ?>" href="review-submissions.php">
                <i class="fas fa-clipboard-check"></i> Review Submissions
                <?php
                try {
                    $conn = getDBConnection();
                    $stmt = $conn->query("SELECT COUNT(*) FROM progress_submissions WHERE status = 'pending'");
                    $pendingSubmissions = $stmt->fetchColumn();
                    if ($pendingSubmissions > 0) {
                        echo '<span class="badge bg-warning text-dark ms-2">' . $pendingSubmissions . '</span>';
                    }
                } catch (PDOException $e) {}
                ?>
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'analytics.php' ? 'active' : ''; ?>" href="analytics.php">
                <i class="fas fa-chart-line"></i> Analytics
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'announcements.php' ? 'active' : ''; ?>" href="announcements.php">
                <i class="fas fa-bullhorn"></i> Announcements
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'settings.php' ? 'active' : ''; ?>" href="settings.php">
                <i class="fas fa-cog"></i> Settings
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link" href="../auth/logout.php">
                <i class="fas fa-sign-out-alt"></i> Logout
            </a>
        </li>
    </ul>
</div>
