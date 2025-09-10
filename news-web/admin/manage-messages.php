<?php
// admin/manage-messages.php - Contact Messages Management
include_once '../includes/config.php';
include_once '../includes/functions.php';
requireLogin();

$message = '';

// Handle message actions
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['action'])) {
        switch ($_POST['action']) {
            case 'mark_read':
                $id = (int)$_POST['id'];
                $stmt = $pdo->prepare("UPDATE contact_messages SET status = 'read' WHERE id = ?");
                $stmt->execute([$id]);
                $message = 'Message marked as read!';
                break;
                
            case 'mark_unread':
                $id = (int)$_POST['id'];
                $stmt = $pdo->prepare("UPDATE contact_messages SET status = 'unread' WHERE id = ?");
                $stmt->execute([$id]);
                $message = 'Message marked as unread!';
                break;
                
            case 'delete':
                $id = (int)$_POST['id'];
                $stmt = $pdo->prepare("DELETE FROM contact_messages WHERE id = ?");
                $stmt->execute([$id]);
                $message = 'Message deleted successfully!';
                break;
        }
    }
}

// Get all messages
$filter = $_GET['filter'] ?? 'all';
$where_clause = '';
if ($filter == 'unread') {
    $where_clause = "WHERE status = 'unread'";
} elseif ($filter == 'read') {
    $where_clause = "WHERE status = 'read'";
}

