// ============================================================
// 1. REGISTER GSAP PLUGINS
// ============================================================
gsap.registerPlugin(ScrollTrigger);


// ============================================================
// 2. LOADER WITH 3D SPINNER + GSAP
// ============================================================
document.addEventListener('DOMContentLoaded', () => {
    const loader = document.getElementById('loader-overlay');
    const spinner = document.querySelector('.spinner');

    // Animate spinner entrance
    const tl = gsap.timeline({
        defaults: { ease: 'power3.out' }
    });

    tl.fromTo(spinner, 
        { scale: 0.3, opacity: 0, rotation: 0 },
        { scale: 1, opacity: 1, rotation: 360, duration: 1.2, ease: 'back.out(1.7)' }
    )
    .to(spinner, {
        scale: 1.05,
        duration: 0.6,
        yoyo: true,
        repeat: 1,
        ease: 'sine.inOut'
    }, '-=0.3');

    // Simulate loading time (min 2.5s, max 4s)
    const loadTime = 2500 + Math.random() * 1500;

    setTimeout(() => {
        gsap.to(loader, {
            opacity: 0,
            duration: 0.9,
            ease: 'power2.inOut',
            onComplete: () => {
                loader.classList.add('loader-hidden');
                animateBannerText();
                animateCounters();
            }
        });

        gsap.to(spinner, {
            scale: 0.5,
            opacity: 0,
            duration: 0.7,
            ease: 'power2.in'
        });
    }, loadTime);
});


// ============================================================
// 3. BANNER TEXT – LETTER-BY-LETTER REVEAL
// ============================================================
function animateBannerText() {
    // Target all heading texts in banner
    const headings = document.querySelectorAll('.banner .web-title');
    
    headings.forEach((heading, idx) => {
        const text = heading.textContent.trim();
        const chars = text.split('');
        
        // Clear original text
        heading.textContent = '';
        
        // Wrap each character in a span
        chars.forEach((char, i) => {
            const span = document.createElement('span');
            span.textContent = char === ' ' ? '\u00A0' : char;
            span.style.display = 'inline-block';
            span.style.opacity = '0';
            span.style.transform = 'translateX(-20px)';
            span.style.filter = 'blur(4px)';
            heading.appendChild(span);
        });
        
        // Animate each character with stagger
        const spans = heading.querySelectorAll('span');
        gsap.fromTo(spans, 
            {
                opacity: 0,
                x: -30,
                filter: 'blur(6px)',
                rotationY: 90
            },
            {
                opacity: 1,
                x: 0,
                filter: 'blur(0px)',
                rotationY: 0,
                duration: 0.6,
                ease: 'power3.out',
                stagger: 0.04,
                delay: idx * 0.15,
                overwrite: 'auto'
            }
        );
    });
}


