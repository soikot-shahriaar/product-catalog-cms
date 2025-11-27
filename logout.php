<?php
require_once 'config/database.php';
require_once 'includes/functions.php';

startSession();

// Destroy session and redirect to login
session_destroy();
header('Location: ' . getRedirectUrl('login.php'));
exit();
?>

