<?php
// includes/functions.php - Common functions

// Sanitize input to prevent XSS
function sanitize($data) {
    return htmlspecialchars(strip_tags(trim($data)), ENT_QUOTES, 'UTF-8');
}

// Generate URL-friendly slug
function generateSlug($string) {
    return strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $string), '-'));
}

// Fetch all categories
function getCategories($pdo) {
    try {
        $stmt = $pdo->query("SELECT * FROM categories ORDER BY name");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        error_log("Error fetching categories: " . $e->getMessage());
        return [];
    }
}

// Fetch latest published articles
function getLatestArticles($pdo, $limit = 10) {
    try {
        $stmt = $pdo->prepare("
            SELECT a.id, a.title, a.slug, a.content, a.excerpt, a.featured_image, 
                   a.created_at, a.views, c.name AS category_name, u.username AS author
            FROM articles a 
            LEFT JOIN categories c ON a.category_id = c.id 
            LEFT JOIN users u ON a.author_id = u.id 
            WHERE a.status = 'published' 
            ORDER BY a.created_at DESC 
            LIMIT :limit
        ");
        $stmt->bindValue(':limit', (int)$limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        error_log("Error fetching latest articles: " . $e->getMessage());
        return [];
    }
}

// Fetch featured articles
function getFeaturedArticles($pdo, $limit = 5) {
    try {
        $stmt = $pdo->prepare("
            SELECT a.id, a.title, a.slug, a.content, a.excerpt, a.featured_image, 
                   a.created_at, a.views, c.name AS category_name, u.username AS author
            FROM articles a 
            LEFT JOIN categories c ON a.category_id = c.id 
            LEFT JOIN users u ON a.author_id = u.id
            WHERE a.status = 'published' AND a.featured_image IS NOT NULL AND a.featured_image != ''
            ORDER BY a.views DESC, a.created_at DESC 
            LIMIT :limit
        ");
        $stmt->bindValue(':limit', (int)$limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        error_log("Error fetching featured articles: " . $e->getMessage());
        return [];
    }
}

// Fetch article by slug
function getArticleBySlug($pdo, $slug) {
    try {
        $stmt = $pdo->prepare("
            SELECT a.*, c.name AS category_name, u.username AS author
            FROM articles a 
            LEFT JOIN categories c ON a.category_id = c.id 
            LEFT JOIN users u ON a.author_id = u.id 
            WHERE a.slug = ? AND a.status = 'published'
        ");
        $stmt->execute([$slug]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        error_log("Error fetching article by slug: " . $e->getMessage());
        return false;
    }
}

// Fetch articles by category
function getArticlesByCategory($pdo, $category_id, $limit = 10, $offset = 0) {
    try {
        $stmt = $pdo->prepare("
            SELECT a.*, c.name AS category_name, u.username AS author
            FROM articles a 
            LEFT JOIN categories c ON a.category_id = c.id 
            LEFT JOIN users u ON a.author_id = u.id 
            WHERE a.category_id = ? AND a.status = 'published' 
            ORDER BY a.created_at DESC 
            LIMIT ? OFFSET ?
        ");
        $stmt->execute([(int)$category_id, (int)$limit, (int)$offset]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        error_log("Error fetching articles by category: " . $e->getMessage());
        return [];
    }
}

// Search articles
function searchArticles($pdo, $query, $limit = 10) {
    try {
        $search = "%{$query}%";
        $stmt = $pdo->prepare("
            SELECT a.*, c.name AS category_name, u.username AS author
            FROM articles a 
            LEFT JOIN categories c ON a.category_id = c.id 
            LEFT JOIN users u ON a.author_id = u.id 
            WHERE (a.title LIKE ? OR a.content LIKE ? OR a.excerpt LIKE ?) 
            AND a.status = 'published' 
            ORDER BY a.created_at DESC 
            LIMIT ?
        ");
        $stmt->execute([$search, $search, $search, (int)$limit]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        error_log("Error searching articles: " . $e->getMessage());
        return [];
    }
}

// Increment article views
function incrementViews($pdo, $article_id) {
    try {
        $stmt = $pdo->prepare("UPDATE articles SET views = views + 1 WHERE id = ?");
        $stmt->execute([(int)$article_id]);
        return true;
    } catch (PDOException $e) {
        error_log("Error incrementing views: " . $e->getMessage());
        return false;
    }
}

// Check if user is logged in
function isLoggedIn() {
    return isset($_SESSION['user_id']) && !empty($_SESSION['user_id']);
}

// Require login for protected pages
function requireLogin($redirect = 'login.php') {
    if (!isLoggedIn()) {
        header("Location: $redirect");
        exit;
    }
}

// Fetch current user
function getCurrentUser($pdo) {
    if (!isLoggedIn()) {
        return null;
    }
    
    try {
        $stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
        $stmt->execute([(int)$_SESSION['user_id']]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        error_log("Error fetching current user: " . $e->getMessage());
        return null;
    }
}

// Check if user is admin
function isAdmin() {
    if (!isLoggedIn()) {
        return false;
    }
    
    $user = getCurrentUser($GLOBALS['pdo']);
    return $user && $user['role'] === 'admin';
}

// Format date
function formatDate($date, $format = 'M j, Y') {
    return date($format, strtotime($date));
}

// Truncate text
function truncateText($text, $length = 150) {
    $text = strip_tags($text);
    if (strlen($text) <= $length) {
        return $text;
    }
    return substr($text, 0, $length) . '...';
}

// Fetch popular articles
function getPopularArticles($pdo, $limit = 5) {
    try {
        $stmt = $pdo->prepare("
            SELECT a.*, c.name AS category_name
            FROM articles a 
            LEFT JOIN categories c ON a.category_id = c.id 
            WHERE a.status = 'published' 
            ORDER BY a.views DESC, a.created_at DESC 
            LIMIT ?
        ");
        $stmt->execute([(int)$limit]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        error_log("Error fetching popular articles: " . $e->getMessage());
        return [];
    }
}

// Fetch recent articles
function getRecentArticles($pdo, $limit = 5) {
    try {
        $stmt = $pdo->prepare("
            SELECT a.*, c.name AS category_name
            FROM articles a 
            LEFT JOIN categories c ON a.category_id = c.id 
            WHERE a.status = 'published' 
            ORDER BY a.created_at DESC 
            LIMIT ?
        ");
        $stmt->execute([(int)$limit]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        error_log("Error fetching recent articles: " . $e->getMessage());
        return [];
    }
}
?>