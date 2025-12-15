<?php
/**
 * Certifications Page
 * Display certifications with animated timeline
 */

$certifications = loadJsonData('certifications.json');
?>

<!-- Page Hero -->
<section class="page-hero">
    <div class="container">
        <h1 class="page-title glitch" data-text="Certifications">Certifications</h1>
        <p class="page-subtitle">Professional Security Credentials & Accreditations</p>
    </div>
</section>

<!-- Certifications Section -->
<section class="section certifications-section">
    <div class="container">
        <div class="section-header">
            <span class="section-tag">Credentials</span>
            <h2 class="section-title">Professional Certifications</h2>
            <p class="section-description">
                Industry-recognized certifications demonstrating expertise in Cyber Security
            </p>
        </div>
        
        <div class="certifications-timeline">
            <?php foreach ($certifications as $index => $cert): ?>
            <div class="cert-item">
                <div class="cert-marker">
                    <div class="cert-icon">
                        <i class="fas fa-certificate"></i>
                    </div>
                </div>
                
                <div class="cert-content">
                    <div class="cert-header">
                        <h3 class="cert-title"><?php echo htmlspecialchars($cert['title']); ?></h3>
                        <span class="cert-issuer"><?php echo htmlspecialchars($cert['issuer']); ?></span>
                    </div>
                    
                    <div class="cert-meta">
                        <span class="cert-date">
                            <i class="fas fa-calendar"></i>
                            <?php echo formatDate($cert['date'], 'F Y'); ?>
                        </span>
                        <?php if (!empty($cert['expiry'])): ?>
                        <span class="cert-expiry">
                            <i class="fas fa-clock"></i>
                            Expires: <?php echo formatDate($cert['expiry'], 'F Y'); ?>
                        </span>
                        <?php endif; ?>
                        <?php if (!empty($cert['credential_id'])): ?>
                        <span class="cert-id">
                            <i class="fas fa-id-card"></i>
                            ID: <?php echo htmlspecialchars($cert['credential_id']); ?>
                        </span>
                        <?php endif; ?>
                    </div>
                    
                    <p class="cert-description"><?php echo htmlspecialchars($cert['description']); ?></p>
                    
                    <?php if (!empty($cert['skills'])): ?>
                    <div class="cert-skills">
                        <span class="skills-label">Skills Validated:</span>
                        <div class="skills-tags">
                            <?php foreach ($cert['skills'] as $skill): ?>
                            <span class="skill-tag"><?php echo htmlspecialchars($skill); ?></span>
                            <?php endforeach; ?>
                        </div>
                    </div>
                    <?php endif; ?>
                    
                    <?php if (!empty($cert['verify_url'])): ?>
                    <a href="<?php echo htmlspecialchars($cert['verify_url']); ?>" 
                       target="_blank" 
                       rel="noopener"
                       class="cert-verify-link">
                        <i class="fas fa-external-link-alt"></i>
                        Verify Credential
                    </a>
                    <?php endif; ?>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Certifications Stats -->
<section class="section cert-stats-section">
    <div class="container">
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-icon"><i class="fas fa-certificate"></i></div>
                <div class="stat-number" data-target="<?php echo count($certifications); ?>">0</div>
                <div class="stat-label">Total Certifications</div>
            </div>
            <div class="stat-card">
                <div class="stat-icon"><i class="fas fa-trophy"></i></div>
                <div class="stat-number" data-target="<?php echo count(array_filter($certifications, function($c) { return !empty($c['expiry']) && strtotime($c['expiry']) > time(); })); ?>">0</div>
                <div class="stat-label">Active Certifications</div>
            </div>
            <div class="stat-card">
                <div class="stat-icon"><i class="fas fa-building"></i></div>
                <div class="stat-number" data-target="<?php echo count(array_unique(array_column($certifications, 'issuer'))); ?>">0</div>
                <div class="stat-label">Certifying Bodies</div>
            </div>
        </div>
    </div>
</section>
