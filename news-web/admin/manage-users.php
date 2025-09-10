<?php
// admin/manage-users.php - User Management
include_once '../includes/config.php';
include_once '../includes/functions.php';
requireLogin();

// Only admin can access user management
if ($_SESSION['role'] != 'admin') {
    header('Location: dashboard.php');
    exit;
}

$message = '';
$error = '';

// Handle form submissions
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['action'])) {
        switch ($_POST['action']) {
            case 'create':
                $username = sanitize($_POST['username']);
                $email = sanitize($_POST['email']);
                $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
                $role = $_POST['role'];
                
                try {
                    $stmt = $pdo->prepare("INSERT INTO users (username, email, password, role) VALUES (?, ?, ?, ?)");
                    $stmt->execute([$username, $email, $password, $role]);
                    $message = 'User created successfully!';
                } catch (PDOException $e) {
                    $error = 'Error creating user. Username or email might already exist.';
                }
                break;
                
            case 'update':
                $id = (int)$_POST['id'];
                $username = sanitize($_POST['username']);
                $email = sanitize($_POST['email']);
                $role = $_POST['role'];
                
                try {
                    if (!empty($_POST['password'])) {
                        $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
                        $stmt = $pdo->prepare("UPDATE users SET username = ?, email = ?, password = ?, role = ? WHERE id = ?");
                        $stmt->execute([$username, $email, $password, $role, $id]);
                    } else {
                        $stmt = $pdo->prepare("UPDATE users SET username = ?, email = ?, role = ? WHERE id = ?");
                        $stmt->execute([$username, $email, $role, $id]);
                    }
                    $message = 'User updated successfully!';
                } catch (PDOException $e) {
                    $error = 'Error updating user. Username or email might already exist.';
                }
                break;
                
            case 'delete':
                $id = (int)$_POST['id'];
                
                // Prevent deleting current user
                if ($id == $_SESSION['user_id']) {
                    $error = 'You cannot delete your own account.';
                } else {
                    $stmt = $pdo->prepare("DELETE FROM users WHERE id = ?");
                    $stmt->execute([$id]);
                    $message = 'User deleted successfully!';
                }
                break;
        }
    }
}

