<?php
// Common functions for CatalogCraft

// Include database connection
require_once __DIR__ . '/../config/database.php';

// Start session if not already started
function startSession() {
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
}

// Check if user is logged in
function isLoggedIn() {
    startSession();
    return isset($_SESSION['user_id']) && !empty($_SESSION['user_id']);
}

// Get current user ID
function getCurrentUserId() {
    startSession();
    return $_SESSION['user_id'] ?? null;
}

// Get current username
function getCurrentUsername() {
    startSession();
    return $_SESSION['username'] ?? null;
}

// Redirect to login if not authenticated
function requireLogin() {
    if (!isLoggedIn()) {
        header('Location: ' . getRedirectUrl('login.php'));
        exit();
    }
}

// Sanitize input data
function sanitizeInput($data) {
    return htmlspecialchars(strip_tags(trim($data)));
}

// Validate email format
function isValidEmail($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
}

// Generate CSRF token
function generateCSRFToken() {
    startSession();
    if (!isset($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

// Verify CSRF token
function verifyCSRFToken($token) {
    startSession();
    return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
}

// Format price for display
function formatPrice($price) {
    return '$' . number_format($price, 2);
}

// Handle file upload for product images
function handleImageUpload($file, $uploadDir = 'uploads/') {
    if (!isset($file) || $file['error'] !== UPLOAD_ERR_OK) {
        return false;
    }
    
    // Check file type
    $allowedTypes = ['image/jpeg', 'image/png', 'image/gif'];
    if (!in_array($file['type'], $allowedTypes)) {
        return false;
    }
    
    // Check file size (max 5MB)
    if ($file['size'] > 5 * 1024 * 1024) {
        return false;
    }
    
    // Generate unique filename
    $extension = pathinfo($file['name'], PATHINFO_EXTENSION);
    $filename = uniqid() . '.' . $extension;
    $uploadPath = $uploadDir . $filename;
    
    // Create upload directory if it doesn't exist
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0755, true);
    }
    
    // Move uploaded file
    if (move_uploaded_file($file['tmp_name'], $uploadPath)) {
        return $filename;
    }
    
    return false;
}

// Delete uploaded image file
function deleteImage($filename, $uploadDir = 'uploads/') {
    if ($filename && file_exists($uploadDir . $filename)) {
        unlink($uploadDir . $filename);
    }
}

// Display flash messages
function displayFlashMessage() {
    startSession();
    if (isset($_SESSION['flash_message'])) {
        $message = $_SESSION['flash_message'];
        $type = $_SESSION['flash_type'] ?? 'info';
        unset($_SESSION['flash_message'], $_SESSION['flash_type']);
        
        echo "<div class='alert alert-{$type}'>{$message}</div>";
    }
}

// Set flash message
function setFlashMessage($message, $type = 'info') {
    startSession();
    $_SESSION['flash_message'] = $message;
    $_SESSION['flash_type'] = $type;
}

// Logout user
function logout() {
    startSession();
    session_destroy();
    header('Location: ' . getRedirectUrl('login.php'));
    exit();
}

// Admin-specific functions

// Check if current user is admin
function isAdmin() {
    if (!isLoggedIn()) {
        return false;
    }
    
    startSession();
    if (isset($_SESSION['is_admin'])) {
        return $_SESSION['is_admin'];
    }
    
    // Check database if not in session
    try {
        $pdo = getDBConnection();
        $stmt = $pdo->prepare("SELECT is_admin FROM users WHERE id = ?");
        $stmt->execute([getCurrentUserId()]);
        $user = $stmt->fetch();
        
        $_SESSION['is_admin'] = $user['is_admin'] ?? false;
        return $_SESSION['is_admin'];
    } catch (PDOException $e) {
        return false;
    }
}

// Require admin privileges
function requireAdmin() {
    if (!isAdmin()) {
        setFlashMessage('Access denied. Admin privileges required.', 'error');
        header('Location: ' . getRedirectUrl('index.php'));
        exit();
    }
}

// Log admin activity
function logAdminActivity($action, $targetType, $targetId = null, $description = null) {
    if (!isAdmin()) {
        return false;
    }
    
    try {
        $pdo = getDBConnection();
        $stmt = $pdo->prepare("INSERT INTO admin_logs (admin_id, action, target_type, target_id, description, ip_address) VALUES (?, ?, ?, ?, ?, ?)");
        
        $ipAddress = $_SERVER['REMOTE_ADDR'] ?? 'unknown';
        return $stmt->execute([
            getCurrentUserId(),
            $action,
            $targetType,
            $targetId,
            $description,
            $ipAddress
        ]);
    } catch (PDOException $e) {
        return false;
    }
}

// Get system statistics for admin dashboard
function getSystemStats() {
    try {
        $pdo = getDBConnection();
        
        // Total users
        $stmt = $pdo->query("SELECT COUNT(*) as total_users FROM users");
        $totalUsers = $stmt->fetch()['total_users'];
        
        // Total products
        $stmt = $pdo->query("SELECT COUNT(*) as total_products FROM products");
        $totalProducts = $stmt->fetch()['total_products'];
        
        // Recent registrations (last 30 days)
        $stmt = $pdo->query("SELECT COUNT(*) as recent_users FROM users WHERE created_at >= DATE_SUB(NOW(), INTERVAL 30 DAY)");
        $recentUsers = $stmt->fetch()['recent_users'];
        
        // Recent products (last 30 days)
        $stmt = $pdo->query("SELECT COUNT(*) as recent_products FROM products WHERE created_at >= DATE_SUB(NOW(), INTERVAL 30 DAY)");
        $recentProducts = $stmt->fetch()['recent_products'];
        
        // Admin count
        $stmt = $pdo->query("SELECT COUNT(*) as admin_count FROM users WHERE is_admin = TRUE");
        $adminCount = $stmt->fetch()['admin_count'];
        
        return [
            'total_users' => $totalUsers,
            'total_products' => $totalProducts,
            'recent_users' => $recentUsers,
            'recent_products' => $recentProducts,
            'admin_count' => $adminCount
        ];
    } catch (PDOException $e) {
        return [
            'total_users' => 0,
            'total_products' => 0,
            'recent_users' => 0,
            'recent_products' => 0,
            'admin_count' => 0
        ];
    }
}

// Get recent admin activity
function getRecentAdminActivity($limit = 10) {
    try {
        $pdo = getDBConnection();
        $stmt = $pdo->prepare("
            SELECT al.*, u.username 
            FROM admin_logs al 
            JOIN users u ON al.admin_id = u.id 
            ORDER BY al.created_at DESC 
            LIMIT ?
        ");
        $stmt->execute([$limit]);
        return $stmt->fetchAll();
    } catch (PDOException $e) {
        return [];
    }
}

// Update login function to store admin status in session
function updateLoginForAdmin($userId, $username) {
    try {
        $pdo = getDBConnection();
        $stmt = $pdo->prepare("SELECT is_admin FROM users WHERE id = ?");
        $stmt->execute([$userId]);
        $user = $stmt->fetch();
        
        $_SESSION['user_id'] = $userId;
        $_SESSION['username'] = $username;
        $_SESSION['is_admin'] = $user['is_admin'] ?? false;
        
        return true;
    } catch (PDOException $e) {
        return false;
    }
}

