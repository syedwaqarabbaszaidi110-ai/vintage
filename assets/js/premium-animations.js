// ============================================================
// VINTAGE PREMIUM GSAP ANIMATIONS v2.0
// High-end agency-quality animations with full optimization
// ============================================================

// Register GSAP plugins
gsap.registerPlugin(ScrollTrigger);

// Store animation contexts for cleanup
const animationContexts = [];

// ============================================================
// 1. PREMIUM PRELOADER WITH PERCENTAGE COUNTER
// ============================================================

function createPremiumPreloader() {
    const loaderOverlay = document.getElementById('loader-overlay');
    if (!loaderOverlay) return;

    // Prevent scrolling during loading
    document.body.style.overflow = 'hidden';

    // Create percentage display
    const percentDisplay = document.createElement('div');
    percentDisplay.classList.add('loader-percent');
    percentDisplay.innerHTML = '<span class="percent-number">0</span><span class="percent-symbol">%</span>';
    loaderOverlay.appendChild(percentDisplay);

    const spinner = document.querySelector('.spinner');
    const percentNumber = document.querySelector('.percent-number');

    // Timeline for preloader sequence
    const preloaderTl = gsap.timeline();

    // 1. Spinner entrance with scale and rotation
    preloaderTl.fromTo(
        spinner,
        { scale: 0.3, opacity: 0, rotation: 0 },
        { 
            scale: 1, 
            opacity: 1, 
            rotation: 360, 
            duration: 1.2, 
            ease: 'back.out(1.7)' 
        },
        0
    );

    // 2. Percentage counter animation (0% to 100%)
    const counterObj = { value: 0 };
    preloaderTl.to(
        counterObj,
        {
            value: 100,
            duration: 3,
            ease: 'power2.inOut',
            onUpdate: () => {
                percentNumber.textContent = Math.floor(counterObj.value);
            }
        },
        0.2
    );

    // 3. Spinner pulse animation
    preloaderTl.to(
        spinner,
        {
            scale: 1.08,
            duration: 0.4,
            yoyo: true,
            repeat: 2,
            ease: 'sine.inOut'
        },
        1
    );

    // 4. Complete preloader sequence
    return new Promise((resolve) => {
        setTimeout(() => {
            // Animate counter to 100%
            gsap.to(counterObj, {
                value: 100,
                duration: 0.5,
                ease: 'power2.out',
                onComplete: () => {
                    percentNumber.textContent = '100';
                }
            });

            // Wait 0.5s then fade out
            setTimeout(() => {
                gsap.to(loaderOverlay, {
                    opacity: 0,
                    duration: 0.8,
                    ease: 'power2.inOut',
                    onComplete: () => {
                        loaderOverlay.classList.add('loader-hidden');
                        document.body.style.overflow = 'auto';
                        resolve();
                    }
                });

                // Spinner exits
                gsap.to(spinner, {
                    scale: 0.5,
                    opacity: 0,
                    rotation: 720,
                    duration: 0.8,
                    ease: 'power2.in'
                });

                // Percentage fades out
                gsap.to(percentDisplay, {
                    opacity: 0,
                    y: -20,
                    duration: 0.8,
                    ease: 'power2.in'
                });
            }, 300);
        }, 3500);
    });
}

// ============================================================
// 2. PAGE REVEAL ANIMATION (After Preloader)
// ============================================================

function animatePageReveal() {
    const wrapper = document.querySelector('.wrapper');
    if (!wrapper) return;

    gsap.fromTo(
        wrapper,
        { opacity: 0, y: 30 },
        { 
            opacity: 1, 
            y: 0, 
            duration: 1, 
            ease: 'power3.out' 
        }
    );
}

// ============================================================
// 3. BANNER TEXT - PREMIUM LETTER-BY-LETTER REVEAL
// ============================================================

