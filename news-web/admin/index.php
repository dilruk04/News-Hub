<?php
// admin/index.php - Admin Index (redirects to login or dashboard)
include_once '../includes/config.php';
include_once '../includes/functions.php';

if (isLoggedIn()) {
    header('Location: dashboard.php');
} else {
    header('Location: login.php');
}
exit;
?>