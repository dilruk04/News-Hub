<?php
// search.php - Search Results Page
$page_title = "Search Results";
include_once 'includes/header.php';

$search_query = $_GET['q'] ?? '';
$articles = [];

if (!empty($search_query)) {
    $stmt = $pdo->prepare("
        SELECT a.*, c.name as category_name, u.username as author 
        FROM articles a 
        LEFT JOIN categories c ON a.category_id = c.id 
        LEFT JOIN users u ON a.author_id = u.id 
        WHERE (a.title LIKE ? OR a.content LIKE ?) AND a.status = 'published' 
        ORDER BY a.created_at DESC
    ");
    $search_term = '%' . $search_query . '%';
    $stmt->execute([$search_term, $search_term]);
    $articles = $stmt->fetchAll(PDO::FETCH_ASSOC);
}
?>

<main>
    <div class="container">
        <div class="search-header" style="text-align: center; margin: 2rem 0;">
            <h1>Search Results</h1>
            <?php if (!empty($search_query)): ?>
                <p style="font-size: 1.1rem; color: #666;">
                    Results for: "<strong><?php echo htmlspecialchars($search_query); ?></strong>"
                    (<?php echo count($articles); ?> articles found)
                </p>
            <?php endif; ?>
            
            <form method="GET" style="max-width: 500px; margin: 2rem auto;">
                <div style="display: flex; gap: 0.5rem;">
                    <input type="text" name="q" value="<?php echo htmlspecialchars($search_query); ?>" 
                           placeholder="Search articles..." class="form-control" style="flex: 1;">
                    <button type="submit" class="btn">Search</button>
                </div>
            </form>
        </div>

        <?php if (empty($search_query)): ?>
            <div style="text-align: center; padding: 4rem 0;">
                <h2>Enter a search term to find articles</h2>
                <p>Use the search box above to look for specific topics, keywords, or authors.</p>
            </div>
        <?php elseif (empty($articles)): ?>
            <div style="text-align: center; padding: 4rem 0;">
                <h2>No articles found</h2>
                <p>Try different keywords or browse our <a href="index.php">latest articles</a>.</p>
            </div>
        <?php else: ?>
            <div class="articles-grid">
                <?php foreach ($articles as $article): ?>
                    <article class="article-card">
                        <?php if ($article['featured_image']): ?>
                            <img src="<?php echo UPLOAD_PATH . $article['featured_image']; ?>" alt="<?php echo htmlspecialchars($article['title']); ?>" class="article-image">
                        <?php endif; ?>
                        <div class="article-content">
                            <?php if ($article['category_name']): ?>
                                <span class="article-category"><?php echo htmlspecialchars($article['category_name']); ?></span>
                            <?php endif; ?>
                            <h3 class="article-title">
                                <a href="article.php?slug=<?php echo $article['slug']; ?>" style="text-decoration: none; color: inherit;">
                                    <?php echo htmlspecialchars($article['title']); ?>
                                </a>
                            </h3>
                            <p class="article-excerpt"><?php echo htmlspecialchars(substr($article['excerpt'] ?: $article['content'], 0, 120)) . '...'; ?></p>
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
    </div>
</main>

<?php include_once 'includes/footer.php'; ?>