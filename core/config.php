<?php
/**
 * Configuration File
 * Central configuration untuk seluruh aplikasi
 */

// Site Configuration
define('SITE_NAME', 'Cyber Security Portfolio');
define('SITE_TITLE', 'Cyber Security Specialist | Penetration Tester | Security Consultant');
define('SITE_DESCRIPTION', 'Professional Cyber Security Specialist specializing in Penetration Testing, Network Security, Exploit Development, and Digital Forensics');
define('SITE_AUTHOR', 'Your Name');
// Auto-detect site URL
$protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
$host = $_SERVER['HTTP_HOST'] ?? 'localhost';
$path = dirname($_SERVER['SCRIPT_NAME']);
define('SITE_URL', $protocol . '://' . $host . ($path !== '/' ? $path : ''));

// Path Configuration
define('BASE_PATH', __DIR__ . '/../');
define('CORE_PATH', BASE_PATH . 'core/');
define('LAYOUTS_PATH', BASE_PATH . 'layouts/');
define('COMPONENTS_PATH', BASE_PATH . 'components/');
define('PAGES_PATH', BASE_PATH . 'pages/');
define('ASSETS_PATH', BASE_PATH . 'assets/');
define('STATIC_PATH', BASE_PATH . 'static/');

// Email Configuration (untuk contact form)
define('CONTACT_EMAIL', 'your-email@example.com');
define('CONTACT_NAME', 'Portfolio Contact Form');

// Security Configuration
define('CSRF_TOKEN_NAME', 'csrf_token');
define('SESSION_LIFETIME', 3600); // 1 hour

// Timezone
date_default_timezone_set('Asia/Jakarta');

// Error Reporting (set ke 0 untuk production)
error_reporting(E_ALL);
ini_set('display_errors', 1);
