<!-- Top Navbar -->
<div class="top-navbar">
    <div class="d-flex align-items-center">
        <button class="mobile-menu-toggle d-lg-none me-3" id="sidebarToggle">
            <i class="fas fa-bars"></i>
        </button>
        <h4 class="mb-0 fw-bold"><?php echo $pageTitle ?? 'Admin Dashboard'; ?></h4>
    </div>
    <div class="d-flex align-items-center">
        <div class="dropdown">
            <button class="btn btn-light dropdown-toggle" type="button" id="userDropdown" data-bs-toggle="dropdown" aria-expanded="false" data-bs-auto-close="true">
                <i class="fas fa-user-shield"></i> <?php echo htmlspecialchars($_SESSION['name']); ?>
            </button>
            <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="userDropdown">
                <li><a class="dropdown-item" href="profile.php"><i class="fas fa-user"></i> Profile</a></li>
                <li><a class="dropdown-item" href="settings.php"><i class="fas fa-cog"></i> Settings</a></li>
                <li><hr class="dropdown-divider"></li>
                <li><a class="dropdown-item" href="../auth/logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
            </ul>
        </div>
    </div>
</div>
