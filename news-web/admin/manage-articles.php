<?php
// admin/manage-articles.php - Article Management
include_once '../includes/config.php';
include_once '../includes/functions.php';
requireLogin();

$message = '';
$error = '';

// Handle form submissions
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['action'])) {
        switch ($_POST['action']) {
            case 'create':
            case 'update':
                $title = sanitize($_POST['title']);
                $content = sanitize($_POST['content']);
                $excerpt = sanitize($_POST['excerpt']);
                $category_id = (int)$_POST['category_id'];
                $status = $_POST['status'];
                $slug = generateSlug($title);
                
                // Handle file upload
                $featured_image = '';
                if (isset($_FILES['featured_image']) && $_FILES['featured_image']['error'] == 0) {
                    $upload_dir = '../' . UPLOAD_PATH;
                    if (!file_exists($upload_dir)) {
                        mkdir($upload_dir, 0777, true);
                    }
                    
                    $file_extension = strtolower(pathinfo($_FILES['featured_image']['name'], PATHINFO_EXTENSION));
                    $allowed_extensions = ['jpg', 'jpeg', 'png', 'gif'];
                    
                    if (in_array($file_extension, $allowed_extensions)) {
                        $featured_image = uniqid() . '.' . $file_extension;
                        move_uploaded_file($_FILES['featured_image']['tmp_name'], $upload_dir . $featured_image);
                    }
                }
                
                if ($_POST['action'] == 'create') {
                    $stmt = $pdo->prepare("INSERT INTO articles (title, slug, content, excerpt, featured_image, category_id, author_id, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
                    $stmt->execute([$title, $slug, $content, $excerpt, $featured_image, $category_id, $_SESSION['user_id'], $status]);
                    $message = 'Article created successfully!';
                } else {
                    $id = (int)$_POST['id'];
                    if ($featured_image) {
                        $stmt = $pdo->prepare("UPDATE articles SET title = ?, slug = ?, content = ?, excerpt = ?, featured_image = ?, category_id = ?, status = ?, updated_at = NOW() WHERE id = ?");
                        $stmt->execute([$title, $slug, $content, $excerpt, $featured_image, $category_id, $status, $id]);
                    } else {
                        $stmt = $pdo->prepare("UPDATE articles SET title = ?, slug = ?, content = ?, excerpt = ?, category_id = ?, status = ?, updated_at = NOW() WHERE id = ?");
                        $stmt->execute([$title, $slug, $content, $excerpt, $category_id, $status, $id]);
                    }
                    $message = 'Article updated successfully!';
                }
                break;
                
            case 'delete':
                $id = (int)$_POST['id'];
                $stmt = $pdo->prepare("DELETE FROM articles WHERE id = ?");
                $stmt->execute([$id]);
                $message = 'Article deleted successfully!';
                break;
        }
    }
}

