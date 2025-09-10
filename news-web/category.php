<?php
// category.php - Category Page
include_once 'includes/header.php';

$slug = $_GET['slug'] ?? '';
if (empty($slug)) {
    header('Location: index.php');
    exit;
}

// Get category info
$stmt = $pdo->prepare("SELECT * FROM categories WHERE slug = ?");
$stmt->execute([$slug]);
$category = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$category) {
    header('Location: index.php');
    exit;
}

$page_title = $category['name'] . ' News';

// Get articles for this category
$stmt = $pdo->prepare("
    SELECT a.*, u.username as author 
    FROM articles a 
    LEFT JOIN users u ON a.author_id = u.id 
    WHERE a.category_id = ? AND a.status = 'published' 
    ORDER BY a.created_at DESC
");
$stmt->execute([$category['id']]);
$articles = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Explore the latest <?php echo htmlspecialchars($category['name']); ?> news on <?php echo htmlspecialchars(SITE_NAME); ?>.">
    <title><?php echo htmlspecialchars($page_title . ' - ' . SITE_NAME); ?></title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            line-height: 1.6;
            color: #333;
            background: #f5f7fa;
        }

        .container {
            max-width: 1400px;
            margin: 0 auto;
            padding: 0 1.5rem;
        }

        /* Banner Section */
        .banner-section {
            position: relative;
            min-height: 250px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(135deg, rgba(99, 102, 241, 0.95) 0%, rgba(79, 70, 229, 0.95) 100%);
            text-align: center;
            padding: 2rem 0;
        }

        .banner-section .category-header {
            max-width: 800px;
        }

        .banner-section h1 {
            font-size: 2.8rem;
            font-weight: 800;
            color: #fff;
            text-shadow: 0 2px 6px rgba(0, 0, 0, 0.3);
            margin-bottom: 1rem;
            animation: fadeInUp 0.8s ease-out;
        }

        .banner-section p {
            font-size: 1.1rem;
            color: #e0e7ff;
            max-width: 600px;
            margin: 0 auto;
        }

        /* Articles Grid */
        .articles-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 2rem;
            padding: 3rem 0;
        }

        .article-card {
            background: #fff;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
            overflow: hidden;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .article-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 6px 20px rgba(0, 0, 0, 0.1);
        }

        .article-image {
            width: 100%;
            height: 200px;
            object-fit: cover;
            display: block;
        }

        .article-content {
            padding: 1.5rem;
        }

        .article-category {
            display: inline-block;
            font-size: 0.85rem;
            font-weight: 600;
            color: #6366f1;
            background: rgba(99, 102, 241, 0.1);
            padding: 0.25rem 0.75rem;
            border-radius: 12px;
            margin-bottom: 0.75rem;
        }

        .article-title {
            font-size: 1.3rem;
            font-weight: 600;
            color: #1f2a44;
            margin-bottom: 0.75rem;
        }

        .article-title a {
            color: inherit;
            text-decoration: none;
            transition: color 0.3s ease;
        }

        .article-title a:hover {
            color: #6366f1;
        }

        .article-title a:focus {
            outline: none;
            color: #6366f1;
            box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.3);
        }

        .article-excerpt {
            font-size: 0.95rem;
            color: #6b7280;
            margin-bottom: 1rem;
        }

        .article-meta {
            display: flex;
            flex-wrap: wrap;
            gap: 1rem;
            font-size: 0.85rem;
            color: #6b7280;
        }

        .article-meta i {
            margin-right: 0.3rem;
            color: #6366f1;
        }

        /* No Articles Section */
        .no-articles {
            text-align: center;
            padding: 4rem 0;
            max-width: 600px;
            margin: 0 auto;
        }

        .no-articles h2 {
            font-size: 1.8rem;
            font-weight: 600;
            color: #1f2a44;
            margin-bottom: 1rem;
        }

        .no-articles p {
            font-size: 1rem;
            color: #6b7280;
            margin-bottom: 1.5rem;
        }

        .no-articles .btn {
            display: inline-block;
            padding: 0.75rem 1.5rem;
            background: #6366f1;
            color: #fff;
            border-radius: 8px;
            text-decoration: none;
            font-size: 0.95rem;
            font-weight: 600;
            transition: background 0.3s ease, transform 0.3s ease, box-shadow 0.3s ease;
        }

        .no-articles .btn:hover {
            background: #4f46e5;
            transform: translateY(-2px);
            box-shadow: 0 6px 15px rgba(0, 0, 0, 0.2);
        }

        .no-articles .btn:focus {
            outline: none;
            box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.3);
        }

        /* Animations */
        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* Responsive Design */
        @media (max-width: 992px) {
            .banner-section h1 {
                font-size: 2.4rem;
            }

            .banner-section p {
                font-size: 1rem;
            }

            .articles-grid {
                grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            }
        }

        @media (max-width: 768px) {
            .banner-section {
                min-height: 200px;
            }

            .banner-section h1 {
                font-size: 2rem;
            }

            .banner-section p {
                font-size: 0.95rem;
            }

            .articles-grid {
                grid-template-columns: 1fr;
                padding: 2rem 0;
            }

            .article-card {
                max-width: 500px;
                margin: 0 auto;
            }
        }

        @media (max-width: 576px) {
            .banner-section h1 {
                font-size: 1.8rem;
            }

            .banner-section p {
                font-size: 0.9rem;
            }

            .article-title {
                font-size: 1.2rem;
            }

            .article-excerpt {
                font-size: 0.9rem;
            }

            .article-meta {
                font-size: 0.8rem;
            }

            .no-articles h2 {
                font-size: 1.5rem;
            }

            .no-articles p {
                font-size: 0.9rem;
            }

            .no-articles .btn {
                font-size: 0.9rem;
                padding: 0.6rem 1.2rem;
            }
        }
    </style>
