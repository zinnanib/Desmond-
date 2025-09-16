<?php
// Database configuration
define('DB_HOST', 'localhost');
define('DB_USERNAME', 'root');
define('DB_PASSWORD', ''); // Empty is default for XAMPP
define('DB_NAME', 'guidance_counseling');

// Website configuration
define('BASE_URL', 'http://localhost/guidance-website/');
define('SITE_NAME', 'Mindful Guidance');
define('ADMIN_EMAIL', 'admin@mindfulguidance.com');

// Error reporting (disable in production)
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Create database connection
$conn = new mysqli(DB_HOST, DB_USERNAME, DB_PASSWORD, DB_NAME);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Critical security settings
$conn->set_charset("utf8mb4"); // Supports all Unicode chars including emojis
$conn->query("SET SESSION sql_mode = 'STRICT_TRANS_TABLES'"); // Strict SQL mode

// Secure session configuration
session_set_cookie_params([
    'lifetime' => 86400, // 1 day
    'path' => '/',
    'domain' => $_SERVER['HTTP_HOST'],
    'secure' => isset($_SERVER['HTTPS']), // Auto-enable if HTTPS
    'httponly' => true, // Prevent JavaScript access
    'samesite' => 'Strict' // CSRF protection
]);

// Start session
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Regenerate session ID to prevent fixation
if (empty($_SESSION['initiated'])) {
    session_regenerate_id();
    $_SESSION['initiated'] = true;
}

// Include functions
require_once 'functions.php';