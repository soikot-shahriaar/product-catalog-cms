<?php
require_once 'config/database.php';
require_once 'includes/functions.php';

requireLogin();

$pdo = getDBConnection();
$userId = getCurrentUserId();

// Get user's products
$stmt = $pdo->prepare("SELECT * FROM products WHERE user_id = ? ORDER BY created_at DESC");
$stmt->execute([$userId]);
$products = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CatalogCraft - My Products</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <nav class="navbar">
        <div class="nav-container">
            <div class="logo">
                <a href="index.php" class="logo-link">
                    <div class="logo-icon">
                        <svg width="32" height="32" viewBox="0 0 32 32" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <rect x="4" y="6" width="24" height="20" rx="2" stroke="currentColor" stroke-width="2" fill="none"/>
                            <rect x="8" y="10" width="4" height="4" rx="1" fill="currentColor"/>
                            <rect x="14" y="10" width="4" height="4" rx="1" fill="currentColor"/>
                            <rect x="20" y="10" width="4" height="4" rx="1" fill="currentColor"/>
                            <rect x="8" y="16" width="4" height="4" rx="1" fill="currentColor"/>
                            <rect x="14" y="16" width="4" height="4" rx="1" fill="currentColor"/>
                            <rect x="20" y="16" width="4" height="4" rx="1" fill="currentColor"/>
                        </svg>
                    </div>
                    <h1 class="logo-text">CatalogCraft</h1>
                </a>
            </div>
            <div class="nav-menu">
                <span>Welcome, <?php echo htmlspecialchars(getCurrentUsername()); ?>!</span>
                <?php if (isAdmin()): ?>
                    <a href="admin/dashboard.php" class="btn btn-secondary">Admin Panel</a>
                <?php endif; ?>
                <a href="add_product.php" class="btn btn-primary">Add Product</a>
                <a href="logout.php" class="btn btn-secondary">Logout</a>
            </div>
        </div>
    </nav>

    <div class="container">
        <?php displayFlashMessage(); ?>
        
        <div class="page-header">
            <h2>My Products</h2>
            <a href="add_product.php" class="btn btn-primary">Add New Product</a>
        </div>

        <?php if (empty($products)): ?>
            <div class="empty-state">
                <h3>No products yet</h3>
                <p>Start building your catalog by adding your first product.</p>
                <a href="add_product.php" class="btn btn-primary">Add Product</a>
            </div>
        <?php else: ?>
            <div class="products-grid">
                <?php foreach ($products as $product): ?>
                    <div class="product-card">
                        <?php if ($product['image_path']): ?>
                            <img src="uploads/<?php echo htmlspecialchars($product['image_path']); ?>" 
                                 alt="<?php echo htmlspecialchars($product['title']); ?>" 
                                 class="product-image">
                        <?php else: ?>
                            <div class="product-image-placeholder">No Image</div>
                        <?php endif; ?>
                        
                        <div class="product-info">
                            <h3 class="product-title"><?php echo htmlspecialchars($product['title']); ?></h3>
                            <p class="product-description"><?php echo htmlspecialchars($product['description']); ?></p>
                            <p class="product-price"><?php echo formatPrice($product['price']); ?></p>
                            
                            <div class="product-actions">
                                <a href="edit_product.php?id=<?php echo $product['id']; ?>" class="btn btn-small btn-primary">Edit</a>
                                <a href="delete_product.php?id=<?php echo $product['id']; ?>" 
                                   class="btn btn-small btn-danger" 
                                   onclick="return confirm('Are you sure you want to delete this product?')">Delete</a>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>

<?php include 'includes/footer.php'; ?>

