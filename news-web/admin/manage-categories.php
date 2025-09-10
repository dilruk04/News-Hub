<?php
// admin/manage-categories.php - Category Management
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
                $name = sanitize($_POST['name']);
                $description = sanitize($_POST['description']);
                $slug = generateSlug($name);
                
                try {
                    $stmt = $pdo->prepare("INSERT INTO categories (name, slug, description) VALUES (?, ?, ?)");
                    $stmt->execute([$name, $slug, $description]);
                    $message = 'Category created successfully!';
                } catch (PDOException $e) {
                    $error = 'Error creating category. Name might already exist.';
                }
                break;
                
            case 'update':
                $id = (int)$_POST['id'];
                $name = sanitize($_POST['name']);
                $description = sanitize($_POST['description']);
                $slug = generateSlug($name);
                
                try {
                    $stmt = $pdo->prepare("UPDATE categories SET name = ?, slug = ?, description = ? WHERE id = ?");
                    $stmt->execute([$name, $slug, $description, $id]);
                    $message = 'Category updated successfully!';
                } catch (PDOException $e) {
                    $error = 'Error updating category. Name might already exist.';
                }
                break;
                
            case 'delete':
                $id = (int)$_POST['id'];
                
                // Check if category has articles
                $stmt = $pdo->prepare("SELECT COUNT(*) FROM articles WHERE category_id = ?");
                $stmt->execute([$id]);
                $article_count = $stmt->fetchColumn();
                
                if ($article_count > 0) {
                    $error = "Cannot delete category. It has {$article_count} articles associated with it.";
                } else {
                    $stmt = $pdo->prepare("DELETE FROM categories WHERE id = ?");
                    $stmt->execute([$id]);
                    $message = 'Category deleted successfully!';
                }
                break;
        }
    }
}

