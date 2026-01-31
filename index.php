<?php
// Main Controller / Router
session_start();

// Error reporting for dev (remove in prod)
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

require_once 'config/db.php';
require_once 'includes/functions.php';

// Get page from query string
$page = $_GET['page'] ?? 'home';

// Basic security / sanitization
// Allow alphanumeric, slashes, dashes, underscores
$page = preg_replace('/[^a-zA-Z0-9\/_\-]/', '', $page);

// Remove trailing slashes
$page = trim($page, '/');

// Default to home if empty after sanitization
if (empty($page)) {
    $page = 'home';
}

// Define the file path
$filePath = "pages/{$page}.php";

// Check if file exists
if (!file_exists($filePath)) {
    // Try checking if it's a directory -> index (optional)
    // For now, simple 404
    http_response_code(404);
    $filePath = 'pages/404.php'; // You might want to create this
    if (!file_exists($filePath)) {
        die("404 - Page not found.");
    }
}

// Buffer output to allow the included page to redirect or set headers
ob_start();

// Include the page logic
// IMPORTANT: The included page should NOT include header/footer anymore
// It should just contain the main content and logic
require $filePath;

// Get the content
$pageContent = ob_get_clean();

// Render the layout
include 'includes/header.php';
echo $pageContent;
include 'includes/footer.php';
?>