function animateBannerTextPremium() {
    const headings = document.querySelectorAll('.banner .web-title');
    
    headings.forEach((heading, idx) => {
        const text = heading.textContent.trim();
        const chars = text.split('');
        
        heading.textContent = '';
        
        chars.forEach((char) => {
            const span = document.createElement('span');
            span.textContent = char === ' ' ? '\u00A0' : char;
            span.style.display = 'inline-block';
            heading.appendChild(span);
        });
        
        const spans = heading.querySelectorAll('span');
        gsap.fromTo(
            spans,
            {
                opacity: 0,
                x: -40,
                y: 20,
                rotationY: 90,
                filter: 'blur(8px)'
            },
            {
                opacity: 1,
                x: 0,
                y: 0,
                rotationY: 0,
                filter: 'blur(0px)',
                duration: 0.7,
                ease: 'power4.out',
                stagger: 0.05,
                delay: idx * 0.15
            }
        );
    });
}

// ============================================================
// 4. COUNTER ANIMATION WITH SCROLL TRIGGER
// ============================================================

function animateCountersScroll() {
    const counters = document.querySelectorAll('.counter-box .counter');
    
    counters.forEach((counter, idx) => {
        const target = parseInt(counter.textContent);
        const counterBox = counter.closest('.counter-box');
        
        const obj = { val: 0 };
        
        gsap.to(obj, {
            val: target,
            duration: 2.5,
            ease: 'power3.out',
            scrollTrigger: {
                trigger: counterBox,
                start: 'top 80%',
                toggleActions: 'play none none none'
            },
            delay: idx * 0.1,
            onUpdate: () => {
                counter.textContent = Math.floor(obj.val) + '+';
            },
            onComplete: () => {
                counter.textContent = target + '+';
            }
        });
    });
}

// ============================================================
// 5. SCROLL ANIMATIONS - FADE UP REVEALS WITH STAGGER
// ============================================================

function initScrollAnimations() {
    const ctx = gsap.context(() => {
        // Section reveals with fade-up
        const sections = document.querySelectorAll('section');
        
        sections.forEach((section, idx) => {
            // Skip banner section (already animated)
            if (section.classList.contains('banner')) return;
            
            gsap.fromTo(
                section,
                { opacity: 0, y: 60 },
                {
                    opacity: 1,
                    y: 0,
                    duration: 1,
                    ease: 'power3.out',
                    scrollTrigger: {
                        trigger: section,
                        start: 'top 85%',
                        toggleActions: 'play none none none',
                        markers: false
                    }
                }
            );
        });

        // Heading animations - bottom to top
        const headings = gsap.utils.toArray('h2.web-title, h3.web-title');
        
        headings.forEach((heading) => {
            if (heading.closest('.banner')) return;
            
            gsap.fromTo(
                heading,
                { opacity: 0, y: 50, rotationX: -20 },
                {
                    opacity: 1,
                    y: 0,
                    rotationX: 0,
                    duration: 1,
                    ease: 'power3.out',
                    scrollTrigger: {
                        trigger: heading,
                        start: 'top 85%',
                        toggleActions: 'play none none none'
                    }
                }
            );
        });

        // Paragraph animations with stagger
        const sections_with_paragraphs = document.querySelectorAll('section > div');
        
        sections_with_paragraphs.forEach((section) => {
            const paragraphs = section.querySelectorAll('p:not(.spinner p)');
            
            if (paragraphs.length > 0) {
                gsap.fromTo(
                    paragraphs,
                    { opacity: 0, y: 30 },
                    {
                        opacity: 1,
                        y: 0,
                        duration: 0.8,
                        ease: 'power3.out',
                        stagger: 0.15,
                        scrollTrigger: {
                            trigger: section,
                            start: 'top 85%',
                            toggleActions: 'play none none none'
                        }
                    }
                );
            }
        });
    });

    animationContexts.push(ctx);
}

// ============================================================
// 6. IMAGE REVEAL ANIMATIONS
// ============================================================

