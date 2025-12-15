        </main>
        
        <?php includeComponent('footer'); ?>
    </div>
    
    <!-- Scroll to Top Button -->
    <button id="scrollTop" class="scroll-top-btn" aria-label="Scroll to top">
        <i class="fas fa-arrow-up"></i>
    </button>
    
    <!-- Cyberpunk JavaScript -->
    <script src="<?php echo asset('js/main.js'); ?>"></script>
    <script src="<?php echo asset('js/animations.js'); ?>"></script>
    <script src="<?php echo asset('js/matrix.js'); ?>"></script>
    <script src="<?php echo asset('js/parallax.js'); ?>"></script>
    
    <!-- Initialize on page load -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Initialize all interactive features
            initScrollTop();
            initParallax();
            initMatrix();
            initTypingEffect();
            init3DCards();
            initGlowEffects();
        });
    </script>
</body>
</html>
