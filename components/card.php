<?php
/**
 * Card Component
 * Reusable card component dengan 3D effect
 */
$cardData = $cardData ?? [];
$type = $cardData['type'] ?? 'default';
$title = $cardData['title'] ?? '';
$description = $cardData['description'] ?? '';
$image = $cardData['image'] ?? '';
$link = $cardData['link'] ?? '#';
$tags = $cardData['tags'] ?? [];
$icon = $cardData['icon'] ?? '';
?>

<div class="cyber-card card-<?php echo $type; ?>" data-card-3d>
    <div class="card-inner">
        <!-- Card Header -->
        <?php if ($image): ?>
        <div class="card-image">
            <img src="<?php echo asset('images/' . $image); ?>" alt="<?php echo htmlspecialchars($title); ?>">
            <div class="card-overlay"></div>
        </div>
        <?php endif; ?>
        
        <!-- Card Icon -->
        <?php if ($icon): ?>
        <div class="card-icon">
            <i class="<?php echo $icon; ?>"></i>
        </div>
        <?php endif; ?>
        
        <!-- Card Content -->
        <div class="card-content">
            <h3 class="card-title"><?php echo htmlspecialchars($title); ?></h3>
            <p class="card-description"><?php echo htmlspecialchars($description); ?></p>
            
            <!-- Tags -->
            <?php if (!empty($tags)): ?>
            <div class="card-tags">
                <?php foreach ($tags as $tag): ?>
                <span class="card-tag"><?php echo htmlspecialchars($tag); ?></span>
                <?php endforeach; ?>
            </div>
            <?php endif; ?>
        </div>
        
        <!-- Card Footer -->
        <div class="card-footer">
            <a href="<?php echo $link; ?>" class="card-link">
                <span>View Details</span>
                <i class="fas fa-arrow-right"></i>
            </a>
        </div>
        
        <!-- Glow Effect -->
        <div class="card-glow"></div>
    </div>
</div>
