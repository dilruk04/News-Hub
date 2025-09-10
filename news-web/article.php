<?php
// article.php - Individual Article Page
include_once 'includes/header.php';

$slug = $_GET['slug'] ?? '';
if (empty($slug)) {
    header('Location: index.php');
    exit;
}

// Get article with category and author info
$stmt = $pdo->prepare("
    SELECT a.*, c.name as category_name, c.slug as category_slug, u.username as author 
    FROM articles a 
    LEFT JOIN categories c ON a.category_id = c.id 
    LEFT JOIN users u ON a.author_id = u.id 
    WHERE a.slug = ? AND a.status = 'published'
");
$stmt->execute([$slug]);
$article = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$article) {
    header('Location: index.php');
    exit;
}

// Increment view count
incrementViews($pdo, $article['id']);

$page_title = $article['title'];

// Get related articles
$stmt = $pdo->prepare("
    SELECT a.*, c.name as category_name 
    FROM articles a 
    LEFT JOIN categories c ON a.category_id = c.id 
    WHERE a.category_id = ? AND a.id != ? AND a.status = 'published' 
    ORDER BY a.created_at DESC 
    LIMIT 3
");
$stmt->execute([$article['category_id'], $article['id']]);
$related_articles = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<style>
/* ===== Article Page Styles ===== */
.container {
    max-width: 1100px;
    margin: 0 auto;
    padding: 2rem;
    font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif;
}

.article-full {
    max-width: 800px;
    margin: 2rem auto;
    background: #fff;
    padding: 2rem;
    border-radius: 12px;
    box-shadow: 0 3px 15px rgba(0, 0, 0, 0.08);
}

.article-header {
    margin-bottom: 2rem;
}

.article-category {
    display: inline-block;
    font-size: 0.85rem;
    font-weight: bold;
    color: #0073e6;
    background: #e6f2ff;
    padding: 0.3rem 0.7rem;
    border-radius: 5px;
    text-decoration: none;
}

.article-header h1 {
    font-size: 2.5rem;
    margin: 1rem 0;
    line-height: 1.3;
    color: #222;
}

.article-meta {
    padding: 1rem 0;
    border-bottom: 2px solid #eee;
    color: #555;
    font-size: 0.9rem;
}
.article-meta span {
    margin-right: 1.5rem;
}

.article-image-container {
    margin: 2rem 0;
}
.article-image-container img {
    width: 100%;
    height: auto;
    border-radius: 10px;
}

.article-content {
    font-size: 1.1rem;
    line-height: 1.8;
    color: #333;
}

.article-footer {
    margin-top: 3rem;
    padding-top: 2rem;
    border-top: 2px solid #eee;
}
.article-footer .btn {
    background: #0073e6;
    color: #fff;
    border-radius: 6px;
    padding: 0.6rem 1.2rem;
    font-size: 0.9rem;
    text-decoration: none;
    transition: background 0.3s ease;
}
.article-footer .btn:hover {
    background: #005bb5;
}
.share-buttons a {
    background: #444;
    color: #fff;
    margin-left: 0.5rem;
    padding: 0.5rem 1rem;
    font-size: 0.9rem;
    border-radius: 6px;
    text-decoration: none;
    transition: opacity 0.3s ease;
}
.share-buttons a:hover {
    opacity: 0.85;
}
.share-buttons .fab {
    margin-right: 0.3rem;
}

/* ===== Related Articles Section ===== */
.related-articles {
    margin-top: 4rem;
}
.related-articles h2 {
    font-size: 1.5rem;
    margin-bottom: 1.5rem;
    border-left: 5px solid #0073e6;
    padding-left: 0.8rem;
    color: #222;
}
.articles-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 1.5rem;
}
.article-card {
    background: #fff;
    border-radius: 10px;
    overflow: hidden;
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
    transition: transform 0.3s ease;
}
.article-card:hover {
    transform: translateY(-5px);
}
.article-card img {
    width: 100%;
    height: 160px;
    object-fit: cover;
}
.article-card .article-content {
    padding: 1rem;
}
.article-card .article-category {
    font-size: 0.75rem;
    margin-bottom: 0.5rem;
}
.article-card .article-title {
    font-size: 1.1rem;
    margin: 0.5rem 0;
}
.article-card .article-title a {
    color: #222;
    text-decoration: none;
}
.article-card .article-title a:hover {
    color: #0073e6;
}
.article-card .article-excerpt {
    font-size: 0.9rem;
    color: #555;
}
</style>

