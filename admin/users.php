<?php
require_once '../config/database.php';
require_once '../includes/functions.php';

requireAdmin();

$pdo = getDBConnection();

// Handle user actions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    $userId = $_POST['user_id'] ?? '';
    
    if ($action === 'toggle_admin' && $userId) {
        try {
            // Get current admin status
            $stmt = $pdo->prepare("SELECT is_admin, username FROM users WHERE id = ?");
            $stmt->execute([$userId]);
            $user = $stmt->fetch();
            
            if ($user) {
                $newStatus = !$user['is_admin'];
                $stmt = $pdo->prepare("UPDATE users SET is_admin = ? WHERE id = ?");
                
                if ($stmt->execute([$newStatus, $userId])) {
                    $statusText = $newStatus ? 'granted' : 'revoked';
                    setFlashMessage("Admin privileges {$statusText} for user {$user['username']}", 'success');
                    logAdminActivity('admin_toggle', 'user', $userId, "Admin privileges {$statusText} for {$user['username']}");
                } else {
                    setFlashMessage('Failed to update user privileges', 'error');
                }
            }
        } catch (PDOException $e) {
            setFlashMessage('Error updating user privileges', 'error');
        }
    }
    
    if ($action === 'delete_user' && $userId) {
        try {
            // Don't allow deleting the current admin
            if ($userId == getCurrentUserId()) {
                setFlashMessage('You cannot delete your own account', 'error');
            } else {
                // Get user info for logging
                $stmt = $pdo->prepare("SELECT username FROM users WHERE id = ?");
                $stmt->execute([$userId]);
                $user = $stmt->fetch();
                
                if ($user) {
                    $stmt = $pdo->prepare("DELETE FROM users WHERE id = ?");
                    if ($stmt->execute([$userId])) {
                        setFlashMessage("User {$user['username']} deleted successfully", 'success');
                        logAdminActivity('user_delete', 'user', $userId, "Deleted user {$user['username']}");
                    } else {
                        setFlashMessage('Failed to delete user', 'error');
                    }
                }
            }
        } catch (PDOException $e) {
            setFlashMessage('Error deleting user', 'error');
        }
    }
    
    header('Location: ' . getRedirectUrl('admin/users.php'));
    exit();
}

// Get all users with their product counts
$stmt = $pdo->query("
    SELECT u.*, 
           COUNT(p.id) as product_count,
           MAX(p.created_at) as last_product_date
    FROM users u 
    LEFT JOIN products p ON u.id = p.user_id 
    GROUP BY u.id 
    ORDER BY u.created_at DESC
");
$users = $stmt->fetchAll();

logAdminActivity('users_view', 'system', null, 'Viewed user management page');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Management - Admin Panel</title>
    <link rel="stylesheet" href="../css/style.css">
    <link rel="stylesheet" href="../css/admin.css">
</head>
<body>
    <?php include 'includes/admin_nav.php'; ?>

    <div class="admin-container">
        <div class="admin-header">
            <h1>User Management</h1>
            <p>Manage user accounts and permissions</p>
        </div>

        <?php displayFlashMessage(); ?>

        <div class="admin-section">
            <h2>All Users (<?php echo count($users); ?>)</h2>
            
            <?php if (empty($users)): ?>
                <div class="empty-state">
                    <p>No users found.</p>
                </div>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="admin-table">
                        <thead>
                            <tr>
                                <th>User</th>
                                <th>Email</th>
                                <th>Status</th>
                                <th>Products</th>
                                <th>Joined</th>
                                <th>Last Activity</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($users as $user): ?>
                                <tr>
                                    <td>
                                        <strong><?php echo htmlspecialchars($user['username']); ?></strong>
                                        <?php if ($user['id'] == getCurrentUserId()): ?>
                                            <span class="status-badge status-active">You</span>
                                        <?php endif; ?>
                                    </td>
                                    <td><?php echo htmlspecialchars($user['email']); ?></td>
                                    <td>
                                        <?php if ($user['is_admin']): ?>
                                            <span class="status-badge status-admin">Admin</span>
                                        <?php else: ?>
                                            <span class="status-badge status-active">User</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <strong><?php echo $user['product_count']; ?></strong> products
                                        <?php if ($user['product_count'] > 0): ?>
                                            <br><small><a href="products.php?user_id=<?php echo $user['id']; ?>">View products</a></small>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <?php echo date('M j, Y', strtotime($user['created_at'])); ?>
                                        <br><small><?php echo date('g:i A', strtotime($user['created_at'])); ?></small>
                                    </td>
                                    <td>
                                        <?php if ($user['last_product_date']): ?>
                                            <?php echo date('M j, Y', strtotime($user['last_product_date'])); ?>
                                            <br><small>Last product</small>
                                        <?php else: ?>
                                            <span style="color: #7f8c8d;">No activity</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <div class="action-buttons">
                                            <?php if ($user['id'] != getCurrentUserId()): ?>
                                                <form method="POST" style="display: inline;">
                                                    <input type="hidden" name="action" value="toggle_admin">
                                                    <input type="hidden" name="user_id" value="<?php echo $user['id']; ?>">
                                                    <button type="submit" class="btn btn-small <?php echo $user['is_admin'] ? 'btn-danger' : 'btn-primary'; ?>" 
                                                            onclick="return confirm('Are you sure you want to <?php echo $user['is_admin'] ? 'revoke admin privileges from' : 'grant admin privileges to'; ?> this user?')">
                                                        <?php echo $user['is_admin'] ? 'Remove Admin' : 'Make Admin'; ?>
                                                    </button>
                                                </form>
                                                
                                                <form method="POST" style="display: inline;">
                                                    <input type="hidden" name="action" value="delete_user">
                                                    <input type="hidden" name="user_id" value="<?php echo $user['id']; ?>">
                                                    <button type="submit" class="btn btn-small btn-danger" 
                                                            onclick="return confirm('Are you sure you want to delete this user? This will also delete all their products and cannot be undone.')">
                                                        Delete User
                                                    </button>
                                                </form>
                                            <?php else: ?>
                                                <span style="color: #7f8c8d; font-style: italic;">Current User</span>
                                            <?php endif; ?>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>

        <!-- User Statistics -->
        <div class="admin-section">
            <h2>User Statistics</h2>
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-icon">📊</div>
                    <div class="stat-content">
                        <h3><?php echo count(array_filter($users, function($u) { return $u['product_count'] > 0; })); ?></h3>
                        <p>Active Users</p>
                        <small>Users with products</small>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon">👑</div>
                    <div class="stat-content">
                        <h3><?php echo count(array_filter($users, function($u) { return $u['is_admin']; })); ?></h3>
                        <p>Admin Users</p>
                        <small>System administrators</small>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon">📅</div>
                    <div class="stat-content">
                        <h3><?php echo count(array_filter($users, function($u) { return strtotime($u['created_at']) > strtotime('-30 days'); })); ?></h3>
                        <p>New This Month</p>
                        <small>Recent registrations</small>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <style>
    .table-responsive {
        overflow-x: auto;
    }
    
    .action-buttons {
        display: flex;
        gap: 0.5rem;
        flex-wrap: wrap;
    }
    
    .action-buttons form {
        margin: 0;
    }
    
    @media (max-width: 768px) {
        .admin-table {
            font-size: 0.9rem;
        }
        
        .admin-table th,
        .admin-table td {
            padding: 0.75rem 0.5rem;
        }
        
        .action-buttons {
            flex-direction: column;
        }
    }
    </style>
</body>
</html>