// Get all categories with article counts
$stmt = $pdo->query("
    SELECT c.*, COUNT(a.id) as article_count 
    FROM categories c 
    LEFT JOIN articles a ON c.id = a.category_id 
    GROUP BY c.id 
    ORDER BY c.name
");
$categories = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Get category for editing
$edit_category = null;
if (isset($_GET['edit'])) {
    $stmt = $pdo->prepare("SELECT * FROM categories WHERE id = ?");
    $stmt->execute([$_GET['edit']]);
    $edit_category = $stmt->fetch(PDO::FETCH_ASSOC);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Categories - Admin Panel</title>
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
                    <li><a href="manage-articles.php"><i class="fas fa-newspaper"></i> Articles</a></li>
                    <li><a href="manage-categories.php" class="active"><i class="fas fa-tags"></i> Categories</a></li>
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
                <h1><?php echo $edit_category ? 'Edit Category' : 'Manage Categories'; ?></h1>
                <?php if (!$edit_category): ?>
                    <button onclick="document.getElementById('category-form').style.display='block'; this.style.display='none';" class="btn">Add New Category</button>
                <?php endif; ?>
            </div>
            
           
            <!-- Category Form -->
<div id="category-form" style="<?php echo $edit_category ? '' : 'display: none;'; ?> background: white; padding: 2rem; border-radius: 10px; margin-bottom: 2rem; box-shadow: 0 2px 10px rgba(0,0,0,0.1); max-width: 600px; margin-left:auto; margin-right:auto;">
    <h2 style="margin-bottom: 1.5rem; font-size: 1.5rem; color: #333; font-family: Arial, sans-serif;">
        <?php echo $edit_category ? 'Edit Category' : 'Add New Category'; ?>
    </h2>
    
    <form method="POST" style="display: flex; flex-direction: column; gap: 1.5rem; font-family: Arial, sans-serif; font-size: 14px; color:#444;">
        <input type="hidden" name="action" value="<?php echo $edit_category ? 'update' : 'create'; ?>">
        <?php if ($edit_category): ?>
            <input type="hidden" name="id" value="<?php echo $edit_category['id']; ?>">
        <?php endif; ?>
        
        <div style="display: flex; flex-direction: column; gap: 0.5rem;">
            <label for="name" style="font-weight: bold;">Category Name *</label>
            <input type="text" id="name" name="name" required 
                   value="<?php echo htmlspecialchars($edit_category['name'] ?? ''); ?>"
                   style="padding: 10px; border: 1px solid #ccc; border-radius: 6px; font-size: 14px;">
        </div>
        
        <div style="display: flex; flex-direction: column; gap: 0.5rem;">
            <label for="description" style="font-weight: bold;">Description</label>
            <textarea id="description" name="description" rows="3" 
                      placeholder="Brief description of this category..."
                      style="padding: 10px; border: 1px solid #ccc; border-radius: 6px; font-size: 14px;"><?php echo htmlspecialchars($edit_category['description'] ?? ''); ?></textarea>
        </div>
        
        <div style="display: flex; gap: 1rem; margin-top: 1rem;">
            <button type="submit" 
                style="padding: 10px 20px; background: #007BFF; color: white; border: none; border-radius: 6px; cursor: pointer; font-weight: bold;">
                <?php echo $edit_category ? 'Update Category' : 'Create Category'; ?>
            </button>
            
            <?php if ($edit_category): ?>
                <a href="manage-categories.php" 
                   style="padding: 10px 20px; background: #666; color: white; border-radius: 6px; text-decoration: none; font-weight: bold;">
                   Cancel
                </a>
            <?php else: ?>
                <button type="button" 
                        onclick="document.getElementById('category-form').style.display='none'; document.querySelector('.admin-header button').style.display='inline-block';" 
                        style="padding: 10px 20px; background: #666; color: white; border: none; border-radius: 6px; cursor: pointer; font-weight: bold;">
                        Cancel
                </button>
            <?php endif; ?>
        </div>
    </form>
</div>

            
            <!-- Categories List -->
            <div style="background: white; padding: 2rem; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.1);">
                <h2>All Categories (<?php echo count($categories); ?>)</h2>
                
                <?php if (empty($categories)): ?>
                    <p style="text-align: center; color: #666; padding: 2rem 0;">No categories found. Create your first category above!</p>
                <?php else: ?>
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>Name</th>
                                <th>Description</th>
                                <th>Articles</th>
                                <th>Created</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($categories as $category): ?>
                                <tr>
                                    <td>
                                        <strong><?php echo htmlspecialchars($category['name']); ?></strong>
                                        <br><small style="color: #666;">/<?php echo htmlspecialchars($category['slug']); ?></small>
                                    </td>
                                    <td><?php echo htmlspecialchars($category['description'] ?: 'No description'); ?></td>
                                    <td>
                                        <?php if ($category['article_count'] > 0): ?>
                                            <a href="manage-articles.php?category=<?php echo $category['id']; ?>" style="color: #3f51b5; text-decoration: none;">
                                                <?php echo $category['article_count']; ?> articles
                                            </a>
                                        <?php else: ?>
                                            0 articles
                                        <?php endif; ?>
                                    </td>
                                    <td><?php echo date('M j, Y', strtotime($category['created_at'])); ?></td>
                                    <td>
                                        <a href="?edit=<?php echo $category['id']; ?>" class="btn" style="padding: 0.3rem 0.8rem; margin-right: 0.5rem; font-size: 0.8rem;">Edit</a>
                                        <a href="../category.php?slug=<?php echo $category['slug']; ?>" target="_blank" class="btn" style="padding: 0.3rem 0.8rem; margin-right: 0.5rem; font-size: 0.8rem; background: #4caf50;">View</a>
                                        <?php if ($category['article_count'] == 0): ?>
                                            <form method="POST" style="display: inline;" onsubmit="return confirm('Are you sure you want to delete this category?');">
                                                <input type="hidden" name="action" value="delete">
                                                <input type="hidden" name="id" value="<?php echo $category['id']; ?>">
                                                <button type="submit" class="btn btn-danger" style="padding: 0.3rem 0.8rem; font-size: 0.8rem;">Delete</button>
                                            </form>
                                        <?php else: ?>
                                            <button disabled class="btn" style="padding: 0.3rem 0.8rem; font-size: 0.8rem; background: #ccc; cursor: not-allowed;" title="Cannot delete category with articles">Delete</button>
                                        <?php endif; ?>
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