// ============================================================
// 4. COUNTER ANIMATION (Years, Projects, Clients)
// ============================================================
function animateCounters() {
    const counters = document.querySelectorAll('.counter-box .counter');
    
    counters.forEach(counter => {
        const target = parseInt(counter.textContent);
        const obj = { val: 0 };
        
        gsap.to(obj, {
            val: target,
            duration: 2.2,
            ease: 'power3.out',
            scrollTrigger: {
                trigger: counter.closest('.counter-box'),
                start: 'top 100%',
                toggleActions: 'play none none none'
            },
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
// 5. STICKY HEADER – FIXED SCROLLTRIGGER
// ============================================================
const header = document.querySelector('.header');

// Set initial state
gsap.set(header, {
    y: 0,
    opacity: 1,
    scale: 1
});

// Create ScrollTrigger for sticky header
ScrollTrigger.create({
    trigger: document.body,
    start: '120px top',
    onEnter: () => {
        header.classList.add('sticky');
        gsap.fromTo(header,
            {
                y: -80,
                opacity: 0,
                scale: 0.97
            },
            {
                y: 0,
                opacity: 1,
                scale: 1,
                duration: 0.7,
                ease: 'power4.out',
                clearProps: 'transform'
            }
        );
    },
    onLeaveBack: () => {
        // Animate out before removing sticky
        gsap.to(header, {
            y: -80,
            opacity: 0,
            scale: 0.97,
            duration: 0.4,
            ease: 'power2.in',
            onComplete: () => {
                header.classList.remove('sticky');
                gsap.set(header, { clearProps: 'all' });
                // Reset to original position
                gsap.set(header, {
                    y: 0,
                    opacity: 1,
                    scale: 1
                });
            }
        });
    }
});

// Force a refresh after load
window.addEventListener('load', () => {
    ScrollTrigger.refresh();
});


// ============================================================
// 6. BANNER MOUSE-TRAIL (your original code, kept intact)
// ============================================================
const banner = document.querySelector('.banner');
const images = gsap.utils.toArray('.brand-trail');

let index = 0;
let gap = 80;
let mouse = { x: 0, y: 0 };
let last = { x: 0, y: 0 };

if (banner) {
    banner.addEventListener('mousemove', function (e) {
        const rect = banner.getBoundingClientRect();
        mouse.x = e.clientX - rect.left;
        mouse.y = e.clientY - rect.top;
        const distance = Math.hypot(mouse.x - last.x, mouse.y - last.y);
        if (distance > gap) {
            showImage(mouse.x, mouse.y);
            last.x = mouse.x;
            last.y = mouse.y;
        }
    });
}

function showImage(x, y) {
    const img = images[index % images.length];
    gsap.killTweensOf(img);
    gsap.set(img, {
        x: x,
        y: y,
        xPercent: -50,
        yPercent: -50,
        scale: 0.5,
        rotation: gsap.utils.random(-20, 20),
        opacity: 1
    });
    gsap.timeline()
        .fromTo(img, {
            scale: 0.6,
            opacity: 0,
            filter: 'blur(8px)'
        }, {
            scale: 1,
            opacity: 1,
            filter: 'blur(0px)',
            duration: 0.4,
            ease: 'power3.out'
        })
        .to(img, {
            y: '-=30',
            opacity: 0,
            filter: 'blur(8px)',
            duration: 1,
            ease: 'power2.out'
        });
    index++;
}


// ============================================================
// 7. VIDEO PLAYER (your original code, kept intact)
// ============================================================
document.querySelectorAll('.video-wrapper').forEach(wrapper => {
    const video = wrapper.querySelector('.custom-video');
    const overlay = wrapper.querySelector('.video-overlay');
    const icon = overlay.querySelector('i');

    function updateIcon() {
        if (video.paused) {
            icon.classList.remove('fa-pause');
            icon.classList.add('fa-play');
            overlay.classList.remove('hide');
        } else {
            icon.classList.remove('fa-play');
            icon.classList.add('fa-pause');
            setTimeout(() => {
                if (!video.paused) {
                    overlay.classList.add('hide');
                }
            }, 600);
        }
    }

    function toggleVideo() {
        document.querySelectorAll('.custom-video').forEach(v => {
            if (v !== video) {
                v.pause();
                const otherWrapper = v.closest('.video-wrapper');
                const otherOverlay = otherWrapper.querySelector('.video-overlay');
                const otherIcon = otherOverlay.querySelector('i');
                otherOverlay.classList.remove('hide');
                otherIcon.classList.remove('fa-pause');
                otherIcon.classList.add('fa-play');
            }
        });
        if (video.paused) {
            video.play();
        } else {
            video.pause();
        }
        updateIcon();
    }

    overlay.addEventListener('click', toggleVideo);
    video.addEventListener('click', toggleVideo);
    video.addEventListener('play', updateIcon);
    video.addEventListener('pause', updateIcon);
});


// ============================================================
// 8. PRICING SWIPER (your original code, kept intact)
// ============================================================
const swiperConfig = {
    slidesPerView: 1.1,
    spaceBetween: 18,
    pagination: { el: '.swiper-pagination', clickable: true },
    navigation: { nextEl: '.swiper-button-next', prevEl: '.swiper-button-prev' },
    breakpoints: {
        576: { slidesPerView: 1.3, spaceBetween: 18 },
        768: { slidesPerView: 2, spaceBetween: 20 },
        992: { slidesPerView: 2.5, spaceBetween: 22 },
        1200: { slidesPerView: 3, spaceBetween: 20 }
    }
};

const swipers = {};
document.querySelectorAll('.tab-pane').forEach((pane) => {
    const el = pane.querySelector('.pricing-swiper');
    if (el) {
        swipers[pane.id] = new Swiper(el, swiperConfig);
    }
});

document.querySelectorAll('button[data-bs-toggle="tab"]').forEach((tabBtn) => {
    tabBtn.addEventListener('shown.bs.tab', (e) => {
        const targetSelector = e.target.getAttribute('data-bs-target');
        const paneId = targetSelector.replace('#', '');
        if (swipers[paneId]) {
            swipers[paneId].update();
            swipers[paneId].slideTo(0, 0);
        }
    });
});


// ============================================================
// 9. BEST SECTION HOVER IMAGE (your original code, kept intact)
// ============================================================
gsap.set('.container img.swipeimage', { yPercent: -50, xPercent: -50 });

let firstEnter;

gsap.utils.toArray('.container-best').forEach((el) => {
    const image = el.querySelector('img.swipeimage');
    const setX = gsap.quickTo(image, 'x', { duration: 0.4, ease: 'power3' });
    const setY = gsap.quickTo(image, 'y', { duration: 0.4, ease: 'power3' });
    
    const align = (e) => {
        if (firstEnter) {
            setX(e.clientX, e.clientX);
            setY(e.clientY, e.clientY);
            firstEnter = false;
        } else {
            setX(e.clientX);
            setY(e.clientY);
        }
    };
    
    const startFollow = () => document.addEventListener('mousemove', align);
    const stopFollow = () => document.removeEventListener('mousemove', align);
    
    const fade = gsap.to(image, {
        autoAlpha: 1,
        ease: 'none',
        paused: true,
        duration: 0.1,
        onReverseComplete: stopFollow
    });

    el.addEventListener('mouseenter', (e) => {
        firstEnter = true;
        fade.play();
        startFollow();
        align(e);
    });

    el.addEventListener('mouseleave', () => fade.reverse());
});


// ============================================================
// 10. TESTIMONIAL SLIDER (your original code, kept intact)
// ============================================================
const testSlider = new Swiper('.testslider', {
    slidesPerView: 2.8,
    centeredSlides: true,
    spaceBetween: 80,
    loop: true,
    breakpoints: {
        320: { slidesPerView: 1.2 },
        768: { slidesPerView: 2.3 },
        1200: { slidesPerView: 2.8 }
    }
});


// ============================================================
// 11. PORTFOLIO SLIDER (your original code, kept intact)
// ============================================================
const portfolioSwiper = new Swiper('.portfolioSwiper', {
    slidesPerView: 9.9,
    spaceBetween: 10,
    loop: true,
    speed: 9000,
    allowTouchMove: false,
    autoplay: {
        delay: 0,
        disableOnInteraction: false,
        pauseOnMouseEnter: false
    },
    breakpoints: {
        320: { slidesPerView: 1.2 },
        768: { slidesPerView: 2.2 },
        1200: { slidesPerView: 9.6 }
    }
});