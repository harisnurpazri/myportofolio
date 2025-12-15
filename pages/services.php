<?php
/**
 * Services Page
 * Detailed information about cyber security services
 */

$services = loadJsonData('services.json');
?>

<!-- Page Hero -->
<section class="page-hero">
    <div class="container">
        <h1 class="page-title glitch" data-text="Services">Services</h1>
        <p class="page-subtitle">Professional Cyber Security Solutions</p>
    </div>
</section>

<!-- Services Section -->
<section class="section services-section">
    <div class="container">
        <div class="section-header">
            <span class="section-tag">What I Offer</span>
            <h2 class="section-title">Cyber Security Services</h2>
            <p class="section-description">
                Comprehensive security solutions to protect your digital assets and infrastructure
            </p>
        </div>
        
        <div class="services-list">
            <?php foreach ($services as $index => $service): ?>
            <div class="service-detail-card" id="<?php echo strtolower(str_replace(' ', '-', $service['title'])); ?>">
                <div class="service-detail-header">
                    <div class="service-detail-icon">
                        <i class="<?php echo htmlspecialchars($service['icon']); ?>"></i>
                    </div>
                    <div class="service-detail-title-group">
                        <h3 class="service-detail-title"><?php echo htmlspecialchars($service['title']); ?></h3>
                        <p class="service-detail-subtitle"><?php echo htmlspecialchars($service['subtitle']); ?></p>
                    </div>
                </div>
                
                <div class="service-detail-content">
                    <p class="service-detail-description"><?php echo htmlspecialchars($service['description']); ?></p>
                    
                    <?php if (!empty($service['features'])): ?>
                    <div class="service-features">
                        <h4 class="features-title">Key Features:</h4>
                        <ul class="features-list">
                            <?php foreach ($service['features'] as $feature): ?>
                            <li>
                                <i class="fas fa-check-circle"></i>
                                <span><?php echo htmlspecialchars($feature); ?></span>
                            </li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                    <?php endif; ?>
                    
                    <?php if (!empty($service['deliverables'])): ?>
                    <div class="service-deliverables">
                        <h4 class="deliverables-title">Deliverables:</h4>
                        <div class="deliverables-grid">
                            <?php foreach ($service['deliverables'] as $deliverable): ?>
                            <div class="deliverable-item">
                                <i class="fas fa-file-alt"></i>
                                <span><?php echo htmlspecialchars($deliverable); ?></span>
                            </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                    <?php endif; ?>
                </div>
                
                <div class="service-detail-footer">
                    <a href="<?php echo $router->url('contact'); ?>" class="cyber-btn cyber-btn-primary">
                        <span>Request Service</span>
                        <i class="fas fa-arrow-right"></i>
                    </a>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Process Section -->
<section class="section process-section">
    <div class="container">
        <div class="section-header">
            <span class="section-tag">Process</span>
            <h2 class="section-title">How I Work</h2>
        </div>
        
        <div class="process-timeline">
            <div class="process-step">
                <div class="process-number">01</div>
                <div class="process-content">
                    <h3 class="process-title">Consultation</h3>
                    <p class="process-description">Understanding your security needs and requirements</p>
                </div>
            </div>
            <div class="process-step">
                <div class="process-number">02</div>
                <div class="process-content">
                    <h3 class="process-title">Planning</h3>
                    <p class="process-description">Developing a comprehensive security assessment plan</p>
                </div>
            </div>
            <div class="process-step">
                <div class="process-number">03</div>
                <div class="process-content">
                    <h3 class="process-title">Execution</h3>
                    <p class="process-description">Conducting thorough security testing and analysis</p>
                </div>
            </div>
            <div class="process-step">
                <div class="process-number">04</div>
                <div class="process-content">
                    <h3 class="process-title">Reporting</h3>
                    <p class="process-description">Delivering detailed reports with actionable recommendations</p>
                </div>
            </div>
            <div class="process-step">
                <div class="process-number">05</div>
                <div class="process-content">
                    <h3 class="process-title">Remediation</h3>
                    <p class="process-description">Assisting with vulnerability remediation and follow-up</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="section cta-section">
    <div class="container">
        <div class="cta-content">
            <h2 class="cta-title">Ready to Secure Your Infrastructure?</h2>
            <p class="cta-description">Let's discuss your security needs and create a custom solution</p>
            <a href="<?php echo $router->url('contact'); ?>" class="cyber-btn cyber-btn-primary cyber-btn-large">
                <span>Get Started</span>
                <i class="fas fa-arrow-right"></i>
            </a>
        </div>
    </div>
</section>
