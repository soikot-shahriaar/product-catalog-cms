<?php
require_once 'config/database.php';
require_once 'includes/functions.php';

requireLogin();

$productId = $_GET['id'] ?? null;

if (!$productId || !is_numeric($productId)) {
    setFlashMessage('Invalid product ID.', 'error');
    header('Location: ' . getRedirectUrl('index.php'));
    exit();
}

$pdo = getDBConnection();
$userId = getCurrentUserId();

try {
    // Get product details to check ownership and get image path
    $stmt = $pdo->prepare("SELECT * FROM products WHERE id = ? AND user_id = ?");
    $stmt->execute([$productId, $userId]);
    $product = $stmt->fetch();
    
    if (!$product) {
        setFlashMessage('Product not found or you do not have permission to delete it.', 'error');
        header('Location: ' . getRedirectUrl('index.php'));
        exit();
    }
    
    // Delete the product
    $stmt = $pdo->prepare("DELETE FROM products WHERE id = ? AND user_id = ?");
    
    if ($stmt->execute([$productId, $userId])) {
        // Delete associated image file if it exists
        if ($product['image_path']) {
            deleteImage($product['image_path']);
        }
        
        setFlashMessage('Product deleted successfully.', 'success');
    } else {
        setFlashMessage('Failed to delete product.', 'error');
    }
    
} catch (PDOException $e) {
    setFlashMessage('Failed to delete product.', 'error');
}

header('Location: ' . getRedirectUrl('index.php'));
exit();
?>

