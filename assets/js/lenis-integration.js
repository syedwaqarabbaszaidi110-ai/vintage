// ============================================================
// LENIS SMOOTH SCROLL INTEGRATION
// Integrates Lenis smooth scroll with GSAP ScrollTrigger
// ============================================================

/**
 * Initialize Lenis smooth scroll
 * Works seamlessly with GSAP ScrollTrigger
 */
function initializeLenisScroll() {
    // Check if Lenis is available
    if (typeof Lenis === 'undefined') {
        console.warn('Lenis library not loaded. Smooth scroll disabled.');
        return;
    }

    const lenis = new Lenis({
        duration: 1.2,
        easing: (t) => Math.min(1, 1.001 - Math.pow(2, -10 * t)),
        direction: 'vertical',
        gestureDirection: 'vertical',
        smooth: true,
        mouseMultiplier: 1,
        smoothTouch: false,
        touchMultiplier: 2,
        infinite: false,
    });

    // Update ScrollTrigger when Lenis scrolls
    lenis.on('scroll', ScrollTrigger.update);

    // Integrate Lenis with GSAP ticker
    gsap.ticker.add((time) => {
        lenis.raf(time * 1000);
    });

    // Disable GSAP ticker default behavior
    gsap.ticker.lagSmoothing(0);

    console.log('✓ Lenis smooth scroll initialized and integrated with ScrollTrigger');

    return lenis;
}

/**
 * Scroll to element smoothly
 * @param {Element|string} target - Element or selector
 * @param {number} offset - Offset from top in pixels
 */
function scrollToElement(target, offset = 0) {
    if (typeof Lenis === 'undefined') {
        console.warn('Lenis not available. Using default scroll.');
        const element = typeof target === 'string' ? document.querySelector(target) : target;
        if (element) {
            element.scrollIntoView({ behavior: 'smooth' });
        }
        return;
    }

    const element = typeof target === 'string' ? document.querySelector(target) : target;
    if (!element) return;

    const targetScroll = element.offsetTop - offset;
    
    if (window.lenisInstance) {
        window.lenisInstance.scrollTo(targetScroll, {
            duration: 1.5,
            easing: (t) => Math.min(1, 1.001 - Math.pow(2, -10 * t))
        });
    }
}

/**
 * Export Lenis instance globally
 */
window.initLenisScroll = function() {
    window.lenisInstance = initializeLenisScroll();
    window.scrollToElement = scrollToElement;
    return window.lenisInstance;
};

// Auto-initialize when Lenis is loaded
if (typeof window !== 'undefined') {
    // Check if Lenis script is loaded, if not wait for it
    const checkLenis = () => {
        if (typeof Lenis !== 'undefined') {
            window.initLenisScroll();
        } else {
            // Retry after a short delay
            setTimeout(checkLenis, 100);
        }
    };

    // Give scripts time to load
    document.addEventListener('DOMContentLoaded', () => {
        setTimeout(checkLenis, 500);
    });

    // Also try immediately in case DOM is already loaded
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', () => {
            setTimeout(checkLenis, 500);
        });
    } else {
        setTimeout(checkLenis, 500);
    }
}
