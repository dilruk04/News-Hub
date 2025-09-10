<?php
include_once 'includes/config.php';
$password = password_hash('admin123', PASSWORD_DEFAULT);
$stmt = $pdo->prepare("INSERT INTO users (username, email, password, role) VALUES (?, ?, ?, 'admin')");
$stmt->execute(['admin', 'admin@example.com', $password]);
echo "Test user created!";
?>