<?php
/**
 * Button Component
 * Reusable button dengan cyberpunk styling
 */
$text = $text ?? 'Button';
$type = $type ?? 'primary';
$icon = $icon ?? '';
$link = $link ?? '#';
$class = $class ?? '';
?>

<a href="<?php echo $link; ?>" class="cyber-btn cyber-btn-<?php echo $type; ?> <?php echo $class; ?>">
    <?php if ($icon): ?>
    <i class="<?php echo $icon; ?>"></i>
    <?php endif; ?>
    <span><?php echo htmlspecialchars($text); ?></span>
</a>
