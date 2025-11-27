<nav class="admin-navbar">
    <div class="admin-nav-container">
        <div class="admin-nav-brand">
            <h1>🛡️ Admin Panel</h1>
        </div>
        <div class="admin-nav-menu">
            <a href="dashboard.php" class="admin-nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'dashboard.php' ? 'active' : ''; ?>">
                📊 Dashboard
            </a>
            <a href="users.php" class="admin-nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'users.php' ? 'active' : ''; ?>">
                👥 Users
            </a>
            <a href="products.php" class="admin-nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'products.php' ? 'active' : ''; ?>">
                📦 Products
            </a>
            <a href="activity.php" class="admin-nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'activity.php' ? 'active' : ''; ?>">
                📋 Activity
            </a>
            <div class="admin-nav-divider"></div>
            <a href="../index.php" class="admin-nav-link">
                🏠 User View
            </a>
            <a href="../logout.php" class="admin-nav-link">
                🚪 Logout
            </a>
        </div>
        <div class="admin-user-info">
            <span class="admin-username"><?php echo htmlspecialchars(getCurrentUsername()); ?></span>
            <span class="admin-badge">Admin</span>
        </div>
    </div>
</nav>

