<?php
/**
 * Cyber Security Portfolio - Main Entry Point
 * Single file routing system without framework
 * 
 * This file handles all routing and page rendering
 * Uses GET parameter 'page' to determine which page to display
 */

// Start session for CSRF protection
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Load core files
require_once __DIR__ . '/core/config.php';
require_once __DIR__ . '/core/router.php';
require_once __DIR__ . '/core/utils.php';

// Initialize router
$router = new Router();
$GLOBALS['router'] = $router;

// Get current page info
$currentPage = $router->getCurrentPage();
$pageTitle = $router->getPageTitle();
$pageDescription = $router->getPageDescription();
$pageFile = $router->getPageFile();

// Check if page file exists
if (!file_exists($pageFile)) {
    // Redirect to home if page not found
    header('Location: ' . $router->url('home'));
    exit;
}

// Start output buffering
ob_start();

// Include page content
include $pageFile;

// Get page content
$pageContent = ob_get_clean();

// Include header layout
includeLayout('header', [
    'pageTitle' => $pageTitle,
    'pageDescription' => $pageDescription,
    'currentPage' => $currentPage
]);

// Output page content
echo $pageContent;

// Include footer layout
includeLayout('footer');
?>
