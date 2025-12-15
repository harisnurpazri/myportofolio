<?php
/**
 * Projects Page
 * Showcase of security projects with 3D card grid
 */

$projects = loadJsonData('projects.json');
$categories = array_unique(array_column($projects, 'category'));
?>

<!-- Page Hero -->
<section class="page-hero">
    <div class="container">
        <h1 class="page-title glitch" data-text="Projects">Projects</h1>
        <p class="page-subtitle">Security Assessments & Penetration Testing Portfolio</p>
    </div>
</section>

<!-- Projects Section -->
<section class="section projects-section">
    <div class="container">
        <!-- Filter Buttons -->
        <div class="projects-filter">
            <button class="filter-btn active" data-filter="all">All Projects</button>
            <?php foreach ($categories as $category): ?>
            <button class="filter-btn" data-filter="<?php echo strtolower(str_replace(' ', '-', $category)); ?>">
                <?php echo htmlspecialchars($category); ?>
            </button>
            <?php endforeach; ?>
        </div>
        
        <!-- Projects Grid -->
        <div class="projects-grid" id="projectsGrid">
            <?php foreach ($projects as $project): ?>
            <div class="cyber-card card-project" 
                 data-category="<?php echo strtolower(str_replace(' ', '-', $project['category'])); ?>"
                 data-card-3d
                 id="project-<?php echo $project['id']; ?>">
                <div class="card-inner">
                    <div class="card-image">
                        <div class="card-image-placeholder">
                            <i class="<?php echo htmlspecialchars($project['icon'] ?? 'fas fa-project-diagram'); ?>"></i>
                        </div>
                        <div class="card-overlay"></div>
                        <div class="card-badge">
                            <span><?php echo htmlspecialchars($project['category']); ?></span>
                        </div>
                    </div>
                    
                    <div class="card-content">
                        <h3 class="card-title"><?php echo htmlspecialchars($project['title']); ?></h3>
                        <p class="card-description"><?php echo htmlspecialchars($project['description']); ?></p>
                        
                        <div class="card-meta">
                            <span class="card-date">
                                <i class="fas fa-calendar"></i>
                                <?php echo formatDate($project['date']); ?>
                            </span>
                            <span class="card-client">
                                <i class="fas fa-building"></i>
                                <?php echo htmlspecialchars($project['client']); ?>
                            </span>
                        </div>
                        
                        <div class="card-tags">
                            <?php foreach ($project['tags'] as $tag): ?>
                            <span class="card-tag"><?php echo htmlspecialchars($tag); ?></span>
                            <?php endforeach; ?>
                        </div>
                    </div>
                    
                    <div class="card-footer">
                        <button class="card-link" onclick="openProjectModal(<?php echo $project['id']; ?>)">
                            <span>View Details</span>
                            <i class="fas fa-arrow-right"></i>
                        </button>
                    </div>
                    
                    <div class="card-glow"></div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Project Modal -->
<div class="project-modal" id="projectModal">
    <div class="modal-overlay" onclick="closeProjectModal()"></div>
    <div class="modal-content">
        <button class="modal-close" onclick="closeProjectModal()">
            <i class="fas fa-times"></i>
        </button>
        <div class="modal-body" id="modalBody">
            <!-- Content loaded dynamically -->
        </div>
    </div>
</div>

<script>
// Project filtering
document.querySelectorAll('.filter-btn').forEach(btn => {
    btn.addEventListener('click', function() {
        // Update active state
        document.querySelectorAll('.filter-btn').forEach(b => b.classList.remove('active'));
        this.classList.add('active');
        
        // Filter projects
        const filter = this.dataset.filter;
        const projects = document.querySelectorAll('.card-project');
        
        projects.forEach(project => {
            if (filter === 'all' || project.dataset.category === filter) {
                project.style.display = 'block';
                setTimeout(() => project.style.opacity = '1', 10);
            } else {
                project.style.opacity = '0';
                setTimeout(() => project.style.display = 'none', 300);
            }
        });
    });
});

// Project modal functions
function openProjectModal(projectId) {
    const projects = <?php echo json_encode($projects); ?>;
    const project = projects.find(p => p.id == projectId);
    
    if (!project) return;
    
    const modal = document.getElementById('projectModal');
    const modalBody = document.getElementById('modalBody');
    
    modalBody.innerHTML = `
        <div class="modal-header">
            <span class="modal-category">${project.category}</span>
            <h2 class="modal-title">${project.title}</h2>
        </div>
        <div class="modal-body-content">
            <div class="modal-image">
                <i class="${project.icon || 'fas fa-project-diagram'}"></i>
            </div>
            <div class="modal-info">
                <p class="modal-description">${project.description}</p>
                <div class="modal-meta">
                    <div class="meta-item">
                        <i class="fas fa-calendar"></i>
                        <span>Date: ${new Date(project.date).toLocaleDateString()}</span>
                    </div>
                    <div class="meta-item">
                        <i class="fas fa-building"></i>
                        <span>Client: ${project.client}</span>
                    </div>
                </div>
                <div class="modal-tags">
                    ${project.tags.map(tag => `<span class="modal-tag">${tag}</span>`).join('')}
                </div>
                ${project.details ? `<div class="modal-details">${project.details}</div>` : ''}
            </div>
        </div>
    `;
    
    modal.classList.add('active');
    document.body.style.overflow = 'hidden';
}

function closeProjectModal() {
    const modal = document.getElementById('projectModal');
    modal.classList.remove('active');
    document.body.style.overflow = '';
}
</script>
