/**
 * Cyber Security Portfolio - Parallax Effects
 * Parallax scrolling and depth effects
 */

function initParallax() {
    // Parallax for hero section
    const heroSection = document.querySelector('.cyber-hero');
    if (heroSection) {
        window.addEventListener('scroll', () => {
            const scrolled = window.pageYOffset;
            const heroContent = heroSection.querySelector('.hero-content');
            
            if (heroContent && scrolled < window.innerHeight) {
                heroContent.style.transform = `translateY(${scrolled * 0.3}px)`;
                heroContent.style.opacity = 1 - (scrolled / window.innerHeight) * 0.5;
            }
        });
    }
    
    // Parallax for floating particles
    const particles = document.querySelectorAll('.particle');
    particles.forEach((particle, index) => {
        window.addEventListener('scroll', () => {
            const scrolled = window.pageYOffset;
            const speed = 0.1 + (index * 0.05);
            particle.style.transform = `translateY(${scrolled * speed}px)`;
        });
    });
    
    // Parallax for cards
    const cards = document.querySelectorAll('.cyber-card');
    cards.forEach((card, index) => {
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    window.addEventListener('scroll', () => {
                        const rect = entry.boundingClientRect;
                        const scrolled = window.pageYOffset;
                        const speed = 0.05 + (index % 3) * 0.02;
                        card.style.transform = `translateY(${scrolled * speed}px)`;
                    });
                }
            });
        }, { threshold: 0.1 });
        
        observer.observe(card);
    });
}
