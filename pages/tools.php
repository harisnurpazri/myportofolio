<?php
/**
 * Tools & Tech Stack Page
 * Display tools and technologies with SVG icons and glow effects
 */

$tools = loadJsonData('tools.json');
$categories = array_unique(array_column($tools, 'category'));
?>

<!-- Page Hero -->
<section class="page-hero">
    <div class="container">
        <h1 class="page-title glitch" data-text="Tools & Tech Stack">Tools & Tech Stack</h1>
        <p class="page-subtitle">Technologies & Tools I Use for Cyber Security</p>
    </div>
</section>

<!-- Tools Section -->
<section class="section tools-section">
    <div class="container">
        <div class="section-header">
            <span class="section-tag">Technology</span>
            <h2 class="section-title">My Arsenal</h2>
            <p class="section-description">
                Professional tools and technologies for penetration testing, security analysis, and digital forensics
            </p>
        </div>
        
        <!-- Category Filter -->
        <div class="tools-filter">
            <button class="filter-btn active" data-filter="all">All Tools</button>
            <?php foreach ($categories as $category): ?>
            <button class="filter-btn" data-filter="<?php echo strtolower(str_replace(' ', '-', $category)); ?>">
                <?php echo htmlspecialchars($category); ?>
            </button>
            <?php endforeach; ?>
        </div>
        
        <!-- Tools Grid by Category -->
        <?php foreach ($categories as $category): ?>
        <div class="tools-category" data-category="<?php echo strtolower(str_replace(' ', '-', $category)); ?>">
            <h3 class="category-title">
                <i class="fas fa-folder"></i>
                <?php echo htmlspecialchars($category); ?>
            </h3>
            <div class="tools-grid">
                <?php 
                $categoryTools = array_filter($tools, function($tool) use ($category) {
                    return $tool['category'] === $category;
                });
                foreach ($categoryTools as $tool): 
                ?>
                <div class="tool-card" data-tool-category="<?php echo strtolower(str_replace(' ', '-', $category)); ?>">
                    <div class="tool-icon">
                        <?php if (!empty($tool['icon_svg'])): ?>
                            <?php echo $tool['icon_svg']; ?>
                        <?php else: ?>
                            <i class="<?php echo htmlspecialchars($tool['icon'] ?? 'fas fa-toolbox'); ?>"></i>
                        <?php endif; ?>
                    </div>
                    <h4 class="tool-name"><?php echo htmlspecialchars($tool['name']); ?></h4>
                    <p class="tool-description"><?php echo htmlspecialchars($tool['description']); ?></p>
                    <div class="tool-meta">
                        <?php if (!empty($tool['type'])): ?>
                        <span class="tool-type"><?php echo htmlspecialchars($tool['type']); ?></span>
                        <?php endif; ?>
                        <?php if (!empty($tool['proficiency'])): ?>
                        <div class="tool-proficiency">
                            <span class="proficiency-label">Proficiency:</span>
                            <div class="proficiency-bar">
                                <div class="proficiency-fill" style="width: <?php echo $tool['proficiency']; ?>%"></div>
                            </div>
                            <span class="proficiency-percent"><?php echo $tool['proficiency']; ?>%</span>
                        </div>
                        <?php endif; ?>
                    </div>
                    <?php if (!empty($tool['website'])): ?>
                    <a href="<?php echo htmlspecialchars($tool['website']); ?>" 
                       target="_blank" 
                       rel="noopener"
                       class="tool-link">
                        <i class="fas fa-external-link-alt"></i>
                        Visit Website
                    </a>
                    <?php endif; ?>
                    <div class="tool-glow"></div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
</section>

<!-- Tech Stack Summary -->
<section class="section tech-summary-section">
    <div class="container">
        <div class="section-header">
            <span class="section-tag">Summary</span>
            <h2 class="section-title">Technology Expertise</h2>
        </div>
        
        <div class="tech-summary-grid">
            <div class="summary-card">
                <div class="summary-icon"><i class="fas fa-terminal"></i></div>
                <h3 class="summary-title">Penetration Testing</h3>
                <div class="summary-tools">
                    <?php 
                    $ptTools = array_filter($tools, function($t) { 
                        return strpos(strtolower($t['category']), 'penetration') !== false || 
                               strpos(strtolower($t['category']), 'testing') !== false; 
                    });
                    echo count($ptTools) . ' Tools';
                    ?>
                </div>
            </div>
            
            <div class="summary-card">
                <div class="summary-icon"><i class="fas fa-network-wired"></i></div>
                <h3 class="summary-title">Network Security</h3>
                <div class="summary-tools">
                    <?php 
                    $netTools = array_filter($tools, function($t) { 
                        return strpos(strtolower($t['category']), 'network') !== false; 
                    });
                    echo count($netTools) . ' Tools';
                    ?>
                </div>
            </div>
            
            <div class="summary-card">
                <div class="summary-icon"><i class="fas fa-code"></i></div>
                <h3 class="summary-title">Exploit Development</h3>
                <div class="summary-tools">
                    <?php 
                    $expTools = array_filter($tools, function($t) { 
                        return strpos(strtolower($t['category']), 'exploit') !== false || 
                               strpos(strtolower($t['category']), 'development') !== false; 
                    });
                    echo count($expTools) . ' Tools';
                    ?>
                </div>
            </div>
            
            <div class="summary-card">
                <div class="summary-icon"><i class="fas fa-search"></i></div>
                <h3 class="summary-title">Digital Forensics</h3>
                <div class="summary-tools">
                    <?php 
                    $forensicsTools = array_filter($tools, function($t) { 
                        return strpos(strtolower($t['category']), 'forensics') !== false; 
                    });
                    echo count($forensicsTools) . ' Tools';
                    ?>
                </div>
            </div>
        </div>
    </div>
</section>

<script>
// Tools filtering
document.querySelectorAll('.tools-filter .filter-btn').forEach(btn => {
    btn.addEventListener('click', function() {
        document.querySelectorAll('.tools-filter .filter-btn').forEach(b => b.classList.remove('active'));
        this.classList.add('active');
        
        const filter = this.dataset.filter;
        const categories = document.querySelectorAll('.tools-category');
        
        categories.forEach(category => {
            if (filter === 'all' || category.dataset.category === filter) {
                category.style.display = 'block';
            } else {
                category.style.display = 'none';
            }
        });
    });
});
</script>
