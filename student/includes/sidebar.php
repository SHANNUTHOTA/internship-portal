<div class="sidebar">
    <div class="sidebar-brand">
        <i class="fas fa-graduation-cap"></i> Student Portal
    </div>
    <ul class="nav flex-column">
        <li class="nav-item">
            <a class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'dashboard.php' ? 'active' : ''; ?>" href="dashboard.php">
                <i class="fas fa-home"></i> Dashboard
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'internships.php' ? 'active' : ''; ?>" href="internships.php">
                <i class="fas fa-briefcase"></i> Browse Internships
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'my-applications.php' ? 'active' : ''; ?>" href="my-applications.php">
                <i class="fas fa-file-alt"></i> My Applications
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'projects.php' ? 'active' : ''; ?>" href="projects.php">
                <i class="fas fa-project-diagram"></i> My Projects
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'submit-proposal.php' ? 'active' : ''; ?>" href="submit-proposal.php">
                <i class="fas fa-plus-circle"></i> Submit Proposal
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'progress-reports.php' ? 'active' : ''; ?>" href="progress-reports.php">
                <i class="fas fa-chart-line"></i> Project Reports
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'evaluations.php' ? 'active' : ''; ?>" href="evaluations.php">
                <i class="fas fa-star"></i> Evaluations
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'documents.php' ? 'active' : ''; ?>" href="documents.php">
                <i class="fas fa-folder"></i> Internship Documents
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'profile.php' ? 'active' : ''; ?>" href="profile.php">
                <i class="fas fa-user"></i> Profile
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link" href="../auth/logout.php">
                <i class="fas fa-sign-out-alt"></i> Logout
            </a>
        </li>
    </ul>
</div>
