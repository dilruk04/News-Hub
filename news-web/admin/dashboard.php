<?php
// admin/dashboard.php - Admin Dashboard
include_once '../includes/config.php';
include_once '../includes/functions.php';
requireLogin();

// Get statistics
try {
    $stats = [];
    $stmt = $pdo->query("SELECT COUNT(*) FROM articles WHERE status = 'published'");
    $stats['published_articles'] = $stmt->fetchColumn();

    $stmt = $pdo->query("SELECT COUNT(*) FROM articles WHERE status = 'draft'");
    $stats['draft_articles'] = $stmt->fetchColumn();

    $stmt = $pdo->query("SELECT COUNT(*) FROM categories");
    $stats['total_categories'] = $stmt->fetchColumn();

    $stmt = $pdo->query("SELECT COUNT(*) FROM contact_messages WHERE status = 'unread'");
    $stats['unread_messages'] = $stmt->fetchColumn();

    // Get recent articles
    $stmt = $pdo->prepare("
        SELECT a.*, c.name as category_name 
        FROM articles a 
        LEFT JOIN categories c ON a.category_id = c.id 
        ORDER BY a.created_at DESC 
        LIMIT 5
    ");
    $stmt->execute();
    $recent_articles = $stmt->fetchAll();
} catch (PDOException $e) {
    error_log("Dashboard query failed: " . $e->getMessage());
    die('<div class="alert-error">Error loading dashboard data. Please try again or contact support.</div>');
}

$page_title = 'Dashboard';
$current_page = basename($_SERVER['PHP_SELF']);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($page_title); ?> - Admin Panel</title>
    <link rel="stylesheet" href="../css/style.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
</head>
<body>
    <button class="toggle-sidebar" onclick="toggleSidebar()">
        <i class="fas fa-bars"></i>
    </button>
    
    <div class="admin-layout">
        <nav class="admin-sidebar">
            <div class="sidebar-header">
                <h2><?php echo htmlspecialchars(SITE_NAME); ?></h2>
                <p>Admin Panel</p>
                <button class="close-sidebar" onclick="toggleSidebar()">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <div class="sidebar-nav">
                <ul>
                    <li><a href="dashboard.php" class="<?php echo $current_page === 'dashboard.php' ? 'active' : ''; ?>"><i class="fas fa-tachometer-alt"></i> Dashboard</a></li>
                    <li><a href="manage-articles.php" class="<?php echo $current_page === 'manage-articles.php' ? 'active' : ''; ?>"><i class="fas fa-newspaper"></i> Articles</a></li>
                    <li><a href="manage-categories.php" class="<?php echo $current_page === 'manage-categories.php' ? 'active' : ''; ?>"><i class="fas fa-tags"></i> Categories</a></li>
                    <li><a href="manage-users.php" class="<?php echo $current_page === 'manage-users.php' ? 'active' : ''; ?>"><i class="fas fa-users"></i> Users</a></li>
                    <li><a href="manage-messages.php" class="<?php echo $current_page === 'manage-messages.php' ? 'active' : ''; ?>"><i class="fas fa-envelope"></i> Messages</a></li>
                    <li><a href="../index.php" target="_blank"><i class="fas fa-external-link-alt"></i> View Site</a></li>
                    <li><a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
                </ul>
            </div>
        </nav>
        
        <main class="admin-content">
            <div class="admin-header">
                <h1>Dashboard</h1>
                <p>Welcome back, <?php echo htmlspecialchars($_SESSION['username'] ?? 'Guest'); ?>! Here's your site overview.</p>
            </div>
            
            <div class="stats-grid">
                <div class="stat-card published">
                    <i class="fas fa-newspaper"></i>
                    <h3><?php echo htmlspecialchars($stats['published_articles']); ?></h3>
                    <p>Published Articles</p>
                </div>
                <div class="stat-card draft">
                    <i class="fas fa-edit"></i>
                    <h3><?php echo htmlspecialchars($stats['draft_articles']); ?></h3>
                    <p>Draft Articles</p>
                </div>
                <div class="stat-card categories">
                    <i class="fas fa-tags"></i>
                    <h3><?php echo htmlspecialchars($stats['total_categories']); ?></h3>
                    <p>Categories</p>
                </div>
                <div class="stat-card messages">
                    <i class="fas fa-envelope"></i>
                    <h3><?php echo htmlspecialchars($stats['unread_messages']); ?></h3>
                    <p>Unread Messages</p>
                </div>
            </div>
            
            <div class="recent-articles">
                <div class="recent-articles-header">
                    <h2>Recent Articles</h2>
                    <a href="manage-articles.php" class="btn">View All Articles</a>
                </div>
                
                <?php if (empty($recent_articles)): ?>
                    <p>No articles yet. <a href="manage-articles.php">Create your first article</a>!</p>
                <?php else: ?>
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>Title</th>
                                <th>Category</th>
                                <th>Status</th>
                                <th>Created</th>
                                <th>Views</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($recent_articles as $article): ?>
                                <tr>
                                    <td>
                                        <a href="manage-articles.php?edit=<?php echo htmlspecialchars($article['id']); ?>">
                                            <?php echo htmlspecialchars($article['title']); ?>
                                        </a>
                                    </td>
                                    <td><?php echo htmlspecialchars($article['category_name'] ?: 'Unc Sheep categories'); ?></td>
                                    <td>
                                        <span class="status-badge <?php echo $article['status']; ?>">
                                            <?php echo htmlspecialchars(ucfirst($article['status'])); ?>
                                        </span>
                                    </td>
                                    <td><?php echo htmlspecialchars(formatDate($article['created_at'])); ?></td>
                                    <td><?php echo htmlspecialchars($article['views']); ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                <?php endif; ?>
            </div>
        </main>
    </div>
    
    <script>
        function toggleSidebar() {
            document.querySelector('.admin-sidebar').classList.toggle('active');
        }
    </script>
</body>
</html>
<?php
ob_end_flush();
?>