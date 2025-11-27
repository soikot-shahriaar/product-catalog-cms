<?php
require_once '../config/database.php';
require_once '../includes/functions.php';

requireAdmin();

$pdo = getDBConnection();

// Get filter parameters
$actionFilter = $_GET['action'] ?? '';
$typeFilter = $_GET['type'] ?? '';
$adminFilter = $_GET['admin_id'] ?? '';
$limit = $_GET['limit'] ?? 50;

// Build query with filters
$whereConditions = [];
$queryParams = [];

if ($actionFilter) {
    $whereConditions[] = "al.action LIKE ?";
    $queryParams[] = "%{$actionFilter}%";
}

if ($typeFilter) {
    $whereConditions[] = "al.target_type = ?";
    $queryParams[] = $typeFilter;
}

if ($adminFilter) {
    $whereConditions[] = "al.admin_id = ?";
    $queryParams[] = $adminFilter;
}

$whereClause = empty($whereConditions) ? '' : 'WHERE ' . implode(' AND ', $whereConditions);

// Get activity logs
$stmt = $pdo->prepare("
    SELECT al.*, u.username 
    FROM admin_logs al 
    JOIN users u ON al.admin_id = u.id 
    {$whereClause}
    ORDER BY al.created_at DESC 
    LIMIT ?
");

$queryParams[] = (int)$limit;
$stmt->execute($queryParams);
$activities = $stmt->fetchAll();

// Get all admins for filter
$stmt = $pdo->query("SELECT id, username FROM users WHERE is_admin = TRUE ORDER BY username");
$admins = $stmt->fetchAll();

// Get activity statistics
$stmt = $pdo->query("
    SELECT 
        COUNT(*) as total_activities,
        COUNT(DISTINCT admin_id) as active_admins,
        COUNT(CASE WHEN created_at >= DATE_SUB(NOW(), INTERVAL 24 HOUR) THEN 1 END) as today_activities,
        COUNT(CASE WHEN created_at >= DATE_SUB(NOW(), INTERVAL 7 DAY) THEN 1 END) as week_activities
    FROM admin_logs
");
$stats = $stmt->fetch();

logAdminActivity('activity_view', 'system', null, 'Viewed activity logs');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Activity Logs - Admin Panel</title>
    <link rel="stylesheet" href="../css/style.css">
    <link rel="stylesheet" href="../css/admin.css">
</head>
<body>
    <?php include 'includes/admin_nav.php'; ?>

    <div class="admin-container">
        <div class="admin-header">
            <h1>Activity Logs</h1>
            <p>Monitor admin activities and system events</p>
        </div>

        <?php displayFlashMessage(); ?>

        <!-- Activity Statistics -->
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-icon">📋</div>
                <div class="stat-content">
                    <h3><?php echo $stats['total_activities']; ?></h3>
                    <p>Total Activities</p>
                    <small>All time</small>
                </div>
            </div>

            <div class="stat-card">
                <div class="stat-icon">👥</div>
                <div class="stat-content">
                    <h3><?php echo $stats['active_admins']; ?></h3>
                    <p>Active Admins</p>
                    <small>With logged activities</small>
                </div>
            </div>

            <div class="stat-card">
                <div class="stat-icon">📅</div>
                <div class="stat-content">
                    <h3><?php echo $stats['today_activities']; ?></h3>
                    <p>Today</p>
                    <small>Last 24 hours</small>
                </div>
            </div>

            <div class="stat-card">
                <div class="stat-icon">📊</div>
                <div class="stat-content">
                    <h3><?php echo $stats['week_activities']; ?></h3>
                    <p>This Week</p>
                    <small>Last 7 days</small>
                </div>
            </div>
        </div>

        <!-- Filters -->
        <div class="admin-section">
            <h2>Filters</h2>
            <form method="GET" class="filter-form">
                <div class="filter-row">
                    <div class="form-group">
                        <label for="admin_id">Admin User:</label>
                        <select id="admin_id" name="admin_id">
                            <option value="">All Admins</option>
                            <?php foreach ($admins as $admin): ?>
                                <option value="<?php echo $admin['id']; ?>" <?php echo $adminFilter == $admin['id'] ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($admin['username']); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label for="type">Target Type:</label>
                        <select id="type" name="type">
                            <option value="">All Types</option>
                            <option value="user" <?php echo $typeFilter == 'user' ? 'selected' : ''; ?>>User</option>
                            <option value="product" <?php echo $typeFilter == 'product' ? 'selected' : ''; ?>>Product</option>
                            <option value="system" <?php echo $typeFilter == 'system' ? 'selected' : ''; ?>>System</option>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label for="action">Action:</label>
                        <input type="text" id="action" name="action" placeholder="Search actions..." 
                               value="<?php echo htmlspecialchars($actionFilter); ?>">
                    </div>
                    
                    <div class="form-group">
                        <label for="limit">Show:</label>
                        <select id="limit" name="limit">
                            <option value="25" <?php echo $limit == 25 ? 'selected' : ''; ?>>25 entries</option>
                            <option value="50" <?php echo $limit == 50 ? 'selected' : ''; ?>>50 entries</option>
                            <option value="100" <?php echo $limit == 100 ? 'selected' : ''; ?>>100 entries</option>
                            <option value="200" <?php echo $limit == 200 ? 'selected' : ''; ?>>200 entries</option>
                        </select>
                    </div>
                </div>
                
                <div class="filter-actions">
                    <button type="submit" class="btn btn-primary">Apply Filters</button>
                    <a href="activity.php" class="btn btn-secondary">Clear Filters</a>
                </div>
            </form>
        </div>

        <!-- Activity List -->
        <div class="admin-section">
            <h2>Activity Log (<?php echo count($activities); ?> entries)</h2>
            
            <?php if (empty($activities)): ?>
                <div class="empty-state">
                    <p>No activities found matching your criteria.</p>
                </div>
            <?php else: ?>
                <div class="activity-log">
                    <?php foreach ($activities as $activity): ?>
                        <div class="activity-log-item">
                            <div class="activity-log-header">
                                <div class="activity-log-user">
                                    <strong><?php echo htmlspecialchars($activity['username']); ?></strong>
                                    <span class="activity-log-action"><?php echo htmlspecialchars($activity['action']); ?></span>
                                </div>
                                <div class="activity-log-meta">
                                    <span class="activity-log-type type-<?php echo $activity['target_type']; ?>">
                                        <?php echo ucfirst($activity['target_type']); ?>
                                    </span>
                                    <span class="activity-log-time">
                                        <?php echo date('M j, Y g:i A', strtotime($activity['created_at'])); ?>
                                    </span>
                                </div>
                            </div>
                            
                            <?php if ($activity['description']): ?>
                                <div class="activity-log-description">
                                    <?php echo htmlspecialchars($activity['description']); ?>
                                </div>
                            <?php endif; ?>
                            
                            <div class="activity-log-details">
                                <?php if ($activity['target_id']): ?>
                                    <span class="activity-detail">Target ID: <?php echo $activity['target_id']; ?></span>
                                <?php endif; ?>
                                <span class="activity-detail">IP: <?php echo htmlspecialchars($activity['ip_address']); ?></span>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <style>
    .filter-form {
        background: #f8f9fa;
        padding: 1.5rem;
        border-radius: 8px;
    }
    
    .filter-row {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 1rem;
        margin-bottom: 1rem;
    }
    
    .filter-actions {
        display: flex;
        gap: 1rem;
    }
    
    .activity-log {
        space-y: 1rem;
    }
    
    .activity-log-item {
        background: white;
        border: 1px solid #e9ecef;
        border-radius: 8px;
        padding: 1.5rem;
        margin-bottom: 1rem;
        transition: box-shadow 0.3s ease;
    }
    
    .activity-log-item:hover {
        box-shadow: 0 2px 8px rgba(0,0,0,0.1);
    }
    
    .activity-log-header {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        margin-bottom: 0.5rem;
    }
    
    .activity-log-user strong {
        color: #2c3e50;
        font-weight: 600;
    }
    
    .activity-log-action {
        color: #7f8c8d;
        margin-left: 0.5rem;
        font-family: monospace;
        background: #f8f9fa;
        padding: 0.25rem 0.5rem;
        border-radius: 4px;
        font-size: 0.85rem;
    }
    
    .activity-log-meta {
        display: flex;
        align-items: center;
        gap: 1rem;
    }
    
    .activity-log-type {
        padding: 0.25rem 0.75rem;
        border-radius: 20px;
        font-size: 0.75rem;
        font-weight: 600;
        text-transform: uppercase;
    }
    
    .type-user {
        background: #e3f2fd;
        color: #1976d2;
    }
    
    .type-product {
        background: #f3e5f5;
        color: #7b1fa2;
    }
    
    .type-system {
        background: #e8f5e8;
        color: #388e3c;
    }
    
    .activity-log-time {
        color: #6c757d;
        font-size: 0.9rem;
    }
    
    .activity-log-description {
        color: #495057;
        margin: 0.75rem 0;
        padding: 0.75rem;
        background: #f8f9fa;
        border-radius: 6px;
        font-size: 0.95rem;
    }
    
    .activity-log-details {
        display: flex;
        gap: 1rem;
        font-size: 0.8rem;
        color: #6c757d;
        border-top: 1px solid #e9ecef;
        padding-top: 0.75rem;
        margin-top: 0.75rem;
    }
    
    .activity-detail {
        background: #e9ecef;
        padding: 0.25rem 0.5rem;
        border-radius: 4px;
        font-family: monospace;
    }
    
    @media (max-width: 768px) {
        .filter-row {
            grid-template-columns: 1fr;
        }
        
        .activity-log-header {
            flex-direction: column;
            gap: 0.5rem;
        }
        
        .activity-log-meta {
            justify-content: flex-start;
        }
        
        .activity-log-details {
            flex-direction: column;
            gap: 0.5rem;
        }
    }
    </style>
</body>
</html>