</head>
<body>
    <?php include_once 'includes/header.php'; ?>

    <main>
        <section class="banner-section">
            <div class="container">
                <div class="category-header">
                    <h1><?php echo htmlspecialchars($category['name']); ?> News</h1>
                    <?php if ($category['description']): ?>
                        <p><?php echo htmlspecialchars($category['description']); ?></p>
                    <?php endif; ?>
                </div>
            </div>
        </section>

        <div class="container">
            <section class="page-content" aria-labelledby="category-heading">
                <?php if (empty($articles)): ?>
                    <div class="no-articles">
                        <h2>No articles found in this category yet.</h2>
                        <p>Check back later for updates!</p>
                        <a href="index.php" class="btn" aria-label="Back to homepage">Back to Home</a>
                    </div>
                <?php else: ?>
                    <div class="articles-grid">
                        <?php foreach ($articles as $article): ?>
                            <article class="article-card">
                                <?php if ($article['featured_image']): ?>
                                    <img src="<?php echo htmlspecialchars(UPLOAD_PATH . $article['featured_image']); ?>" 
                                         alt="<?php echo htmlspecialchars($article['title']); ?>" 
                                         class="article-image">
                                <?php endif; ?>
                                <div class="article-content">
                                    <span class="article-category"><?php echo htmlspecialchars($category['name']); ?></span>
                                    <h3 class="article-title">
                                        <a href="article.php?slug=<?php echo htmlspecialchars($article['slug']); ?>" 
                                           aria-label="Read <?php echo htmlspecialchars($article['title']); ?>">
                                            <?php echo htmlspecialchars($article['title']); ?>
                                        </a>
                                    </h3>
                                    <p class="article-excerpt">
                                        <?php echo htmlspecialchars(substr($article['excerpt'] ?: $article['content'], 0, 120)) . '...'; ?>
                                    </p>
                                    <div class="article-meta">
                                        <span><i class="fas fa-user"></i> <?php echo htmlspecialchars($article['author']); ?></span>
                                        <span><i class="fas fa-calendar"></i> <?php echo date('M j, Y', strtotime($article['created_at'])); ?></span>
                                        <span><i class="fas fa-eye"></i> <?php echo $article['views']; ?> views</span>
                                    </div>
                                </div>
                            </article>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </section>
        </div>
    </main>

    <?php include_once 'includes/footer.php'; ?>
</body>
</html>