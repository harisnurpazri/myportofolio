<?php
/**
 * Navigation Bar Component
 * Modular navbar dengan cyberpunk styling
 */
$currentPage = $currentPage ?? 'home';
$router = $GLOBALS['router'];
?>

<nav class="cyber-navbar" id="cyberNavbar">
    <div class="nav-container">
        <!-- Logo/Brand -->
        <div class="nav-brand">
            <a href="<?php echo $router->url('home'); ?>" class="brand-link">
                <i class="fas fa-shield-alt"></i>
                <span class="brand-text">CYBER<span class="glow-text">SEC</span></span>
            </a>
        </div>
        
        <!-- Desktop Navigation -->
        <ul class="nav-menu" id="navMenu">
            <li class="nav-item">
                <a href="<?php echo $router->url('home'); ?>" 
                   class="nav-link <?php echo isActive('home', $currentPage); ?>"
                   data-page="home">
                    <i class="fas fa-home"></i>
                    <span>Home</span>
                </a>
            </li>
            <li class="nav-item">
                <a href="<?php echo $router->url('about'); ?>" 
                   class="nav-link <?php echo isActive('about', $currentPage); ?>"
                   data-page="about">
                    <i class="fas fa-user-secret"></i>
                    <span>About</span>
                </a>
            </li>
            <li class="nav-item">
                <a href="<?php echo $router->url('projects'); ?>" 
                   class="nav-link <?php echo isActive('projects', $currentPage); ?>"
                   data-page="projects">
                    <i class="fas fa-project-diagram"></i>
                    <span>Projects</span>
                </a>
            </li>
            <li class="nav-item">
                <a href="<?php echo $router->url('services'); ?>" 
                   class="nav-link <?php echo isActive('services', $currentPage); ?>"
                   data-page="services">
                    <i class="fas fa-cogs"></i>
                    <span>Services</span>
                </a>
            </li>
            <li class="nav-item">
                <a href="<?php echo $router->url('certifications'); ?>" 
                   class="nav-link <?php echo isActive('certifications', $currentPage); ?>"
                   data-page="certifications">
                    <i class="fas fa-certificate"></i>
                    <span>Certifications</span>
                </a>
            </li>
            <li class="nav-item">
                <a href="<?php echo $router->url('tools'); ?>" 
                   class="nav-link <?php echo isActive('tools', $currentPage); ?>"
                   data-page="tools">
                    <i class="fas fa-tools"></i>
                    <span>Tools</span>
                </a>
            </li>
            <li class="nav-item">
                <a href="<?php echo $router->url('contact'); ?>" 
                   class="nav-link <?php echo isActive('contact', $currentPage); ?>"
                   data-page="contact">
                    <i class="fas fa-envelope"></i>
                    <span>Contact</span>
                </a>
            </li>
        </ul>
        
        <!-- Mobile Menu Toggle -->
        <button class="mobile-menu-toggle" id="mobileMenuToggle" aria-label="Toggle menu">
            <span class="hamburger-line"></span>
            <span class="hamburger-line"></span>
            <span class="hamburger-line"></span>
        </button>
    </div>
    
    <!-- Mobile Navigation Overlay -->
    <div class="mobile-nav-overlay" id="mobileNavOverlay">
        <ul class="mobile-nav-menu">
            <li><a href="<?php echo $router->url('home'); ?>" class="<?php echo isActive('home', $currentPage); ?>">Home</a></li>
            <li><a href="<?php echo $router->url('about'); ?>" class="<?php echo isActive('about', $currentPage); ?>">About</a></li>
            <li><a href="<?php echo $router->url('projects'); ?>" class="<?php echo isActive('projects', $currentPage); ?>">Projects</a></li>
            <li><a href="<?php echo $router->url('services'); ?>" class="<?php echo isActive('services', $currentPage); ?>">Services</a></li>
            <li><a href="<?php echo $router->url('certifications'); ?>" class="<?php echo isActive('certifications', $currentPage); ?>">Certifications</a></li>
            <li><a href="<?php echo $router->url('tools'); ?>" class="<?php echo isActive('tools', $currentPage); ?>">Tools</a></li>
            <li><a href="<?php echo $router->url('contact'); ?>" class="<?php echo isActive('contact', $currentPage); ?>">Contact</a></li>
        </ul>
    </div>
</nav>