// Get all users
$stmt = $pdo->query("SELECT * FROM users ORDER BY created_at DESC");
$users = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Get user for editing
$edit_user = null;
if (isset($_GET['edit'])) {
    $stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
    $stmt->execute([$_GET['edit']]);
    $edit_user = $stmt->fetch(PDO::FETCH_ASSOC);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Users - Admin Panel</title>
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
                    <li><a href="manage-categories.php"><i class="fas fa-tags"></i> Categories</a></li>
                    <li><a href="manage-users.php" class="active"><i class="fas fa-users"></i> Users</a></li>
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
                <h1><?php echo $edit_user ? 'Edit User' : 'Manage Users'; ?></h1>
                <?php if (!$edit_user): ?>
                    <button onclick="document.getElementById('user-form').style.display='block'; this.style.display='none';" class="btn">Add New User</button>
                <?php endif; ?>
            </div>
            
            <!-- User Form -->
            <div id="user-form" style="<?php echo $edit_user ? '' : 'display: none;'; ?> background: white; padding: 2rem; border-radius: 10px; margin-bottom: 2rem; box-shadow: 0 2px 10px rgba(0,0,0,0.1);">
                <h2><?php echo $edit_user ? 'Edit User' : 'Add New User'; ?></h2>
                <form method="POST" class="admin-form">
                    <input type="hidden" name="action" value="<?php echo $edit_user ? 'update' : 'create'; ?>">
                    <?php if ($edit_user): ?>
                        <input type="hidden" name="id" value="<?php echo $edit_user['id']; ?>">
                    <?php endif; ?>
                    
                    <div class="form-group">
                        <label for="username">Username *</label>
                        <input type="text" id="username" name="username" class="form-control" required 
                               value="<?php echo htmlspecialchars($edit_user['username'] ?? ''); ?>">
                    </div>
                    
                    <div class="form-group">
                        <label for="email">Email *</label>
                        <input type="email" id="email" name="email" class="form-control" required 
                               value="<?php echo htmlspecialchars($edit_user['email'] ?? ''); ?>">
                    </div>
                    
                    <div class="form-group">
                        <label for="password">Password <?php echo $edit_user ? '(leave blank to keep current)' : '*'; ?></label>
                        <input type="password" id="password" name="password" class="form-control" 
                               <?php echo $edit_user ? '' : 'required'; ?>>
                    </div>
                    
                    <div class="form-group">
                        <label for="role">Role</label>
                        <select id="role" name="role" class="form-control">
                            <option value="editor" <?php echo ($edit_user && $edit_user['role'] == 'editor') ? 'selected' : ''; ?>>Editor</option>
                            <option value="admin" <?php echo ($edit_user && $edit_user['role'] == 'admin') ? 'selected' : ''; ?>>Admin</option>
                        </select>
                    </div>
                    
                    <div style="display: flex; gap: 1rem; margin-top: 2rem;">
                        <button type="submit" class="btn"><?php echo $edit_user ? 'Update User' : 'Create User'; ?></button>
                        <?php if ($edit_user): ?>
                            <a href="manage-users.php" class="btn" style="background: #666; text-decoration: none;">Cancel</a>
                        <?php else: ?>
                            <button type="button" onclick="document.getElementById('user-form').style.display='none'; document.querySelector('.admin-header button').style.display='inline-block';" class="btn" style="background: #666;">Cancel</button>
                        <?php endif; ?>
                    </div>
                </form>
            </div>
            
            <!-- Users List -->
            <div style="background: white; padding: 2rem; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.1);">
                <h2>All Users (<?php echo count($users); ?>)</h2>
                
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Username</th>
                            <th>Email</th>
                            <th>Role</th>
                            <th>Created</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($users as $user): ?>
                            <tr <?php echo ($user['id'] == $_SESSION['user_id']) ? 'style="background: #f0f8ff;"' : ''; ?>>
                                <td>
                                    <strong><?php echo htmlspecialchars($user['username']); ?></strong>
                                    <?php if ($user['id'] == $_SESSION['user_id']): ?>
                                        <span style="color: #3f51b5; margin-left: 0.5rem;">(You)</span>
                                    <?php endif; ?>
                                </td>
                                <td><?php echo htmlspecialchars($user['email']); ?></td>
                                <td>
                                    <span class="status-badge" style="padding: 0.3rem 0.8rem; border-radius: 20px; font-size: 0.8rem; font-weight: 500; <?php echo $user['role'] == 'admin' ? 'background: #e3f2fd; color: #1565c0;' : 'background: #f3e5f5; color: #7b1fa2;'; ?>">
                                        <?php echo ucfirst($user['role']); ?>
                                    </span>
                                </td>
                                <td><?php echo date('M j, Y', strtotime($user['created_at'])); ?></td>
                                <td>
                                    <a href="?edit=<?php echo $user['id']; ?>" class="btn" style="padding: 0.3rem 0.8rem; margin-right: 0.5rem; font-size: 0.8rem;">Edit</a>
                                    <?php if ($user['id'] != $_SESSION['user_id']): ?>
                                        <form method="POST" style="display: inline;" onsubmit="return confirm('Are you sure you want to delete this user?');">
                                            <input type="hidden" name="action" value="delete">
                                            <input type="hidden" name="id" value="<?php echo $user['id']; ?>">
                                            <button type="submit" class="btn btn-danger" style="padding: 0.3rem 0.8rem; font-size: 0.8rem;">Delete</button>
                                        </form>
                                    <?php else: ?>
                                        <button disabled class="btn" style="padding: 0.3rem 0.8rem; font-size: 0.8rem; background: #ccc; cursor: not-allowed;" title="Cannot delete your own account">Delete</button>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </main>
    </div>
    
    <script src="../js/script.js"></script>
</body>
</html>

<?php