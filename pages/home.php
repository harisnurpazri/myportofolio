<?php
/**
 * Home Page
 * Landing page dengan hero section dan overview
 */

// Load hero data
$heroData = [
    'title' => 'CYBER SECURITY SPECIALIST',
    'subtitle' => 'Penetration Tester | Security Consultant',
    'description' => 'Expert in identifying vulnerabilities, securing networks, and protecting digital assets. Specialized in Penetration Testing, Network Security, Exploit Development, and Digital Forensics.',
    'ctaText' => 'View My Work',
    'ctaLink' => $router->url('projects')
];

// Load featured projects
$featuredProjects = loadJsonData('projects.json');
$featuredProjects = array_slice($featuredProjects, 0, 3); // Get first 3

// Load services
$services = loadJsonData('services.json');
$services = array_slice($services, 0, 4); // Get first 4
?>

<!-- Hero Section -->
<?php includeComponent('hero', ['heroData' => $heroData]); ?>

<!-- About Preview Section -->
<section class="section about-preview" id="aboutPreview">
    <div class="container">
        <div class="section-header">
            <span class="section-tag">About Me</span>
            <h2 class="section-title">Cyber Security Expert</h2>
        </div>
        
        <div class="about-preview-content">
            <div class="about-text">
                <p class="lead-text">
                    With over <strong class="glow-text">10 years</strong> of experience in Cyber Security, 
                    I specialize in identifying and mitigating security vulnerabilities, conducting penetration tests, 
                    and developing secure systems.
                </p>
                <p>
                    My expertise spans across <strong>Penetration Testing</strong>, <strong>Network Security</strong>, 
                    <strong>Exploit Development</strong>, and <strong>Digital Forensics</strong>. I've helped numerous 
                    organizations strengthen their security posture and protect against cyber threats.
                </p>
                <a href="<?php echo $router->url('about'); ?>" class="cyber-btn cyber-btn-primary">
                    <span>Learn More</span>
                    <i class="fas fa-arrow-right"></i>
                </a>
            </div>
            
            <div class="about-stats-grid">
                <div class="stat-card">
                    <div class="stat-icon"><i class="fas fa-bug"></i></div>
                    <div class="stat-number" data-target="500">0</div>
                    <div class="stat-label">Vulnerabilities Found</div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon"><i class="fas fa-shield-alt"></i></div>
                    <div class="stat-number" data-target="150">0</div>
                    <div class="stat-label">Security Audits</div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon"><i class="fas fa-network-wired"></i></div>
                    <div class="stat-number" data-target="200">0</div>
                    <div class="stat-label">Networks Secured</div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Featured Projects Section -->
<section class="section featured-projects" id="featuredProjects">
    <div class="container">
        <div class="section-header">
            <span class="section-tag">Portfolio</span>
            <h2 class="section-title">Featured Projects</h2>
            <p class="section-description">Recent security assessments and penetration testing projects</p>
        </div>
        
        <div class="projects-grid">
            <?php foreach ($featuredProjects as $project): ?>
            <div class="cyber-card card-project" data-card-3d>
                <div class="card-inner">
                    <div class="card-image">
                        <div class="card-image-placeholder">
                            <i class="fas fa-project-diagram"></i>
                        </div>
                        <div class="card-overlay"></div>
                    </div>
                    <div class="card-content">
                        <span class="card-category"><?php echo htmlspecialchars($project['category']); ?></span>
                        <h3 class="card-title"><?php echo htmlspecialchars($project['title']); ?></h3>
                        <p class="card-description"><?php echo htmlspecialchars($project['description']); ?></p>
                        <div class="card-tags">
                            <?php foreach ($project['tags'] as $tag): ?>
                            <span class="card-tag"><?php echo htmlspecialchars($tag); ?></span>
                            <?php endforeach; ?>
                        </div>
                    </div>
                    <div class="card-footer">
                        <a href="<?php echo $router->url('projects'); ?>#project-<?php echo $project['id']; ?>" class="card-link">
                            <span>View Details</span>
                            <i class="fas fa-arrow-right"></i>
                        </a>
                    </div>
                    <div class="card-glow"></div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        
        <div class="section-cta">
            <a href="<?php echo $router->url('projects'); ?>" class="cyber-btn cyber-btn-secondary">
                <span>View All Projects</span>
                <i class="fas fa-arrow-right"></i>
            </a>
        </div>
    </div>
</section>

<!-- Services Preview Section -->
<section class="section services-preview" id="servicesPreview">
    <div class="container">
        <div class="section-header">
            <span class="section-tag">Services</span>
            <h2 class="section-title">What I Offer</h2>
        </div>
        
        <div class="services-grid">
            <?php foreach ($services as $service): ?>
            <div class="service-card">
                <div class="service-icon">
                    <i class="<?php echo htmlspecialchars($service['icon']); ?>"></i>
                </div>
                <h3 class="service-title"><?php echo htmlspecialchars($service['title']); ?></h3>
                <p class="service-description"><?php echo htmlspecialchars($service['description']); ?></p>
                <a href="<?php echo $router->url('services'); ?>#<?php echo strtolower(str_replace(' ', '-', $service['title'])); ?>" class="service-link">
                    Learn More <i class="fas fa-arrow-right"></i>
                </a>
            </div>
            <?php endforeach; ?>
        </div>
        
        <div class="section-cta">
            <a href="<?php echo $router->url('services'); ?>" class="cyber-btn cyber-btn-primary">
                <span>View All Services</span>
                <i class="fas fa-arrow-right"></i>
            </a>
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="section cta-section" id="ctaSection">
    <div class="container">
        <div class="cta-content">
            <h2 class="cta-title">Ready to Secure Your Digital Assets?</h2>
            <p class="cta-description">Let's discuss how I can help strengthen your security posture</p>
            <div class="cta-buttons">
                <a href="<?php echo $router->url('contact'); ?>" class="cyber-btn cyber-btn-primary cyber-btn-large">
                    <span>Get In Touch</span>
                    <i class="fas fa-envelope"></i>
                </a>
                <a href="<?php echo $router->url('services'); ?>" class="cyber-btn cyber-btn-secondary cyber-btn-large">
                    <span>View Services</span>
                    <i class="fas fa-cogs"></i>
                </a>
            </div>
        </div>
    </div>
</section>
