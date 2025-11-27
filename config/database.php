<?php
// Database configuration
define('DB_HOST', 'localhost');
define('DB_NAME', 'product_catalog_cms');
define('DB_USER', 'root');
define('DB_PASS', '');

// Base path configuration - automatically detects project directory
function getBasePath() {
    // Get the directory of the current script
    $scriptPath = $_SERVER['SCRIPT_NAME'];
    $scriptDir = dirname($scriptPath);
    
    // Normalize path separators to forward slashes
    $scriptDir = str_replace('\\', '/', $scriptDir);
    
    // If we're in a subdirectory (like admin/), go up one level
    if (strpos($scriptDir, '/admin') !== false) {
        $scriptDir = dirname($scriptDir);
        // Normalize again after dirname
        $scriptDir = str_replace('\\', '/', $scriptDir);
    }
    
    // Normalize the path (remove trailing slashes, add leading slash)
    $basePath = rtrim($scriptDir, '/');
    if ($basePath !== '' && $basePath !== '/') {
        $basePath = '/' . ltrim($basePath, '/');
    } else {
        $basePath = '';
    }
    
    return $basePath;
}

// Helper function to get redirect URL with base path
function getRedirectUrl($path) {
    $basePath = defined('BASE_PATH') ? BASE_PATH : '';
    // Remove leading slash from path
    $path = ltrim($path, '/');
    if ($basePath === '') {
        return $path;
    }
    // Ensure basePath doesn't have trailing slash and path doesn't have leading slash
    return rtrim($basePath, '/') . '/' . $path;
}

// Define base path constant
if (!defined('BASE_PATH')) {
    define('BASE_PATH', getBasePath());
}

// Create database connection
function getDBConnection() {
    try {
        $pdo = new PDO(
            "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4",
            DB_USER,
            DB_PASS,
            [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false
            ]
        );
        return $pdo;
    } catch (PDOException $e) {
        die("Database connection failed: " . $e->getMessage());
    }
}

// Test database connection
function testDBConnection() {
    try {
        $pdo = getDBConnection();
        return true;
    } catch (Exception $e) {
        return false;
    }
}
?>