$stmt = $pdo->query("SELECT * FROM contact_messages $where_clause ORDER BY created_at DESC");
$messages = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Get counts
$stmt = $pdo->query("SELECT status, COUNT(*) as count FROM contact_messages GROUP BY status");
$counts = [];
while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
    $counts[$row['status']] = $row['count'];
}
$counts['all'] = array_sum($counts);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Messages - Admin Panel</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f4f6f9;
            color: #333;
        }
        .admin-layout {
            display: flex;
            min-height: 100vh;
        }
        .admin-sidebar {
            width: 250px;
            background: #2c3e50;
            color: white;
        }
        .admin-sidebar h2 {
            margin: 0;
        }
        .sidebar-nav ul {
            list-style: none;
            margin: 0;
            padding: 0;
        }
        .sidebar-nav ul li a {
            display: block;
            padding: 1rem 1.5rem;
            color: #ecf0f1;
            text-decoration: none;
        }
        .sidebar-nav ul li a.active, 
        .sidebar-nav ul li a:hover {
            background: #34495e;
        }
        .admin-content {
            flex: 1;
            padding: 2rem;
        }
        .admin-header {
            background: white;
            padding: 1.5rem;
            border-radius: 10px;
            margin-bottom: 2rem;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        .btn {
            display: inline-block;
            padding: 0.4rem 1rem;
            background: #007BFF;
            color: white;
            font-size: 0.9rem;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            text-decoration: none;
        }
        .btn:hover {
            opacity: 0.9;
        }
        .btn-secondary {
            background: #666;
        }
        .btn-warning {
            background: #ff9800;
        }
        .btn-success {
            background: #4caf50;
        }
        .btn-danger {
            background: #e74c3c;
        }
        .alert {
            padding: 1rem;
            border-radius: 6px;
            margin-bottom: 1rem;
        }
        .alert-success {
            background: #d4edda;
            color: #155724;
        }
        .message-item {
            border: 1px solid #ddd;
            border-radius: 10px;
            margin-bottom: 1rem;
            padding: 1.5rem;
        }
        .message-item.unread {
            background: #f8f9fa;
            border-left: 4px solid #3f51b5;
        }
        .status-badge {
            padding: 0.3rem 0.8rem;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 500;
        }
        .status-unread {
            background: #fff3cd;
            color: #856404;
        }
        .status-read {
            background: #d4edda;
            color: #155724;
        }
        .message-body {
            background: #f8f9fa;
            padding: 1rem;
            border-radius: 5px;
            margin-bottom: 1rem;
        }
    </style>
</head>
<body>
    <div class="admin-layout">
        <nav class="admin-sidebar">
            <div style="padding: 2rem; border-bottom: 1px solid #34495e;">
                <h2><?php echo SITE_NAME; ?></h2>
                <p style="color: #bdc3c7; margin: 0.5rem 0 0 0;">Admin Panel</p>
            </div>
            
            <div class="sidebar-nav">
                <ul>
                    <li><a href="dashboard.php"><i class="fas fa-tachometer-alt"></i> Dashboard</a></li>
                    <li><a href="manage-articles.php"><i class="fas fa-newspaper"></i> Articles</a></li>
                    <li><a href="manage-categories.php"><i class="fas fa-tags"></i> Categories</a></li>
                    <li><a href="manage-users.php"><i class="fas fa-users"></i> Users</a></li>
                    <li><a href="manage-messages.php" class="active"><i class="fas fa-envelope"></i> Messages</a></li>
                    <li><a href="../index.php" target="_blank"><i class="fas fa-external-link-alt"></i> View Site</a></li>
                    <li><a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
                </ul>
            </div>
        </nav>
        
        <main class="admin-content">
            <?php if ($message): ?>
                <div class="alert alert-success"><?php echo $message; ?></div>
            <?php endif; ?>
            
            <div class="admin-header">
                <h1>Contact Messages</h1>
                <div style="margin-top: 1rem;">
                    <a href="?filter=all" class="btn <?php echo $filter == 'all' ? '' : 'btn-secondary'; ?>">All (<?php echo $counts['all'] ?? 0; ?>)</a>
                    <a href="?filter=unread" class="btn <?php echo $filter == 'unread' ? '' : 'btn-secondary'; ?>">Unread (<?php echo $counts['unread'] ?? 0; ?>)</a>
                    <a href="?filter=read" class="btn <?php echo $filter == 'read' ? '' : 'btn-secondary'; ?>">Read (<?php echo $counts['read'] ?? 0; ?>)</a>
                </div>
            </div>
            
            <!-- Messages List -->
            <div style="background: white; padding: 2rem; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.1);">
                <?php if (empty($messages)): ?>
                    <p style="text-align: center; color: #666; padding: 2rem 0;">
                        <?php 
                        if ($filter == 'unread') echo 'No unread messages.';
                        elseif ($filter == 'read') echo 'No read messages.';
                        else echo 'No messages yet.';
                        ?>
                    </p>
                <?php else: ?>
                    <div class="messages-list">
                        <?php foreach ($messages as $msg): ?>
                            <div class="message-item <?php echo $msg['status'] == 'unread' ? 'unread' : ''; ?>">
                                <div style="display: flex; justify-content: space-between; align-items: start; margin-bottom: 1rem;">
                                    <div style="flex: 1;">
                                        <h3 style="margin: 0 0 0.5rem 0; color: #333;"><?php echo htmlspecialchars($msg['subject']); ?></h3>
                                        <div style="color: #666; font-size: 0.9rem;">
                                            <strong>From:</strong> <?php echo htmlspecialchars($msg['name']); ?> 
                                            (<a href="mailto:<?php echo htmlspecialchars($msg['email']); ?>" style="color: #3f51b5;"><?php echo htmlspecialchars($msg['email']); ?></a>)
                                            <br>
                                            <strong>Date:</strong> <?php echo date('M j, Y \a\t g:i A', strtotime($msg['created_at'])); ?>
                                        </div>
                                    </div>
                                    <div>
                                        <span class="status-badge <?php echo $msg['status'] == 'unread' ? 'status-unread' : 'status-read'; ?>">
                                            <?php echo ucfirst($msg['status']); ?>
                                        </span>
                                    </div>
                                </div>
                                
                                <div class="message-body">
                                    <p style="margin: 0; line-height: 1.6; color: #333;">
                                        <?php echo nl2br(htmlspecialchars($msg['message'])); ?>
                                    </p>
                                </div>
                                
                                <div style="display: flex; gap: 0.5rem;">
                                    <?php if ($msg['status'] == 'unread'): ?>
                                        <form method="POST" style="display: inline;">
                                            <input type="hidden" name="action" value="mark_read">
                                            <input type="hidden" name="id" value="<?php echo $msg['id']; ?>">
                                            <button type="submit" class="btn">Mark as Read</button>
                                        </form>
                                    <?php else: ?>
                                        <form method="POST" style="display: inline;">
                                            <input type="hidden" name="action" value="mark_unread">
                                            <input type="hidden" name="id" value="<?php echo $msg['id']; ?>">
                                            <button type="submit" class="btn btn-warning">Mark as Unread</button>
                                        </form>
                                    <?php endif; ?>
                                    
                                    <a href="mailto:<?php echo htmlspecialchars($msg['email']); ?>?subject=Re: <?php echo urlencode($msg['subject']); ?>" class="btn btn-success">Reply</a>
                                    
                                    <form method="POST" style="display: inline;" onsubmit="return confirm('Are you sure you want to delete this message?');">
                                        <input type="hidden" name="action" value="delete">
                                        <input type="hidden" name="id" value="<?php echo $msg['id']; ?>">
                                        <button type="submit" class="btn btn-danger">Delete</button>
                                    </form>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        </main>
    </div>
    
    <script src="../js/script.js"></script>
</body>
</html>