function initImageAnimations() {
    const ctx = gsap.context(() => {
        // Image elements with reveal effect
        const images = gsap.utils.toArray('img');
        
        images.forEach((img) => {
            // Skip logo
            if (img.closest('.site-logo')) return;
            
            // Create wrapper for image reveal effect
            const parent = img.parentElement;
            parent.style.overflow = 'hidden';
            
            gsap.fromTo(
                img,
                {
                    opacity: 0,
                    scale: 1.2,
                    filter: 'blur(10px)'
                },
                {
                    opacity: 1,
                    scale: 1,
                    filter: 'blur(0px)',
                    duration: 1.2,
                    ease: 'power3.out',
                    scrollTrigger: {
                        trigger: img,
                        start: 'top 90%',
                        toggleActions: 'play none none none'
                    }
                }
            );

            // Image zoom on scroll
            gsap.to(img, {
                scale: 1.05,
                duration: 0.8,
                ease: 'power2.inOut',
                scrollTrigger: {
                    trigger: img,
                    start: 'top center',
                    end: 'bottom center',
                    scrub: 0.5,
                    markers: false
                }
            });
        });
    });

    animationContexts.push(ctx);
}

// ============================================================
// 7. PREMIUM HOVER EFFECTS - MAGNETIC BUTTONS
// ============================================================

function initMagneticButtons() {
    const buttons = document.querySelectorAll('.hover-btn, .hover-btn-2');
    
    buttons.forEach((btn) => {
        let mouseX = 0;
        let mouseY = 0;
        let btnRect = btn.getBoundingClientRect();

        // Update button position on mouse enter
        btn.addEventListener('mouseenter', () => {
            btnRect = btn.getBoundingClientRect();
        });

        // Magnetic follow effect
        btn.addEventListener('mousemove', (e) => {
            mouseX = e.clientX - btnRect.left - btnRect.width / 2;
            mouseY = e.clientY - btnRect.top - btnRect.height / 2;

            const distance = Math.sqrt(mouseX * mouseX + mouseY * mouseY);
            const maxDistance = 80;

            if (distance < maxDistance) {
                const magnetX = (mouseX / maxDistance) * 15;
                const magnetY = (mouseY / maxDistance) * 15;

                gsap.to(btn, {
                    x: magnetX,
                    y: magnetY,
                    duration: 0.3,
                    ease: 'power2.out',
                    overwrite: 'auto'
                });
            }
        });

        // Reset on mouse leave
        btn.addEventListener('mouseleave', () => {
            gsap.to(btn, {
                x: 0,
                y: 0,
                duration: 0.5,
                ease: 'elastic.out(1, 0.4)',
                overwrite: 'auto'
            });
        });

        // Scale and lift effect
        btn.addEventListener('mouseenter', () => {
            gsap.to(btn, {
                scale: 1.08,
                boxShadow: '0 20px 40px rgba(255, 116, 116, 0.3)',
                duration: 0.4,
                ease: 'power2.out',
                overwrite: 'auto'
            });
        });

        btn.addEventListener('mouseleave', () => {
            gsap.to(btn, {
                scale: 1,
                boxShadow: '0 0px 0px rgba(255, 116, 116, 0)',
                duration: 0.4,
                ease: 'power2.out',
                overwrite: 'auto'
            });
        });
    });
}

// ============================================================
// 8. CARD ANIMATIONS - SCALE AND LIFT
// ============================================================

function initCardAnimations() {
    const cards = document.querySelectorAll('.package-item, .discover-main, .video-wrapper');
    
    cards.forEach((card) => {
        // Set initial state
        gsap.set(card, {
            transformOrigin: 'center center'
        });

        // Entrance animation
        gsap.fromTo(
            card,
            { opacity: 0, y: 40, scale: 0.95 },
            {
                opacity: 1,
                y: 0,
                scale: 1,
                duration: 0.8,
                ease: 'power3.out',
                scrollTrigger: {
                    trigger: card,
                    start: 'top 90%',
                    toggleActions: 'play none none none'
                }
            }
        );

        // Hover lift and scale
        card.addEventListener('mouseenter', () => {
            gsap.to(card, {
                y: -15,
                scale: 1.04,
                boxShadow: '0 40px 80px rgba(0, 0, 0, 0.15)',
                duration: 0.5,
                ease: 'power3.out',
                overwrite: 'auto'
            });
        });

        card.addEventListener('mouseleave', () => {
            gsap.to(card, {
                y: 0,
                scale: 1,
                boxShadow: '0 0px 0px rgba(0, 0, 0, 0)',
                duration: 0.5,
                ease: 'power3.out',
                overwrite: 'auto'
            });
        });
    });
}

