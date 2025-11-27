<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($pageTitle) ? $pageTitle : 'CatalogCraft'; ?></title>
    <link rel="stylesheet" href="<?php 
        $basePath = defined('BASE_PATH') ? BASE_PATH : '';
        $cssBase = isset($cssPath) ? $cssPath : $basePath;
        echo $cssBase === '' ? 'css/style.css' : rtrim($cssBase, '/') . '/css/style.css';
    ?>">
</head>
<body>
    <nav class="navbar">
        <div class="nav-container">
            <div class="logo">
                <a href="<?php 
                    $basePath = defined('BASE_PATH') ? BASE_PATH : '';
                    echo $basePath === '' ? 'index.php' : $basePath . '/index.php'; 
                ?>" class="logo-link">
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
                <?php if (isLoggedIn()): ?>
                    <span>Welcome, <?php echo htmlspecialchars(getCurrentUsername()); ?>!</span>
                    <?php if (isAdmin()): ?>
                        <a href="<?php echo $basePath === '' ? 'admin/dashboard.php' : $basePath . '/admin/dashboard.php'; ?>" class="btn btn-secondary">Admin Panel</a>
                    <?php endif; ?>
                    <a href="<?php echo $basePath === '' ? 'add_product.php' : $basePath . '/add_product.php'; ?>" class="btn btn-primary">Add Product</a>
                    <a href="<?php echo $basePath === '' ? 'logout.php' : $basePath . '/logout.php'; ?>" class="btn btn-secondary">Logout</a>
                <?php else: ?>
                    <a href="<?php echo $basePath === '' ? 'login.php' : $basePath . '/login.php'; ?>" class="btn btn-primary">Login</a>
                    <a href="<?php echo $basePath === '' ? 'register.php' : $basePath . '/register.php'; ?>" class="btn btn-secondary">Register</a>
                <?php endif; ?>
            </div>
        </div>
    </nav> 