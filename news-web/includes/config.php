<?php
// includes/config.php - Database and site configuration

// Start output buffering to prevent "headers already sent" errors
ob_start();

// Database configuration
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', ''); // TODO: Set a secure password for production
define('DB_NAME', 'news_website');

// Site configuration
define('SITE_NAME', 'NewsHub');
define('SITE_URL', 'http://localhost/news-web');
define('UPLOAD_PATH', 'images/uploads/');

// Error reporting (disable in production)
if (defined('ENVIRONMENT') && ENVIRONMENT === 'production') {
    error_reporting(0);
    ini_set('display_errors', 0);
} else {
    error_reporting(E_ALL);
    ini_set('display_errors', 1);
}

// Create database connection with error handling
try {
    $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4";
    $options = [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ];
    $pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
} catch (PDOException $e) {
    // Log the error
    error_log("Database connection failed: " . $e->getMessage());
    
    // Show user-friendly error message (less detailed in production)
    $error_message = (defined('ENVIRONMENT') && ENVIRONMENT === 'production')
        ? "Unable to connect to the database. Please try again later."
        : "Database connection failed: " . $e->getMessage();
    
    die("
    <div style='font-family: Arial, sans-serif; max-width: 600px; margin: 50px auto; padding: 20px; border: 1px solid #ddd; border-radius: 8px;'>
        <h2 style='color: #d32f2f;'>Database Connection Error</h2>
        <p>$error_message</p>
        <p>Please check the following:</p>
        <ul>
            <li>Database server is running</li>
            <li>Database name 'news_website' exists</li>
            <li>Username and password are correct</li>
            <li>Database host is accessible</li>
        </ul>
    </div>
    ");
}

// Start session with secure settings
if (session_status() === PHP_SESSION_NONE) {
    ini_set('session.cookie_httponly', 1); // Prevent JavaScript access to session cookies
    ini_set('session.cookie_secure', (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on')); // Secure cookies over HTTPS
    ini_set('session.gc_maxlifetime', 1800); // Session timeout after 30 minutes
    session_start();
    
    // Regenerate session ID on login to prevent session fixation
    if (!isset($_SESSION['initiated'])) {
        session_regenerate_id(true);
        $_SESSION['initiated'] = true;
    }
}

// Generate CSRF token if not set
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}
?>