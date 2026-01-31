<?php
function isLoggedIn()
{
    return isset($_SESSION['user_id']);
}

function isAdmin()
{
    return isLoggedIn() && $_SESSION['role'] === 'admin';
}

function isRestaurantOwner()
{
    return isLoggedIn() && $_SESSION['role'] === 'restaurant_owner';
}

function isCustomer()
{
    return isLoggedIn() && $_SESSION['role'] === 'customer';
}

function isDeliveryPartner()
{
    return isLoggedIn() && $_SESSION['role'] === 'delivery_partner';
}


function sanitize($input)
{
    return htmlspecialchars(trim($input));
}

// Basic routing helper
function url($path = '')
{
    // If using clean URLs (with .htaccess or router script), we'd return /path
    // But for compatibility with simple php -S index.php, we use query params
    // UNLESS the user runs the specific router. 
    // Let's assume we want to stick to ?page= for now to be safe and robust, 
    // OR try to detect if rewriting is active.

    // Simple robust query param approach:
    $base = get_base_url();
    if ($path === '')
        return $base;
    if ($path === 'home')
        return $base;

    return $base . "/?page=" . $path;
}

// Asset helper for css/js/images
function asset($path)
{
    $base = get_base_url();
    // Assets are direct files
    return $base . '/' . ltrim($path, '/');
}

function get_base_url()
{
    // Dynamically determine base URL
    $protocol = isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http";
    $host = $_SERVER['HTTP_HOST'];
    $script = $_SERVER['SCRIPT_NAME'];
    $dir = dirname($script);

    // If running at root, dir is / (or \ on windows sometimes)
    if ($dir === '/' || $dir === '\\') {
        return '';
    }

    return rtrim($dir, '/\\');
}

// Redirect helper updated for our routing
function redirect($path)
{
    // If path starts with http, leave it
    if (strpos($path, 'http') === 0) {
        header("Location: $path");
        exit();
    }

    // Internal redirect using url() logic if it doesn't look like a file path
    // If it contains .php, assume legacy direct link (or fix it)
    // We should migrate calls to use abstract names 'customer/orders'

    // Check if it's a relative path like ../foo.php - we need to fix these in the files
    // But for now, let's just use url() if it doesn't have .php or extension

    if (strpos($path, '.php') === false && strpos($path, '?') === false) {
        $url = url($path);
    } else {
        // Fallback or explicit path
        // If it refers to internal pages via .php, we might want to rewrite it?
        // Let's assume the passed path is what we want if it has extension
        $url = $path;
    }

    header("Location: $url");
    exit();
}
