<?php
// admin/logout.php - Logout
include_once '../includes/config.php';

// Destroy session
session_destroy();

// Redirect to login page
header('Location: login.php');
exit;
?>