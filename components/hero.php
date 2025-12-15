<?php
/**
 * Hero Component
 * Hero section dengan animasi futuristik
 */
$heroData = $heroData ?? [];
$title = $heroData['title'] ?? 'Cyber Security Specialist';
$subtitle = $heroData['subtitle'] ?? 'Protecting Digital Assets';
$description = $heroData['description'] ?? 'Expert in Penetration Testing, Network Security, and Digital Forensics';
$ctaText = $heroData['ctaText'] ?? 'Explore My Work';
$ctaLink = $heroData['ctaLink'] ?? $router->url('projects');
?>

<section class="cyber-hero" id="heroSection">
    <div class="hero-background">
        <!-- Animated Grid Lines -->
        <div class="grid-lines">
            <div class="grid-line horizontal"></div>
            <div class="grid-line horizontal"></div>
            <div class="grid-line horizontal"></div>
            <div class="grid-line vertical"></div>
            <div class="grid-line vertical"></div>
            <div class="grid-line vertical"></div>
        </div>
        
        <!-- Floating Particles -->
        <div class="floating-particles">
            <div class="particle"></div>
            <div class="particle"></div>
            <div class="particle"></div>
            <div class="particle"></div>
            <div class="particle"></div>
        </div>
    </div>
    
    <div class="hero-content">
        <div class="hero-text">
            <!-- Glitch Effect Title -->
            <h1 class="hero-title glitch" data-text="<?php echo htmlspecialchars($title); ?>">
                <span class="glitch-line"><?php echo htmlspecialchars($title); ?></span>
            </h1>
            
            <!-- Typing Effect Subtitle -->
            <h2 class="hero-subtitle">
                <span class="typing-text" id="typingText"></span>
                <span class="typing-cursor">|</span>
            </h2>
            
            <!-- Description -->
            <p class="hero-description">
                <?php echo htmlspecialchars($description); ?>
            </p>
            
            <!-- CTA Buttons -->
            <div class="hero-cta">
                <a href="<?php echo $ctaLink; ?>" class="cyber-btn cyber-btn-primary">
                    <span><?php echo htmlspecialchars($ctaText); ?></span>
                    <i class="fas fa-arrow-right"></i>
                </a>
                <a href="<?php echo $router->url('contact'); ?>" class="cyber-btn cyber-btn-secondary">
                    <span>Get In Touch</span>
                    <i class="fas fa-envelope"></i>
                </a>
            </div>
            
            <!-- Stats -->
            <div class="hero-stats">
                <div class="stat-item">
                    <div class="stat-number" data-target="150">0</div>
                    <div class="stat-label">Projects</div>
                </div>
                <div class="stat-item">
                    <div class="stat-number" data-target="50">0</div>
                    <div class="stat-label">Clients</div>
                </div>
                <div class="stat-item">
                    <div class="stat-number" data-target="10">0</div>
                    <div class="stat-label">Years Exp</div>
                </div>
            </div>
        </div>
        
        <!-- Hero Visual -->
        <div class="hero-visual">
            <div class="cyber-cube">
                <div class="cube-face front">
                    <i class="fas fa-shield-alt"></i>
                </div>
                <div class="cube-face back">
                    <i class="fas fa-lock"></i>
                </div>
                <div class="cube-face right">
                    <i class="fas fa-key"></i>
                </div>
                <div class="cube-face left">
                    <i class="fas fa-bug"></i>
                </div>
                <div class="cube-face top">
                    <i class="fas fa-network-wired"></i>
                </div>
                <div class="cube-face bottom">
                    <i class="fas fa-terminal"></i>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Scroll Indicator -->
    <div class="scroll-indicator">
        <div class="mouse-scroll">
            <div class="mouse">
                <div class="wheel"></div>
            </div>
            <p>Scroll Down</p>
        </div>
    </div>
</section>