// ============================================================
// 9. IMAGE HOVER ZOOM EFFECTS
// ============================================================

function initImageHoverZoom() {
    const images = document.querySelectorAll('img');
    
    images.forEach((img) => {
        // Skip certain images
        if (img.closest('.site-logo') || img.closest('.header') || img.closest('.footer')) return;

        const parent = img.parentElement;
        parent.style.overflow = 'hidden';
        parent.style.position = 'relative';

        img.addEventListener('mouseenter', () => {
            gsap.to(img, {
                scale: 1.12,
                duration: 0.6,
                ease: 'power2.out',
                overwrite: 'auto'
            });
        });

        img.addEventListener('mouseleave', () => {
            gsap.to(img, {
                scale: 1,
                duration: 0.6,
                ease: 'power2.out',
                overwrite: 'auto'
            });
        });
    });
}

// ============================================================
// 10. PARALLAX EFFECTS FOR DECORATIVE ELEMENTS
// ============================================================

function initParallaxEffects() {
    const ctx = gsap.context(() => {
        // Parallax for brand trail images
        const brandTrails = document.querySelectorAll('.brand-trail');
        
        brandTrails.forEach((trail, idx) => {
            const speed = (idx % 3) * 0.5 + 0.3;
            
            gsap.to(trail, {
                y: () => ({
                    value: window.innerHeight * speed,
                    base: 0
                }),
                ease: 'none',
                scrollTrigger: {
                    trigger: document.body,
                    start: 'top top',
                    end: 'bottom bottom',
                    scrub: 0.6,
                    markers: false
                }
            });
        });

        // Floating animation for decorative elements
        const floatingElements = document.querySelectorAll('[class*="Ellipse"]');
        
        floatingElements.forEach((element) => {
            gsap.to(element, {
                y: -20,
                duration: 4,
                ease: 'sine.inOut',
                repeat: -1,
                yoyo: true
            });
        });
    });

    animationContexts.push(ctx);
}

// ============================================================
// 11. STICKY HEADER ANIMATIONS
// ============================================================

function initStickyHeaderAnimations() {
    const header = document.querySelector('.header');
    if (!header) return;

    const ctx = gsap.context(() => {
        gsap.set(header, { y: 0, opacity: 1 });

        ScrollTrigger.create({
            trigger: document.body,
            start: 'top 0',
            end: 'bottom bottom',
            onUpdate: (self) => {
                const scrollVelocity = self.getVelocity();
                
                if (self.getDirection() === -1 && self.isDragging() === false) {
                    // Scrolling up
                    gsap.to(header, {
                        y: 0,
                        opacity: 1,
                        duration: 0.3,
                        ease: 'power2.out',
                        overwrite: 'auto'
                    });
                } else if (scrollVelocity < -500) {
                    // Fast scroll down
                    gsap.to(header, {
                        y: -100,
                        opacity: 0,
                        duration: 0.3,
                        ease: 'power2.in',
                        overwrite: 'auto'
                    });
                }
            }
        });
    });

    animationContexts.push(ctx);
}

// ============================================================
// 12. VIDEO OVERLAY ANIMATIONS
// ============================================================

