<?php
require_once 'config/config.php';

// Set logout message before destroying session
$_SESSION['logout_success'] = 'You have been successfully logged out. Thank you for visiting!';

// Destroy session and redirect
session_destroy();
redirect('index.php');
?>