<main>
    <div class="container">
        <article class="article-full">
            <div class="article-header">
                <?php if ($article['category_name']): ?>
                    <a href="category.php?slug=<?php echo $article['category_slug']; ?>" class="article-category">
                        <?php echo htmlspecialchars($article['category_name']); ?>
                    </a>
                <?php endif; ?>
                
                <h1><?php echo htmlspecialchars($article['title']); ?></h1>
                
                <div class="article-meta">
                    <span><i class="fas fa-user"></i> By <?php echo htmlspecialchars($article['author']); ?></span>
                    <span><i class="fas fa-calendar"></i> <?php echo date('F j, Y', strtotime($article['created_at'])); ?></span>
                    <span><i class="fas fa-eye"></i> <?php echo $article['views'] + 1; ?> views</span>
                    <?php if ($article['updated_at'] != $article['created_at']): ?>
                        <span><i class="fas fa-edit"></i> Updated <?php echo date('M j, Y', strtotime($article['updated_at'])); ?></span>
                    <?php endif; ?>
                </div>
            </div>
            
            <?php if ($article['featured_image']): ?>
                <div class="article-image-container">
                    <img src="<?php echo UPLOAD_PATH . $article['featured_image']; ?>" 
                         alt="<?php echo htmlspecialchars($article['title']); ?>">
                </div>
            <?php endif; ?>
            
            <div class="article-content">
                <?php echo nl2br(htmlspecialchars($article['content'])); ?>
            </div>
            
            <div class="article-footer">
                <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 1rem;">
                    <div class="share-buttons">
                        <strong>Share this article:</strong>
                        <a href="https://twitter.com/intent/tweet?text=<?php echo urlencode($article['title']); ?>&url=<?php echo urlencode(SITE_URL . '/article.php?slug=' . $article['slug']); ?>" target="_blank">
                            <i class="fab fa-twitter"></i> Twitter
                        </a>
                        <a href="https://www.facebook.com/sharer/sharer.php?u=<?php echo urlencode(SITE_URL . '/article.php?slug=' . $article['slug']); ?>" target="_blank" style="background:#1877f2;">
                            <i class="fab fa-facebook"></i> Facebook
                        </a>
                    </div>
                    <a href="<?php echo $article['category_slug'] ? 'category.php?slug=' . $article['category_slug'] : 'index.php'; ?>" class="btn">
                        ← Back to <?php echo $article['category_name'] ?: 'Home'; ?>
                    </a>
                </div>
            </div>
        </article>
        
        <?php if (!empty($related_articles)): ?>
            <section class="related-articles">
                <h2>Related Articles</h2>
                <div class="articles-grid">
                    <?php foreach ($related_articles as $related): ?>
                        <article class="article-card">
                            <?php if ($related['featured_image']): ?>
                                <img src="<?php echo UPLOAD_PATH . $related['featured_image']; ?>" alt="<?php echo htmlspecialchars($related['title']); ?>">
                            <?php endif; ?>
                            <div class="article-content">
                                <span class="article-category"><?php echo htmlspecialchars($related['category_name']); ?></span>
                                <h3 class="article-title">
                                    <a href="article.php?slug=<?php echo $related['slug']; ?>">
                                        <?php echo htmlspecialchars($related['title']); ?>
                                    </a>
                                </h3>
                                <p class="article-excerpt">
                                    <?php echo htmlspecialchars(substr($related['excerpt'] ?: $related['content'], 0, 100)) . '...'; ?>
                                </p>
                            </div>
                        </article>
                    <?php endforeach; ?>
                </div>
            </section>
        <?php endif; ?>
    </div>
</main>

<?php include_once 'includes/footer.php'; ?>
