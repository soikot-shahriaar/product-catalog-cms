<?php
require_once '../config/database.php';
require_once '../includes/functions.php';

requireAdmin();

$pdo = getDBConnection();

// Handle product deletion
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'delete_product') {
    $productId = $_POST['product_id'] ?? '';
    
    if ($productId) {
        try {
            // Get product details for logging
            $stmt = $pdo->prepare("SELECT p.title, p.image_path, u.username FROM products p JOIN users u ON p.user_id = u.id WHERE p.id = ?");
            $stmt->execute([$productId]);
            $product = $stmt->fetch();
            
            if ($product) {
                $stmt = $pdo->prepare("DELETE FROM products WHERE id = ?");
                if ($stmt->execute([$productId])) {
                    // Delete associated image
                    if ($product['image_path']) {
                        deleteImage($product['image_path']);
                    }
                    
                    setFlashMessage("Product '{$product['title']}' deleted successfully", 'success');
                    logAdminActivity('product_delete', 'product', $productId, "Deleted product '{$product['title']}' by {$product['username']}");
                } else {
                    setFlashMessage('Failed to delete product', 'error');
                }
            }
        } catch (PDOException $e) {
            setFlashMessage('Error deleting product', 'error');
        }
    }
    
    header('Location: ' . getRedirectUrl('admin/products.php'));
    exit();
}

// Get filter parameters
$userFilter = $_GET['user_id'] ?? '';
$searchQuery = $_GET['search'] ?? '';

// Build query with filters
$whereConditions = [];
$queryParams = [];

if ($userFilter) {
    $whereConditions[] = "p.user_id = ?";
    $queryParams[] = $userFilter;
}

if ($searchQuery) {
    $whereConditions[] = "(p.title LIKE ? OR p.description LIKE ?)";
    $queryParams[] = "%{$searchQuery}%";
    $queryParams[] = "%{$searchQuery}%";
}

$whereClause = empty($whereConditions) ? '' : 'WHERE ' . implode(' AND ', $whereConditions);

