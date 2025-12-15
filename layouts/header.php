<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="<?php echo isset($pageDescription) ? $pageDescription : SITE_DESCRIPTION; ?>">
    <meta name="author" content="<?php echo SITE_AUTHOR; ?>">
    <meta name="keywords" content="cyber security, penetration testing, network security, exploit development, digital forensics, security consultant">
    
    <title><?php echo isset($pageTitle) ? $pageTitle : SITE_TITLE; ?></title>
    
    <!-- Cyberpunk CSS -->
    <link rel="stylesheet" href="<?php echo asset('css/main.css'); ?>">
    <link rel="stylesheet" href="<?php echo asset('css/animations.css'); ?>">
    
    <!-- Font Awesome for Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Google Fonts - Cyberpunk Style -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@400;500;600;700;800;900&family=Rajdhani:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- Favicon -->
    <link rel="icon" type="image/x-icon" href="<?php echo asset('images/favicon.ico'); ?>">
</head>
<body class="cyber-theme">
    <!-- Matrix Background Animation -->
    <canvas id="matrix-canvas"></canvas>
    
    <!-- Scanline Effect -->
    <div class="scanlines"></div>
    
    <!-- Glitch Overlay -->
    <div class="glitch-overlay"></div>
    
    <!-- Main Container -->
    <div class="main-container">
        <?php includeComponent('navbar', ['currentPage' => $currentPage ?? 'home']); ?>
        
        <!-- Main Content Wrapper -->
        <main class="main-content">
