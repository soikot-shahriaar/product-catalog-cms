<?php
/**
 * Database Connection Test Script
 * Run this script to verify your database configuration
 */

require_once 'config/database.php';

echo "<h1>Product Catalog CMS - Database Connection Test</h1>";

// Test database connection
echo "<h2>Testing Database Connection...</h2>";

try {
    $pdo = getDBConnection();
    echo "<p style='color: green;'>✓ Database connection successful!</p>";
    
    // Test if tables exist
    echo "<h2>Checking Database Tables...</h2>";
    
    $tables = ['users', 'products'];
    foreach ($tables as $table) {
        try {
            $stmt = $pdo->query("SELECT COUNT(*) FROM $table");
            $count = $stmt->fetchColumn();
            echo "<p style='color: green;'>✓ Table '$table' exists with $count records</p>";
        } catch (PDOException $e) {
            echo "<p style='color: red;'>✗ Table '$table' not found or error: " . $e->getMessage() . "</p>";
        }
    }
    
    // Test sample data
    echo "<h2>Sample Data Check...</h2>";
    try {
        $stmt = $pdo->query("SELECT username FROM users LIMIT 1");
        $user = $stmt->fetch();
        if ($user) {
            echo "<p style='color: green;'>✓ Sample user found: " . htmlspecialchars($user['username']) . "</p>";
        } else {
            echo "<p style='color: orange;'>⚠ No users found in database</p>";
        }
    } catch (PDOException $e) {
        echo "<p style='color: red;'>✗ Error checking users: " . $e->getMessage() . "</p>";
    }
    
    // Test uploads directory
    echo "<h2>File System Check...</h2>";
    $uploadDir = 'uploads/';
    if (is_dir($uploadDir)) {
        if (is_writable($uploadDir)) {
            echo "<p style='color: green;'>✓ Uploads directory exists and is writable</p>";
        } else {
            echo "<p style='color: red;'>✗ Uploads directory exists but is not writable</p>";
        }
    } else {
        echo "<p style='color: orange;'>⚠ Uploads directory does not exist - will be created automatically</p>";
    }
    
    echo "<h2>Test Complete</h2>";
    echo "<p>If all checks passed, your CMS is ready to use!</p>";
    echo "<p><a href='index.php'>Go to CMS Dashboard</a> | <a href='login.php'>Login Page</a></p>";
    
} catch (PDOException $e) {
    echo "<p style='color: red;'>✗ Database connection failed: " . $e->getMessage() . "</p>";
    echo "<h3>Troubleshooting:</h3>";
    echo "<ul>";
    echo "<li>Check your database credentials in config/database.php</li>";
    echo "<li>Ensure MySQL service is running</li>";
    echo "<li>Verify the database exists</li>";
    echo "<li>Run the SQL setup script: mysql -u username -p database_name < sql/setup.sql</li>";
    echo "</ul>";
}
?>

<style>
body {
    font-family: Arial, sans-serif;
    max-width: 800px;
    margin: 0 auto;
    padding: 20px;
    background: #f5f5f5;
}
h1, h2 {
    color: #333;
}
p {
    padding: 10px;
    border-radius: 5px;
    margin: 10px 0;
}
</style>

