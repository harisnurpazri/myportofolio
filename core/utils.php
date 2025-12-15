<?php
/**
 * Utility Functions
 * Kumpulan fungsi helper yang digunakan di seluruh aplikasi
 */

/**
 * Sanitize input untuk mencegah XSS
 */
function sanitize($data) {
    if (is_array($data)) {
        return array_map('sanitize', $data);
    }
    return htmlspecialchars(strip_tags(trim($data)), ENT_QUOTES, 'UTF-8');
}

/**
 * Load JSON data dari static folder
 */
function loadJsonData($filename) {
    $filepath = STATIC_PATH . $filename;
    
    if (!file_exists($filepath)) {
        return [];
    }
    
    $content = file_get_contents($filepath);
    $data = json_decode($content, true);
    
    if (json_last_error() !== JSON_ERROR_NONE) {
        return [];
    }
    
    return $data;
}

/**
 * Generate CSRF Token
 */
function generateCsrfToken() {
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    
    if (!isset($_SESSION[CSRF_TOKEN_NAME])) {
        $_SESSION[CSRF_TOKEN_NAME] = bin2hex(random_bytes(32));
    }
    
    return $_SESSION[CSRF_TOKEN_NAME];
}

/**
 * Verify CSRF Token
 */
function verifyCsrfToken($token) {
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    
    return isset($_SESSION[CSRF_TOKEN_NAME]) && hash_equals($_SESSION[CSRF_TOKEN_NAME], $token);
}

/**
 * Format date untuk display
 */
function formatDate($date, $format = 'd M Y') {
    return date($format, strtotime($date));
}

/**
 * Truncate text dengan ellipsis
 */
function truncate($text, $length = 100, $ellipsis = '...') {
    if (strlen($text) <= $length) {
        return $text;
    }
    return substr($text, 0, $length) . $ellipsis;
}

/**
 * Get active class untuk navigation
 */
function isActive($page, $currentPage) {
    return $page === $currentPage ? 'active' : '';
}

/**
 * Include component dengan data
 */
function includeComponent($component, $data = []) {
    $filepath = COMPONENTS_PATH . $component . '.php';
    
    if (file_exists($filepath)) {
        extract($data);
        include $filepath;
    }
}

/**
 * Include layout dengan data
 */
function includeLayout($layout, $data = []) {
    $filepath = LAYOUTS_PATH . $layout . '.php';
    
    if (file_exists($filepath)) {
        extract($data);
        include $filepath;
    }
}

/**
 * Send email menggunakan PHP mail()
 */
function sendEmail($to, $subject, $message, $fromEmail = null, $fromName = null) {
    $fromEmail = $fromEmail ?? CONTACT_EMAIL;
    $fromName = $fromName ?? CONTACT_NAME;
    
    $headers = "MIME-Version: 1.0" . "\r\n";
    $headers .= "Content-type:text/html;charset=UTF-8" . "\r\n";
    $headers .= "From: " . $fromName . " <" . $fromEmail . ">" . "\r\n";
    $headers .= "Reply-To: " . $fromEmail . "\r\n";
    
    return mail($to, $subject, $message, $headers);
}

/**
 * Validate email format
 */
function validateEmail($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
}

/**
 * Get asset URL
 */
function asset($path) {
    return SITE_URL . '/assets/' . ltrim($path, '/');
}

/**
 * Debug function (untuk development)
 */
function debug($data, $die = false) {
    echo '<pre>';
    print_r($data);
    echo '</pre>';
    
    if ($die) {
        die();
    }
}
