<?php
require_once 'config/database.php';
require_once 'includes/functions.php';

requireLogin();

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = sanitizeInput($_POST['title'] ?? '');
    $description = sanitizeInput($_POST['description'] ?? '');
    $price = $_POST['price'] ?? '';
    
    // Validation
    if (empty($title) || empty($price)) {
        $error = 'Title and price are required.';
    } elseif (!is_numeric($price) || $price < 0) {
        $error = 'Please enter a valid price.';
    } else {
        try {
            $pdo = getDBConnection();
            $userId = getCurrentUserId();
            
            // Handle image upload
            $imagePath = null;
            if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
                $imagePath = handleImageUpload($_FILES['image']);
                if (!$imagePath) {
                    $error = 'Image upload failed. Please try again.';
                }
            }
            
            if (!$error) {
                $stmt = $pdo->prepare("INSERT INTO products (user_id, title, description, price, image_path) VALUES (?, ?, ?, ?, ?)");
                
                if ($stmt->execute([$userId, $title, $description, $price, $imagePath])) {
                    setFlashMessage('Product added successfully!', 'success');
                    header('Location: ' . getRedirectUrl('index.php'));
                    exit();
                } else {
                    $error = 'Failed to add product. Please try again.';
                }
            }
        } catch (PDOException $e) {
            $error = 'Failed to add product. Please try again.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Product - CatalogCraft</title>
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
                <a href="index.php" class="btn btn-secondary">Back to Catalog</a>
                <a href="logout.php" class="btn btn-secondary">Logout</a>
            </div>
        </div>
    </nav>

    <div class="container">
        <div class="form-container">
            <h2>Add New Product</h2>
            
            <?php if ($error): ?>
                <div class="alert alert-error"><?php echo $error; ?></div>
            <?php endif; ?>
            
            <form method="POST" action="" enctype="multipart/form-data">
                <div class="form-group">
                    <label for="title">Product Title:</label>
                    <input type="text" id="title" name="title" required 
                           value="<?php echo htmlspecialchars($title ?? ''); ?>">
                </div>
                
                <div class="form-group">
                    <label for="description">Description:</label>
                    <textarea id="description" name="description" rows="4"><?php echo htmlspecialchars($description ?? ''); ?></textarea>
                </div>
                
                <div class="form-group">
                    <label for="price">Price ($):</label>
                    <input type="number" id="price" name="price" step="0.01" min="0" required 
                           value="<?php echo htmlspecialchars($price ?? ''); ?>">
                </div>
                
                <div class="form-group">
                    <label for="image">Product Image:</label>
                    <input type="file" id="image" name="image" accept="image/*">
                    <small>Supported formats: JPG, PNG, GIF. Max size: 5MB</small>
                </div>
                
                <div class="form-actions">
                    <button type="submit" class="btn btn-primary">Add Product</button>
                    <a href="index.php" class="btn btn-secondary">Cancel</a>
                </div>
            </form>
        </div>
    </div>

<?php include 'includes/footer.php'; ?>