// Get all products with user information
$stmt = $pdo->prepare("
    SELECT p.*, u.username, u.email 
    FROM products p 
    JOIN users u ON p.user_id = u.id 
    {$whereClause}
    ORDER BY p.created_at DESC
");
$stmt->execute($queryParams);
$products = $stmt->fetchAll();

// Get all users for filter dropdown
$stmt = $pdo->query("SELECT id, username FROM users ORDER BY username");
$users = $stmt->fetchAll();

logAdminActivity('products_view', 'system', null, 'Viewed product management page');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Product Management - Admin Panel</title>
    <link rel="stylesheet" href="../css/style.css">
    <link rel="stylesheet" href="../css/admin.css">
</head>
<body>
    <?php include 'includes/admin_nav.php'; ?>

    <div class="admin-container">
        <div class="admin-header">
            <h1>Product Management</h1>
            <p>View and manage all products across the platform</p>
        </div>

        <?php displayFlashMessage(); ?>

        <!-- Filters -->
        <div class="admin-section">
            <h2>Filters</h2>
            <form method="GET" class="filter-form">
                <div class="filter-row">
                    <div class="form-group">
                        <label for="user_id">Filter by User:</label>
                        <select id="user_id" name="user_id">
                            <option value="">All Users</option>
                            <?php foreach ($users as $user): ?>
                                <option value="<?php echo $user['id']; ?>" <?php echo $userFilter == $user['id'] ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($user['username']); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label for="search">Search Products:</label>
                        <input type="text" id="search" name="search" placeholder="Search by title or description..." 
                               value="<?php echo htmlspecialchars($searchQuery); ?>">
                    </div>
                    
                    <div class="form-group">
                        <label>&nbsp;</label>
                        <button type="submit" class="btn btn-primary">Apply Filters</button>
                        <a href="products.php" class="btn btn-secondary">Clear</a>
                    </div>
                </div>
            </form>
        </div>

        <!-- Products List -->
        <div class="admin-section">
            <h2>All Products (<?php echo count($products); ?>)</h2>
            
            <?php if (empty($products)): ?>
                <div class="empty-state">
                    <p>No products found matching your criteria.</p>
                </div>
            <?php else: ?>
                <div class="products-admin-grid">
                    <?php foreach ($products as $product): ?>
                        <div class="product-admin-card">
                            <?php if ($product['image_path']): ?>
                                <img src="../uploads/<?php echo htmlspecialchars($product['image_path']); ?>" 
                                     alt="<?php echo htmlspecialchars($product['title']); ?>" 
                                     class="product-admin-image">
                            <?php else: ?>
                                <div class="product-admin-image-placeholder">No Image</div>
                            <?php endif; ?>
                            
                            <div class="product-admin-info">
                                <h3 class="product-admin-title"><?php echo htmlspecialchars($product['title']); ?></h3>
                                <p class="product-admin-price"><?php echo formatPrice($product['price']); ?></p>
                                
                                <?php if ($product['description']): ?>
                                    <p class="product-admin-description">
                                        <?php echo htmlspecialchars(substr($product['description'], 0, 100)) . (strlen($product['description']) > 100 ? '...' : ''); ?>
                                    </p>
                                <?php endif; ?>
                                
                                <div class="product-admin-meta">
                                    <div class="product-owner">
                                        <strong>Owner:</strong> <?php echo htmlspecialchars($product['username']); ?>
                                    </div>
                                    <div class="product-date">
                                        <strong>Created:</strong> <?php echo date('M j, Y', strtotime($product['created_at'])); ?>
                                    </div>
                                </div>
                                
                                <div class="product-admin-actions">
                                    <form method="POST" style="display: inline;">
                                        <input type="hidden" name="action" value="delete_product">
                                        <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
                                        <button type="submit" class="btn btn-small btn-danger" 
                                                onclick="return confirm('Are you sure you want to delete this product? This action cannot be undone.')">
                                            Delete Product
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>

        <!-- Product Statistics -->
        <div class="admin-section">
            <h2>Product Statistics</h2>
            <div class="stats-grid">
                <?php
                $totalProducts = count($products);
                $productsWithImages = count(array_filter($products, function($p) { return !empty($p['image_path']); }));
                $avgPrice = $totalProducts > 0 ? array_sum(array_column($products, 'price')) / $totalProducts : 0;
                $recentProducts = count(array_filter($products, function($p) { return strtotime($p['created_at']) > strtotime('-7 days'); }));
                ?>
                
                <div class="stat-card">
                    <div class="stat-icon">📦</div>
                    <div class="stat-content">
                        <h3><?php echo $totalProducts; ?></h3>
                        <p>Total Products</p>
                        <small>Across all users</small>
                    </div>
                </div>
                
                <div class="stat-card">
                    <div class="stat-icon">🖼️</div>
                    <div class="stat-content">
                        <h3><?php echo $productsWithImages; ?></h3>
                        <p>With Images</p>
                        <small><?php echo $totalProducts > 0 ? round(($productsWithImages / $totalProducts) * 100) : 0; ?>% have images</small>
                    </div>
                </div>
                
                <div class="stat-card">
                    <div class="stat-icon">💰</div>
                    <div class="stat-content">
                        <h3><?php echo formatPrice($avgPrice); ?></h3>
                        <p>Average Price</p>
                        <small>Across all products</small>
                    </div>
                </div>
                
                <div class="stat-card">
                    <div class="stat-icon">🆕</div>
                    <div class="stat-content">
                        <h3><?php echo $recentProducts; ?></h3>
                        <p>This Week</p>
                        <small>Recently added</small>
                    </div>
                </div>
            </div>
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
        grid-template-columns: 1fr 2fr 1fr;
        gap: 1rem;
        align-items: end;
    }
    
    .products-admin-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(350px, 1fr));
        gap: 1.5rem;
        margin-top: 1rem;
    }
    
    .product-admin-card {
        background: white;
        border: 1px solid #e9ecef;
        border-radius: 8px;
        overflow: hidden;
        transition: box-shadow 0.3s ease;
    }
    
    .product-admin-card:hover {
        box-shadow: 0 4px 15px rgba(0,0,0,0.1);
    }
    
    .product-admin-image {
        width: 100%;
        height: 150px;
        object-fit: cover;
    }
    
    .product-admin-image-placeholder {
        width: 100%;
        height: 150px;
        background: #f8f9fa;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #6c757d;
    }
    
    .product-admin-info {
        padding: 1rem;
    }
    
    .product-admin-title {
        font-size: 1.1rem;
        font-weight: 600;
        margin-bottom: 0.5rem;
        color: #2c3e50;
    }
    
    .product-admin-price {
        font-size: 1.25rem;
        font-weight: 700;
        color: #27ae60;
        margin-bottom: 0.5rem;
    }
    
    .product-admin-description {
        color: #6c757d;
        font-size: 0.9rem;
        margin-bottom: 1rem;
        line-height: 1.4;
    }
    
    .product-admin-meta {
        font-size: 0.85rem;
        color: #6c757d;
        margin-bottom: 1rem;
    }
    
    .product-admin-meta div {
        margin-bottom: 0.25rem;
    }
    
    .product-admin-actions {
        border-top: 1px solid #e9ecef;
        padding-top: 1rem;
    }
    
    @media (max-width: 768px) {
        .filter-row {
            grid-template-columns: 1fr;
        }
        
        .products-admin-grid {
            grid-template-columns: 1fr;
        }
    }
    </style>
</body>
</html>

