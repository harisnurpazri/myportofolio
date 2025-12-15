<?php
/**
 * About Page
 * Detailed information about expertise and experience
 */

// Load personal info
$personalInfo = loadJsonData('personal-info.json');
$expertise = loadJsonData('expertise.json');
$experience = loadJsonData('experience.json');
?>

<!-- About Hero -->
<section class="page-hero">
    <div class="container">
        <h1 class="page-title glitch" data-text="About Me">About Me</h1>
        <p class="page-subtitle">Cyber Security Specialist & Penetration Tester</p>
    </div>
</section>

<!-- About Content -->
<section class="section about-section">
    <div class="container">
        <div class="about-layout">
            <!-- Main Content -->
            <div class="about-main">
                <div class="about-intro">
                    <h2 class="section-title">Who I Am</h2>
                    <div class="intro-content">
                        <p class="lead-text">
                            <?php echo htmlspecialchars($personalInfo['bio'] ?? 'Experienced Cyber Security Specialist...'); ?>
                        </p>
                        <p>
                            I am a dedicated Cyber Security professional with a passion for finding vulnerabilities 
                            before attackers do. My approach combines technical expertise with strategic thinking to 
                            help organizations build robust security defenses.
                        </p>
                    </div>
                </div>
                
                <!-- Expertise Areas -->
                <div class="expertise-section">
                    <h2 class="section-title">Areas of Expertise</h2>
                    <div class="expertise-grid">
                        <?php foreach ($expertise as $area): ?>
                        <div class="expertise-card">
                            <div class="expertise-icon">
                                <i class="<?php echo htmlspecialchars($area['icon']); ?>"></i>
                            </div>
                            <h3 class="expertise-title"><?php echo htmlspecialchars($area['title']); ?></h3>
                            <p class="expertise-description"><?php echo htmlspecialchars($area['description']); ?></p>
                            <div class="expertise-level">
                                <span class="level-label">Expertise Level:</span>
                                <div class="level-bar">
                                    <div class="level-fill" style="width: <?php echo $area['level']; ?>%"></div>
                                </div>
                                <span class="level-percent"><?php echo $area['level']; ?>%</span>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
            
            <!-- Sidebar -->
            <div class="about-sidebar">
                <!-- Personal Info Card -->
                <div class="info-card">
                    <h3 class="info-card-title">Personal Information</h3>
                    <div class="info-list">
                        <div class="info-item">
                            <span class="info-label"><i class="fas fa-user"></i> Name:</span>
                            <span class="info-value"><?php echo htmlspecialchars($personalInfo['name'] ?? 'Your Name'); ?></span>
                        </div>
                        <div class="info-item">
                            <span class="info-label"><i class="fas fa-map-marker-alt"></i> Location:</span>
                            <span class="info-value"><?php echo htmlspecialchars($personalInfo['location'] ?? 'Jakarta, Indonesia'); ?></span>
                        </div>
                        <div class="info-item">
                            <span class="info-label"><i class="fas fa-envelope"></i> Email:</span>
                            <span class="info-value"><?php echo htmlspecialchars($personalInfo['email'] ?? 'contact@example.com'); ?></span>
                        </div>
                        <div class="info-item">
                            <span class="info-label"><i class="fas fa-briefcase"></i> Experience:</span>
                            <span class="info-value"><?php echo htmlspecialchars($personalInfo['experience'] ?? '10+ Years'); ?></span>
                        </div>
                    </div>
                </div>
                
                <!-- Skills Summary -->
                <div class="info-card">
                    <h3 class="info-card-title">Core Skills</h3>
                    <div class="skills-list">
                        <div class="skill-item">
                            <span class="skill-name">Penetration Testing</span>
                            <div class="skill-bar">
                                <div class="skill-fill" style="width: 95%"></div>
                            </div>
                        </div>
                        <div class="skill-item">
                            <span class="skill-name">Network Security</span>
                            <div class="skill-bar">
                                <div class="skill-fill" style="width: 90%"></div>
                            </div>
                        </div>
                        <div class="skill-item">
                            <span class="skill-name">Exploit Development</span>
                            <div class="skill-bar">
                                <div class="skill-fill" style="width: 88%"></div>
                            </div>
                        </div>
                        <div class="skill-item">
                            <span class="skill-name">Digital Forensics</span>
                            <div class="skill-bar">
                                <div class="skill-fill" style="width: 85%"></div>
                            </div>
                        </div>
                        <div class="skill-item">
                            <span class="skill-name">Security Auditing</span>
                            <div class="skill-bar">
                                <div class="skill-fill" style="width: 92%"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Experience Timeline -->
<section class="section experience-section">
    <div class="container">
        <div class="section-header">
            <span class="section-tag">Experience</span>
            <h2 class="section-title">Professional Journey</h2>
        </div>
        
        <div class="timeline">
            <?php foreach ($experience as $index => $exp): ?>
            <div class="timeline-item">
                <div class="timeline-marker"></div>
                <div class="timeline-content">
                    <span class="timeline-date"><?php echo htmlspecialchars($exp['period']); ?></span>
                    <h3 class="timeline-title"><?php echo htmlspecialchars($exp['position']); ?></h3>
                    <h4 class="timeline-company"><?php echo htmlspecialchars($exp['company']); ?></h4>
                    <p class="timeline-description"><?php echo htmlspecialchars($exp['description']); ?></p>
                    <?php if (!empty($exp['achievements'])): ?>
                    <ul class="timeline-achievements">
                        <?php foreach ($exp['achievements'] as $achievement): ?>
                        <li><i class="fas fa-check-circle"></i> <?php echo htmlspecialchars($achievement); ?></li>
                        <?php endforeach; ?>
                    </ul>
                    <?php endif; ?>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