function initVideoOverlayAnimations() {
    const videoWrappers = document.querySelectorAll('.video-wrapper');
    
    videoWrappers.forEach((wrapper) => {
        const overlay = wrapper.querySelector('.video-overlay');
        if (!overlay) return;

        wrapper.addEventListener('mouseenter', () => {
            gsap.to(overlay, {
                backgroundColor: 'rgba(255, 116, 116, 0.8)',
                backdropFilter: 'blur(8px)',
                duration: 0.4,
                ease: 'power2.out'
            });

            gsap.to(overlay.querySelector('i'), {
                scale: 1.3,
                duration: 0.4,
                ease: 'power2.out'
            });
        });

        wrapper.addEventListener('mouseleave', () => {
            gsap.to(overlay, {
                backgroundColor: 'rgba(0, 0, 0, 0.3)',
                backdropFilter: 'blur(0px)',
                duration: 0.4,
                ease: 'power2.out'
            });

            gsap.to(overlay.querySelector('i'), {
                scale: 1,
                duration: 0.4,
                ease: 'power2.out'
            });
        });
    });
}

// ============================================================
// 13. SWIPER ANIMATIONS
// ============================================================

function initSwiperAnimations() {
    const swipers = document.querySelectorAll('.swiper');
    
    swipers.forEach((swiperEl) => {
        const slides = swiperEl.querySelectorAll('.swiper-slide');
        
        slides.forEach((slide) => {
            const slideContent = slide.querySelector('[class*="item"]');
            
            if (slideContent) {
                gsap.fromTo(
                    slideContent,
                    { opacity: 0, scale: 0.95 },
                    {
                        opacity: 1,
                        scale: 1,
                        duration: 0.6,
                        ease: 'power3.out',
                        scrollTrigger: {
                            trigger: slideContent,
                            start: 'top 90%',
                            toggleActions: 'play none none none'
                        }
                    }
                );
            }
        });
    });
}

// ============================================================
// 14. INITIALIZE ALL ANIMATIONS
// ============================================================

async function initializePremiumAnimations() {
    try {
        // Step 1: Show preloader with percentage
        await createPremiumPreloader();

        // Step 2: Reveal page
        animatePageReveal();

        // Step 3: Animate banner text
        animateBannerTextPremium();

        // Step 4: Animate counters
        animateCountersScroll();

        // Step 5: Initialize scroll-based animations
        initScrollAnimations();

        // Step 6: Image animations
        initImageAnimations();

        // Step 7: Magnetic button hover
        initMagneticButtons();

        // Step 8: Card animations
        initCardAnimations();

        // Step 9: Image hover zoom
        initImageHoverZoom();

        // Step 10: Parallax effects
        initParallaxEffects();

        // Step 11: Sticky header
        initStickyHeaderAnimations();

        // Step 12: Video overlays
        initVideoOverlayAnimations();

        // Step 13: Swiper animations
        initSwiperAnimations();

        // Refresh ScrollTrigger after all animations loaded
        ScrollTrigger.refresh();

        console.log('✓ Premium GSAP animations initialized successfully');

    } catch (error) {
        console.error('Animation initialization error:', error);
    }
}

// ============================================================
// 15. WINDOW RESIZE & RESPONSIVE HANDLING
// ============================================================

let resizeTimer;

window.addEventListener('resize', () => {
    clearTimeout(resizeTimer);
    resizeTimer = setTimeout(() => {
        ScrollTrigger.getAll().forEach(trigger => {
            trigger.refresh();
        });
        console.log('✓ Animations refreshed on resize');
    }, 250);
});

// ============================================================
// 16. CLEANUP ON PAGE UNLOAD
// ============================================================

window.addEventListener('beforeunload', () => {
    animationContexts.forEach(ctx => {
        ctx.revert();
    });
    ScrollTrigger.getAll().forEach(trigger => trigger.kill());
});

// ============================================================
// 17. AUTO-INIT ON DOM READY
// ============================================================

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initializePremiumAnimations);
} else {
    initializePremiumAnimations();
}

// Export for external use if needed
window.PremiumAnimations = {
    initialize: initializePremiumAnimations,
    cleanup: () => {
        animationContexts.forEach(ctx => ctx.revert());
        ScrollTrigger.getAll().forEach(trigger => trigger.kill());
    }
};
