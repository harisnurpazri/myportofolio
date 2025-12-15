<?php
/**
 * Router Class
 * Menangani routing dan menentukan halaman yang akan ditampilkan
 */

class Router {
    private $routes = [];
    private $currentPage = 'home';
    
    /**
     * Constructor - Initialize routes
     */
    public function __construct() {
        $this->initializeRoutes();
        $this->determineCurrentPage();
    }
    
    /**
     * Initialize semua routes yang tersedia
     */
    private function initializeRoutes() {
        $this->routes = [
            'home' => [
                'file' => 'home.php',
                'title' => 'Home | Cyber Security Specialist',
                'description' => 'Welcome to my Cyber Security Portfolio'
            ],
            'about' => [
                'file' => 'about.php',
                'title' => 'About Me | Cyber Security Expert',
                'description' => 'Learn about my expertise in Cyber Security'
            ],
            'projects' => [
                'file' => 'projects.php',
                'title' => 'Projects | Security Portfolio',
                'description' => 'Explore my Cyber Security projects and case studies'
            ],
            'services' => [
                'file' => 'services.php',
                'title' => 'Services | Cyber Security Solutions',
                'description' => 'Professional Cyber Security services and consulting'
            ],
            'certifications' => [
                'file' => 'certifications.php',
                'title' => 'Certifications | Security Credentials',
                'description' => 'My professional Cyber Security certifications'
            ],
            'tools' => [
                'file' => 'tools.php',
                'title' => 'Tools & Tech Stack | Security Tools',
                'description' => 'Tools and technologies I use for Cyber Security'
            ],
            'contact' => [
                'file' => 'contact.php',
                'title' => 'Contact | Get In Touch',
                'description' => 'Contact me for Cyber Security consulting and services'
            ]
        ];
    }
    
    /**
     * Determine halaman saat ini dari GET parameter
     */
    private function determineCurrentPage() {
        if (isset($_GET['page']) && !empty($_GET['page'])) {
            $page = strtolower(trim($_GET['page']));
            
            // Validasi page exists
            if (array_key_exists($page, $this->routes)) {
                $this->currentPage = $page;
            } else {
                // Page tidak ditemukan, redirect ke home
                $this->currentPage = 'home';
            }
        }
    }
    
    /**
     * Get current page
     */
    public function getCurrentPage() {
        return $this->currentPage;
    }
    
    /**
     * Get current route data
     */
    public function getCurrentRoute() {
        return $this->routes[$this->currentPage] ?? $this->routes['home'];
    }
    
    /**
     * Get page file path
     */
    public function getPageFile() {
        $route = $this->getCurrentRoute();
        return PAGES_PATH . $route['file'];
    }
    
    /**
     * Get page title
     */
    public function getPageTitle() {
        $route = $this->getCurrentRoute();
        return $route['title'];
    }
    
    /**
     * Get page description
     */
    public function getPageDescription() {
        $route = $this->getCurrentRoute();
        return $route['description'];
    }
    
    /**
     * Check if page exists
     */
    public function pageExists($page) {
        return array_key_exists($page, $this->routes);
    }
    
    /**
     * Generate URL untuk halaman tertentu
     */
    public function url($page = 'home') {
        if ($page === 'home') {
            return SITE_URL . '/';
        }
        return SITE_URL . '/?page=' . $page;
    }
    
    /**
     * Get all routes (untuk navigation)
     */
    public function getAllRoutes() {
        return $this->routes;
    }
}
