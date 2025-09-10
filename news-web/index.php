<?php
// index.php - Homepage
$page_title = "Latest News";

// Include database configuration and functions
require_once 'includes/config.php';
require_once 'includes/functions.php';

// Site configuration (if not defined in config.php)
if (!defined('SITE_NAME')) {
    define('SITE_NAME', 'NewsHub');
}
if (!defined('UPLOAD_PATH')) {
    define('UPLOAD_PATH', 'images/uploads/');
}

// Check database connection
if (!isset($pdo)) {
    die("Database connection not established. Please check your configuration.");
}

// Fetch articles using functions from functions.php
$latest_articles = getLatestArticles($pdo, 12);
$featured_articles = getFeaturedArticles($pdo, 3);

// Include header after variables are set
include_once 'includes/header.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Welcome to <?php echo htmlspecialchars(SITE_NAME); ?>, your trusted source for the latest news and updates from around the world.">
    <title><?php echo htmlspecialchars($page_title . ' - ' . SITE_NAME); ?></title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Inter', sans-serif;
            line-height: 1.6;
            color: #333;
            background: #f5f7fa;
            margin: 0;
        }

        .container {
            max-width: 1400px;
            margin: 0 auto;
            padding: 0 1.5rem;
        }

        /* Hero */
        .hero-section {
            background: linear-gradient(135deg, #6366f1, #4f46e5);
            padding: 5rem 2rem;
            text-align: center;
            color: white;
        }
        .hero-section h1 {
            font-size: 3rem;
            margin-bottom: 1rem;
        }
        .hero-section p {
            font-size: 1.3rem;
            margin-bottom: 2rem;
        }
        .btn-primary {
            background: white;
            color: #1f2a44;
            padding: 1rem 2rem;
            border-radius: 50px;
            text-decoration: none;
            font-weight: 600;
        }

        /* Sections */
        .featured-section,
        .latest-section {
            padding: 3rem 0;
        }
        .featured-section h2,
        .latest-section h2 {
            font-size: 2rem;
            font-weight: 700;
            color: #1f2a44;
            text-align: center;
            margin-bottom: 2rem;
        }

        /* Cards */
        .articles-grid {
            display: grid;
            gap: 1.5rem;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
        }
        .article-card {
            background: #fff;
            border-radius: 12px;
            padding: 1.5rem;
            box-shadow: 0 6px 15px rgba(0, 0, 0, 0.08);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        .article-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.12);
        }
        .article-category {
            background: #6366f1;
            color: #fff;
            padding: 0.3rem 0.8rem;
            border-radius: 20px;
            font-size: 0.85rem;
            display: inline-block;
            margin-bottom: 1rem;
        }
        .article-title {
            font-size: 1.4rem;
            font-weight: 600;
            color: #1f2a44;
            margin-bottom: 0.8rem;
        }
        .article-title a {
            color: inherit;
            text-decoration: none;
        }
        .article-title a:hover {
            color: #6366f1;
        }
        .article-excerpt {
            font-size: 0.95rem;
            color: #6b7280;
            margin-bottom: 1rem;
        }
        .article-meta {
            font-size: 0.85rem;
            color: #6b7280;
            display: flex;
            justify-content: space-between;
        }
        .article-meta i {
            margin-right: 0.3rem;
        }

        .load-more {
            text-align: center;
            margin-top: 2rem;
        }
        .btn-secondary {
            border: 2px solid #6366f1;
            background: transparent;
            color: #6366f1;
            padding: 0.8rem 2rem;
            border-radius: 50px;
            text-decoration: none;
            font-weight: 600;
        }
        .btn-secondary:hover {
            background: #6366f1;
            color: white;
        }
    </style>
</head>
<body>
    <?php include_once 'includes/header.php'; ?>

    <main>
        <!-- Hero -->
        <section class="hero-section">
            <div class="container">
                <h1>Welcome to <?php echo htmlspecialchars(SITE_NAME); ?></h1>
                <p>Your trusted source for the latest news and updates from around the world</p>
                <a href="categories.php" class="btn-primary">Explore News</a>
            </div>
        </section>

        <div class="container">
            <!-- Featured Articles -->
            <?php if (!empty($featured_articles)): ?>
            <section class="featured-section">
                <h2>Featured Stories</h2>
                <div class="articles-grid">
                    <?php foreach ($featured_articles as $article): ?>
                        <article class="article-card">
                            <span class="article-category">
                                <?php echo htmlspecialchars($article['category_name'] ?: 'Uncategorized'); ?>
                            </span>
                            <h3 class="article-title">
                                <a href="article.php?slug=<?php echo urlencode($article['slug']); ?>">
                                    <?php echo htmlspecialchars($article['title']); ?>
                                </a>
                            </h3>
                            <p class="article-excerpt">
                                <?php 
                                $excerpt = $article['excerpt'] ?: $article['content'];
                                echo htmlspecialchars(substr(strip_tags($excerpt), 0, 120)) . '...'; 
                                ?>
                            </p>
                            <div class="article-meta">
                                <span><i class="fas fa-calendar"></i> 
                                    <?php echo date('M j, Y', strtotime($article['created_at'])); ?>
                                </span>
                                <span><i class="fas fa-eye"></i> 
                                    <?php echo number_format($article['views']); ?> views
                                </span>
                            </div>
                        </article>
                    <?php endforeach; ?>
                </div>
            </section>
            <?php endif; ?>

            <!-- Latest Articles -->
            <section class="latest-section">
                <h2>Latest News</h2>
                <?php if (!empty($latest_articles)): ?>
                <div class="articles-grid">
                    <?php foreach ($latest_articles as $article): ?>
                        <article class="article-card">
                            <span class="article-category">
                                <?php echo htmlspecialchars($article['category_name'] ?: 'Uncategorized'); ?>
                            </span>
                            <h3 class="article-title">
                                <a href="article.php?slug=<?php echo urlencode($article['slug']); ?>">
                                    <?php echo htmlspecialchars($article['title']); ?>
                                </a>
                            </h3>
                            <p class="article-excerpt">
                                <?php 
                                $excerpt = $article['excerpt'] ?: $article['content'];
                                echo htmlspecialchars(substr(strip_tags($excerpt), 0, 100)) . '...'; 
                                ?>
                            </p>
                            <div class="article-meta">
                                <span><i class="fas fa-user"></i> 
                                    <?php echo htmlspecialchars($article['author'] ?: 'Unknown'); ?>
                                </span>
                                <span><i class="fas fa-calendar"></i> 
                                    <?php echo date('M j, Y', strtotime($article['created_at'])); ?>
                                </span>
                            </div>
                        </article>
                    <?php endforeach; ?>
                </div>
                <div class="load-more">
                    <a href="#" class="btn-secondary">Load More</a>
                </div>
                <?php else: ?>
                <div class="no-articles">
                    <p>No articles available at the moment. Please check back later!</p>
                </div>
                <?php endif; ?>
            </section>
        </div>
    </main>

    <?php include_once 'includes/footer.php'; ?>
    <script src="js/script.js"></script>
</body>
</html>
