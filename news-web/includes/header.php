<?php
// header.php - Site Header
include_once 'includes/config.php';
include_once 'includes/functions.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="<?php echo htmlspecialchars(SITE_NAME); ?> - Your trusted source for the latest news and updates.">
    <title><?php echo isset($page_title) ? htmlspecialchars($page_title . ' - ' . SITE_NAME) : htmlspecialchars(SITE_NAME); ?></title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        /* Header */
        header {
            position: sticky;
            top: 0;
            z-index: 1000;
            background: linear-gradient(135deg, #2a2d3e 0%, #1f2235 100%);
            color: #fff;
            padding: 1.5rem 0;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.2);
        }

        header::after {
            content: '';
            position: absolute;
            bottom: -20px;
            left: 0;
            right: 0;
            height: 20px;
            background: linear-gradient(135deg, #2a2d3e 0%, #1f2235 100%);
            border-bottom-left-radius: 30px;
            border-bottom-right-radius: 30px;
            z-index: -1;
        }

        .container {
            max-width: 1400px;
            margin: 0 auto;
            padding: 0 1.5rem;
        }

        .header-content {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        /* Logo */
        .logo h1 {
            font-size: 2.2rem;
            font-weight: 800;
            letter-spacing: 0.5px;
            margin: 0;
        }

        .logo a {
            color: #fff;
            text-decoration: none;
            transition: color 0.3s ease, transform 0.3s ease;
        }

        .logo a:hover {
            color: #e0e7ff;
            transform: scale(1.05);
        }

        .logo a:focus {
            outline: none;
            color: #e0e7ff;
            box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.3);
        }

        /* Navigation */
        nav ul {
            display: flex;
            list-style: none;
            gap: 2rem;
        }

        nav a {
            color: #c0c6e0;
            text-decoration: none;
            font-size: 1rem;
            font-weight: 500;
            padding: 0.5rem 1rem;
            transition: all 0.3s ease;
            border-radius: 8px;
        }

        nav a:hover {
            color: #fff;
            background: rgba(99, 102, 241, 0.2);
            transform: translateY(-2px);
        }

        nav a.active {
            color: #fff;
            background: #6366f1;
            font-weight: 600;
        }

        nav a:focus {
            outline: none;
            box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.3);
        }

        /* Hamburger Menu */
        .hamburger {
            display: none;
            background: none;
            border: none;
            color: #fff;
            font-size: 1.8rem;
            cursor: pointer;
            padding: 0.5rem;
            transition: color 0.3s ease;
        }

        .hamburger:hover {
            color: #6366f1;
        }

        .hamburger:focus {
            outline: none;
            color: #6366f1;
            box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.3);
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .header-content {
                position: relative;
            }

            .hamburger {
                display: block;
            }

            nav {
                display: none;
                position: absolute;
                top: 100%;
                left: 0;
                right: 0;
                background: #1f2235;
                padding: 1rem;
                border-bottom-left-radius: 20px;
                border-bottom-right-radius: 20px;
                box-shadow: 0 4px 12px rgba(0, 0, 0, 0.2);
                z-index: 999;
            }

            nav.active {
                display: block;
            }

            nav ul {
                flex-direction: column;
                gap: 1rem;
            }

            nav a {
                display: block;
                padding: 0.8rem 1rem;
                font-size: 1.1rem;
            }
        }

        @media (max-width: 576px) {
            .logo h1 {
                font-size: 1.8rem;
            }

            nav a {
                font-size: 1rem;
            }
        }
    </style>
</head>
<body>
    <header>
        <div class="container">
            <div class="header-content">
                <div class="logo">
                    <h1><a href="index.php"><?php echo htmlspecialchars(SITE_NAME); ?></a></h1>
                </div>
                <button class="hamburger" aria-label="Toggle navigation">
                    <i class="fas fa-bars"></i>
                </button>
                <nav>
                    <ul>
                        <li><a href="index.php" class="<?php echo $page_title === 'Latest News' ? 'active' : ''; ?>">Home</a></li>
                        <li><a href="about.php" class="<?php echo $page_title === 'About Us' ? 'active' : ''; ?>">About</a></li>
                        <li><a href="contact.php" class="<?php echo $page_title === 'Contact Us' ? 'active' : ''; ?>">Contact</a></li>
                        <?php
                        $categories = getCategories($pdo);
                        foreach ($categories as $category):
                        ?>
                            <li><a href="category.php?slug=<?php echo urlencode($category['slug']); ?>" 
                                   class="<?php echo (isset($_GET['slug']) && $_GET['slug'] === $category['slug']) ? 'active' : ''; ?>">
                                   <?php echo htmlspecialchars($category['name']); ?>
                            </a></li>
                        <?php endforeach; ?>
                        <?php if (isset($_SESSION['user_id'])): ?>
                            <li><a href="admin/dashboard.php" class="<?php echo $page_title === 'Admin Dashboard' ? 'active' : ''; ?>">Admin</a></li>
                            <li><a href="admin/logout.php">Logout</a></li>
                        <?php else: ?>
                            <li><a href="admin/login.php">Login</a></li>
                        <?php endif; ?>
                    </ul>
                </nav>
            </div>
        </div>
    </header>
    <script>
        document.querySelector('.hamburger').addEventListener('click', function() {
            const nav = document.querySelector('nav');
            nav.classList.toggle('active');
            this.querySelector('i').classList.toggle('fa-bars');
            this.querySelector('i').classList.toggle('fa-times');
        });
    </script>
</body>
</html>