<?php
require_once '../config/database.php';
require_once '../includes/functions.php';

requireAdmin();

$stats = getSystemStats();
$recentActivity = getRecentAdminActivity(5);

// Log dashboard access
logAdminActivity('dashboard_access', 'system', null, 'Admin accessed dashboard');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - CatalogCraft</title>
    <link rel="stylesheet" href="../css/style.css">
    <link rel="stylesheet" href="../css/admin.css">
</head>
<body>
    <?php include 'includes/admin_nav.php'; ?>

    <div class="admin-container">
        <div class="admin-header">
            <h1>Admin Dashboard</h1>
            <p>Welcome back, <?php echo htmlspecialchars(getCurrentUsername()); ?>!</p>
        </div>

        <?php displayFlashMessage(); ?>

        <!-- Statistics Cards -->
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-icon">👥</div>
                <div class="stat-content">
                    <h3><?php echo $stats['total_users']; ?></h3>
                    <p>Total Users</p>
                    <small><?php echo $stats['recent_users']; ?> new this month</small>
                </div>
            </div>

            <div class="stat-card">
                <div class="stat-icon">📦</div>
                <div class="stat-content">
                    <h3><?php echo $stats['total_products']; ?></h3>
                    <p>Total Products</p>
                    <small><?php echo $stats['recent_products']; ?> new this month</small>
                </div>
            </div>

            <div class="stat-card">
                <div class="stat-icon">🔑</div>
                <div class="stat-content">
                    <h3><?php echo $stats['admin_count']; ?></h3>
                    <p>Admin Users</p>
                    <small>System administrators</small>
                </div>
            </div>

            <div class="stat-card">
                <div class="stat-icon">📊</div>
                <div class="stat-content">
                    <h3><?php echo number_format($stats['total_products'] / max($stats['total_users'], 1), 1); ?></h3>
                    <p>Avg Products/User</p>
                    <small>Platform engagement</small>
                </div>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="admin-section">
            <h2>Quick Actions</h2>
            <div class="quick-actions">
                <a href="users.php" class="action-btn">
                    <span class="action-icon">👥</span>
                    <span>Manage Users</span>
                </a>
                <a href="products.php" class="action-btn">
                    <span class="action-icon">📦</span>
                    <span>All Products</span>
                </a>
                <a href="activity.php" class="action-btn">
                    <span class="action-icon">📋</span>
                    <span>Activity Logs</span>
                </a>
                <a href="../index.php" class="action-btn">
                    <span class="action-icon">🏠</span>
                    <span>User View</span>
                </a>
            </div>
        </div>

        <!-- Recent Activity -->
        <div class="admin-section">
            <h2>Recent Admin Activity</h2>
            <?php if (empty($recentActivity)): ?>
                <div class="empty-state">
                    <p>No recent activity to display.</p>
                </div>
            <?php else: ?>
                <div class="activity-list">
                    <?php foreach ($recentActivity as $activity): ?>
                        <div class="activity-item">
                            <div class="activity-info">
                                <strong><?php echo htmlspecialchars($activity['username']); ?></strong>
                                <span class="activity-action"><?php echo htmlspecialchars($activity['action']); ?></span>
                                <?php if ($activity['description']): ?>
                                    <p class="activity-description"><?php echo htmlspecialchars($activity['description']); ?></p>
                                <?php endif; ?>
                            </div>
                            <div class="activity-meta">
                                <span class="activity-time"><?php echo date('M j, Y g:i A', strtotime($activity['created_at'])); ?></span>
                                <span class="activity-type"><?php echo ucfirst($activity['target_type']); ?></span>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
                <div class="section-footer">
                    <a href="activity.php" class="btn btn-secondary">View All Activity</a>
                </div>
            <?php endif; ?>
        </div>

        <!-- System Info -->
        <div class="admin-section">
            <h2>System Information</h2>
            <div class="system-info">
                <div class="info-row">
                    <span class="info-label">PHP Version:</span>
                    <span class="info-value"><?php echo PHP_VERSION; ?></span>
                </div>
                <div class="info-row">
                    <span class="info-label">Server Time:</span>
                    <span class="info-value"><?php echo date('Y-m-d H:i:s T'); ?></span>
                </div>
                <div class="info-row">
                    <span class="info-label">Database:</span>
                    <span class="info-value">MySQL (Connected)</span>
                </div>
                <div class="info-row">
                    <span class="info-label">Upload Directory:</span>
                    <span class="info-value"><?php echo is_writable('../uploads/') ? 'Writable' : 'Not Writable'; ?></span>
                </div>
            </div>
        </div>
    </div>
</body>
</html>

