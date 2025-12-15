/**
 * Cyber Security Portfolio - Animations JavaScript
 * Advanced animations and effects
 */

/**
 * Initialize Typing Effect
 */
function initTypingEffect() {
    const typingElement = document.getElementById('typingText');
    
    if (!typingElement) return;
    
    const texts = [
        'Penetration Tester',
        'Security Consultant',
        'Exploit Developer',
        'Digital Forensics Expert',
        'Network Security Specialist'
    ];
    
    let textIndex = 0;
    let charIndex = 0;
    let isDeleting = false;
    
    function typeText() {
        const currentText = texts[textIndex];
        
        if (isDeleting) {
            typingElement.textContent = currentText.substring(0, charIndex - 1);
            charIndex--;
        } else {
            typingElement.textContent = currentText.substring(0, charIndex + 1);
            charIndex++;
        }
        
        let typeSpeed = isDeleting ? 50 : 100;
        
        if (!isDeleting && charIndex === currentText.length) {
            typeSpeed = 2000;
            isDeleting = true;
        } else if (isDeleting && charIndex === 0) {
            isDeleting = false;
            textIndex = (textIndex + 1) % texts.length;
            typeSpeed = 500;
        }
        
        setTimeout(typeText, typeSpeed);
    }
    
    typeText();
}

/**
 * Initialize Scroll Animations
 */
function initScrollAnimations() {
    const animatedElements = document.querySelectorAll('.section-fade-in, .timeline-item');
    
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('visible');
            }
        });
    }, {
        threshold: 0.1,
        rootMargin: '0px 0px -100px 0px'
    });
    
    animatedElements.forEach(element => {
        observer.observe(element);
    });
}

/**
 * Initialize Glitch Effect
 */
function initGlitchEffect() {
    const glitchElements = document.querySelectorAll('.glitch');
    
    glitchElements.forEach(element => {
        setInterval(() => {
            element.style.animation = 'none';
            setTimeout(() => {
                element.style.animation = '';
            }, 10);
        }, 5000);
    });
}

/**
 * Initialize Particle Effects
 */
function initParticleEffects() {
    const particles = document.querySelectorAll('.particle');
    
    particles.forEach((particle, index) => {
        setInterval(() => {
            const randomX = Math.random() * 100;
            const randomY = Math.random() * 100;
            particle.style.left = randomX + '%';
            particle.style.top = randomY + '%';
        }, 3000 + (index * 500));
    });
}

// Initialize on load
document.addEventListener('DOMContentLoaded', function() {
    initScrollAnimations();
    initGlitchEffect();
    initParticleEffects();
});
