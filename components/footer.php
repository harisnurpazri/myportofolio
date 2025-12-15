<?php
/**
 * Footer Component
 * Footer dengan informasi dan social links
 */
?>

<footer class="cyber-footer">
    <div class="footer-container">
        <div class="footer-content">
            <!-- Footer Info -->
            <div class="footer-section">
                <h3 class="footer-title">
                    <i class="fas fa-shield-alt"></i>
                    <span>CYBER<span class="glow-text">SEC</span></span>
                </h3>
                <p class="footer-description">
                    Professional Cyber Security Specialist specializing in Penetration Testing, 
                    Network Security, and Digital Forensics.
                </p>
            </div>
            
            <!-- Quick Links -->
            <div class="footer-section">
                <h4 class="footer-heading">Quick Links</h4>
                <ul class="footer-links">
                    <li><a href="<?php echo $router->url('home'); ?>">Home</a></li>
                    <li><a href="<?php echo $router->url('about'); ?>">About</a></li>
                    <li><a href="<?php echo $router->url('projects'); ?>">Projects</a></li>
                    <li><a href="<?php echo $router->url('services'); ?>">Services</a></li>
                    <li><a href="<?php echo $router->url('contact'); ?>">Contact</a></li>
                </ul>
            </div>
            
            <!-- Services -->
            <div class="footer-section">
                <h4 class="footer-heading">Services</h4>
                <ul class="footer-links">
                    <li><a href="<?php echo $router->url('services'); ?>#penetration-testing">Penetration Testing</a></li>
                    <li><a href="<?php echo $router->url('services'); ?>#vulnerability-assessment">Vulnerability Assessment</a></li>
                    <li><a href="<?php echo $router->url('services'); ?>#security-hardening">Security Hardening</a></li>
                    <li><a href="<?php echo $router->url('services'); ?>#soc-consulting">SOC Consulting</a></li>
                </ul>
            </div>
            
            <!-- Social Media -->
            <div class="footer-section">
                <h4 class="footer-heading">Connect</h4>
                <div class="social-links">
                    <a href="#" class="social-link" aria-label="LinkedIn" target="_blank" rel="noopener">
                        <i class="fab fa-linkedin"></i>
                    </a>
                    <a href="#" class="social-link" aria-label="GitHub" target="_blank" rel="noopener">
                        <i class="fab fa-github"></i>
                    </a>
                    <a href="#" class="social-link" aria-label="Twitter" target="_blank" rel="noopener">
                        <i class="fab fa-twitter"></i>
                    </a>
                    <a href="#" class="social-link" aria-label="Email" aria-label="Email">
                        <i class="fas fa-envelope"></i>
                    </a>
                </div>
            </div>
        </div>
        
        <!-- Footer Bottom -->
        <div class="footer-bottom">
            <p class="copyright">
                &copy; <?php echo date('Y'); ?> <?php echo SITE_AUTHOR; ?>. All rights reserved.
                <span class="cyber-text">Secured with <i class="fas fa-lock"></i></span>
            </p>
        </div>
    </div>
</footer>