// Get all articles
$stmt = $pdo->prepare("
    SELECT a.*, c.name as category_name, u.username as author 
    FROM articles a 
    LEFT JOIN categories c ON a.category_id = c.id 
    LEFT JOIN users u ON a.author_id = u.id 
    ORDER BY a.created_at DESC
");
$stmt->execute();
$articles = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Get article for editing
$edit_article = null;
if (isset($_GET['edit'])) {
    $stmt = $pdo->prepare("SELECT * FROM articles WHERE id = ?");
    $stmt->execute([$_GET['edit']]);
    $edit_article = $stmt->fetch(PDO::FETCH_ASSOC);
}

// Get categories for dropdown
$categories = getCategories($pdo);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Articles - Admin Panel</title>
    <link rel="stylesheet" href="../css/style.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body>
    <div class="admin-layout">
        <nav class="admin-sidebar">
            <div style="padding: 2rem; border-bottom: 1px solid #34495e;">
                <h2 style="color: white; margin: 0;"><?php echo SITE_NAME; ?></h2>
                <p style="color: #bdc3c7; margin: 0.5rem 0 0 0;">Admin Panel</p>
            </div>
            
            <div class="sidebar-nav">
                <ul>
                    <li><a href="dashboard.php"><i class="fas fa-tachometer-alt"></i> Dashboard</a></li>
                    <li><a href="manage-articles.php" class="active"><i class="fas fa-newspaper"></i> Articles</a></li>
                    <li><a href="manage-categories.php"><i class="fas fa-tags"></i> Categories</a></li>
                    <li><a href="manage-users.php"><i class="fas fa-users"></i> Users</a></li>
                    <li><a href="manage-messages.php"><i class="fas fa-envelope"></i> Messages</a></li>
                    <li><a href="../index.php" target="_blank"><i class="fas fa-external-link-alt"></i> View Site</a></li>
                    <li><a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
                </ul>
            </div>
        </nav>
        
        <main class="admin-content">
            <?php if ($message): ?>
                <div class="alert alert-success"><?php echo $message; ?></div>
            <?php endif; ?>
            
            <?php if ($error): ?>
                <div class="alert alert-error"><?php echo $error; ?></div>
            <?php endif; ?>
            
            <div class="admin-header" style="background: white; padding: 1.5rem; border-radius: 10px; margin-bottom: 2rem; box-shadow: 0 2px 10px rgba(0,0,0,0.1);">
                <h1><?php echo $edit_article ? 'Edit Article' : 'Manage Articles'; ?></h1>
                <?php if (!$edit_article): ?>
                    <button onclick="document.getElementById('article-form').style.display='block'; this.style.display='none';" 
        style="padding: 0.85rem 1.5rem; background: linear-gradient(135deg, #6366f1 0%, #4f46e5 100%); color: #fff; border: none; border-radius: 8px; font-size: 1rem; font-weight: 600; font-family: 'Inter', sans-serif; cursor: pointer; transition: background 0.3s ease, transform 0.3s ease, box-shadow 0.3s ease; display: inline-block;"
        onmouseover="this.style.background='linear-gradient(135deg, #4f46e5 0%, #4338ca 100%)'; this.style.transform='translateY(-2px)'; this.style.boxShadow='0 6px 15px rgba(0, 0, 0, 0.2)'"
        onmouseout="this.style.background='linear-gradient(135deg, #6366f1 0%, #4f46e5 100%)'; this.style.transform='translateY(0)'; this.style.boxShadow='none'"
        onfocus="this.style.outline='none'; this.style.boxShadow='0 0 0 3px rgba(99, 102, 241, 0.3)'"
        onblur="this.style.boxShadow='none'"
        aria-label="Add new article">
    Add New Article
</button>
                <?php endif; ?>
            </div>
            
            <!-- Article Form -->
<div id="article-form" 
     style="<?php echo $edit_article ? '' : 'display: none;'; ?> background: white; padding: 2rem; border-radius: 10px; margin-bottom: 2rem; box-shadow: 0 2px 10px rgba(0,0,0,0.1);">

    <h2 style="margin-bottom: 1rem; font-size: 1.5rem; color: #333;">
        <?php echo $edit_article ? 'Edit Article' : 'Add New Article'; ?>
    </h2>

    <form method="POST" enctype="multipart/form-data" class="admin-form" style="display: flex; flex-direction: column; gap: 1rem;">
        <input type="hidden" name="action" value="<?php echo $edit_article ? 'update' : 'create'; ?>">
        <?php if ($edit_article): ?>
            <input type="hidden" name="id" value="<?php echo $edit_article['id']; ?>">
        <?php endif; ?>

        <div style="display: flex; flex-direction: column; gap: 0.5rem;">
            <label for="title" style="font-weight: 600;">Title *</label>
            <input type="text" id="title" name="title" required 
                   style="padding: 0.5rem; border: 1px solid #ccc; border-radius: 5px;" 
                   value="<?php echo htmlspecialchars($edit_article['title'] ?? ''); ?>">
        </div>

        <div style="display: flex; flex-direction: column; gap: 0.5rem;">
            <label for="excerpt" style="font-weight: 600;">Excerpt</label>
            <textarea id="excerpt" name="excerpt" rows="3" placeholder="Brief description of the article..."
                      style="padding: 0.5rem; border: 1px solid #ccc; border-radius: 5px;"><?php echo htmlspecialchars($edit_article['excerpt'] ?? ''); ?></textarea>
        </div>

        <div style="display: flex; flex-direction: column; gap: 0.5rem;">
            <label for="content" style="font-weight: 600;">Content *</label>
            <textarea id="content" name="content" rows="10" required
                      style="padding: 0.5rem; border: 1px solid #ccc; border-radius: 5px;"><?php echo htmlspecialchars($edit_article['content'] ?? ''); ?></textarea>
        </div>

        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
            <div style="display: flex; flex-direction: column; gap: 0.5rem;">
                <label for="category_id" style="font-weight: 600;">Category</label>
                <select id="category_id" name="category_id" 
                        style="padding: 0.5rem; border: 1px solid #ccc; border-radius: 5px;">
                    <option value="">Select Category</option>
                    <?php foreach ($categories as $category): ?>
                        <option value="<?php echo $category['id']; ?>" 
                            <?php echo ($edit_article && $edit_article['category_id'] == $category['id']) ? 'selected' : ''; ?>>
                            <?php echo htmlspecialchars($category['name']); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div style="display: flex; flex-direction: column; gap: 0.5rem;">
                <label for="status" style="font-weight: 600;">Status</label>
                <select id="status" name="status" 
                        style="padding: 0.5rem; border: 1px solid #ccc; border-radius: 5px;">
                    <option value="draft" <?php echo ($edit_article && $edit_article['status'] == 'draft') ? 'selected' : ''; ?>>Draft</option>
                    <option value="published" <?php echo ($edit_article && $edit_article['status'] == 'published') ? 'selected' : ''; ?>>Published</option>
                </select>
            </div>
        </div>

        <div style="display: flex; flex-direction: column; gap: 0.5rem;">
            <label for="featured_image" style="font-weight: 600;">Featured Image</label>
            <input type="file" id="featured_image" name="featured_image" accept="image/*"
                   style="padding: 0.5rem; border: 1px solid #ccc; border-radius: 5px;">
            <?php if ($edit_article && $edit_article['featured_image']): ?>
                <p style="margin-top: 0.5rem; color: #666; font-size: 0.9rem;">
                    Current: <?php echo htmlspecialchars($edit_article['featured_image']); ?>
                </p>
            <?php endif; ?>
        </div>

        <div style="display: flex; gap: 1rem; margin-top: 2rem;">
            <button type="submit" 
                    style="padding: 0.7rem 1.5rem; background: #007BFF; color: white; border: none; border-radius: 5px; cursor: pointer;">
                <?php echo $edit_article ? 'Update Article' : 'Create Article'; ?>
            </button>
            
            <?php if ($edit_article): ?>
                <a href="manage-articles.php" 
                   style="padding: 0.7rem 1.5rem; background: #666; color: white; border-radius: 5px; text-decoration: none; display: inline-block;">
                   Cancel
                </a>
            <?php else: ?>
                <button type="button" 
                        onclick="document.getElementById('article-form').style.display='none'; document.querySelector('.admin-header button').style.display='inline-block';" 
                        style="padding: 0.7rem 1.5rem; background: #666; color: white; border: none; border-radius: 5px; cursor: pointer;">
                        Cancel
                </button>
            <?php endif; ?>
        </div>
    </form>
</div>

            
            <!-- Articles List -->
            <div style="background: white; padding: 2rem; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.1);">
                <h2>All Articles (<?php echo count($articles); ?>)</h2>
                
                <?php if (empty($articles)): ?>
                    <p style="text-align: center; color: #666; padding: 2rem 0;">No articles found. Create your first article above!</p>
                <?php else: ?>
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>Title</th>
                                <th>Category</th>
                                <th>Author</th>
                                <th>Status</th>
                                <th>Views</th>
                                <th>Created</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($articles as $article): ?>
                                <tr>
                                    <td>
                                        <strong><?php echo htmlspecialchars($article['title']); ?></strong>
                                        <?php if ($article['featured_image']): ?>
                                            <span style="color: #3f51b5; margin-left: 0.5rem;"><i class="fas fa-image"></i></span>
                                        <?php endif; ?>
                                    </td>
                                    <td><?php echo htmlspecialchars($article['category_name'] ?: 'Uncategorized'); ?></td>
                                    <td><?php echo htmlspecialchars($article['author']); ?></td>
                                    <td>
                                        <span class="status-badge" style="padding: 0.3rem 0.8rem; border-radius: 20px; font-size: 0.8rem; font-weight: 500; <?php echo $article['status'] == 'published' ? 'background: #d4edda; color: #155724;' : 'background: #fff3cd; color: #856404;'; ?>">
                                            <?php echo ucfirst($article['status']); ?>
                                        </span>
                                    </td>
                                    <td><?php echo $article['views']; ?></td>
                                    <td><?php echo date('M j, Y', strtotime($article['created_at'])); ?></td>
                                    <td>
                                        <a href="?edit=<?php echo $article['id']; ?>" class="btn" style="padding: 0.3rem 0.8rem; margin-right: 0.5rem; font-size: 0.8rem;">Edit</a>
                                        <?php if ($article['status'] == 'published'): ?>
                                            <a href="../article.php?slug=<?php echo $article['slug']; ?>" target="_blank" class="btn" style="padding: 0.3rem 0.8rem; margin-right: 0.5rem; font-size: 0.8rem; background: #4caf50;">View</a>
                                        <?php endif; ?>
                                        <form method="POST" style="display: inline;" onsubmit="return confirm('Are you sure you want to delete this article?');">
                                            <input type="hidden" name="action" value="delete">
                                            <input type="hidden" name="id" value="<?php echo $article['id']; ?>">
                                            <button type="submit" class="btn btn-danger" style="padding: 0.3rem 0.8rem; font-size: 0.8rem;">Delete</button>
                                        </form>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                <?php endif; ?>
            </div>
        </main>
    </div>
    
    <script src="../js/script.js"></script>
</body>
</html>

<?php