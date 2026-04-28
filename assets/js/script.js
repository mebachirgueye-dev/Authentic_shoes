document.addEventListener('DOMContentLoaded', () => {
    // ── Navbar state (hero / scrolled / white) ──
    const header = document.getElementById('siteHeader');
    const hero = document.querySelector('.hero');

    function updateHeader() {
        if (!header) return;
        const scrollY = window.scrollY;
        const isScrolled = scrollY > 20;

        // Mode "scrolled" (fond blanc, accent doré)
        header.classList.toggle('scrolled', isScrolled);

        // Mode "on-hero" (sur l'image de fond, navbar blanche/transparente)
        let onHero = false;
        if (hero) {
            const heroBottom = hero.getBoundingClientRect().bottom;
            onHero = heroBottom > 80; // header height
        }
        header.classList.toggle('on-hero', onHero && !isScrolled);
    }

    if (header) {
        window.addEventListener('scroll', updateHeader);
        updateHeader(); // init
    }

    // ── Mobile menu toggle ──
    const menuToggle = document.getElementById('menuToggle');
    const mainNav = document.getElementById('mainNav');

    if (menuToggle && mainNav) {
        menuToggle.addEventListener('click', () => {
            mainNav.classList.toggle('open');
        });
    }

    // ── Cart counter ──
    let cartCount = 0;
    const cartCountEl = document.getElementById('cartCount');

    function updateCart() {
        if (cartCountEl) {
            cartCountEl.textContent = cartCount;
            cartCountEl.style.transform = 'scale(1.3)';
            setTimeout(() => {
                cartCountEl.style.transform = 'scale(1)';
            }, 200);
        }
    }

    document.querySelectorAll('.add-to-cart').forEach(btn => {
        btn.addEventListener('click', (e) => {
            e.preventDefault();
            e.stopPropagation();
            cartCount++;
            updateCart();
            const originalText = btn.textContent;
            btn.textContent = 'Ajouté !';
            setTimeout(() => {
                btn.textContent = originalText;
            }, 1500);
        });
    });

    // ── Scroll animations (Intersection Observer) ──
    const revealEls = document.querySelectorAll('.reveal');
    if (revealEls.length > 0) {
        const observerOptions = {
            root: null,
            rootMargin: '0px',
            threshold: 0.08
        };

        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('visible');
                    observer.unobserve(entry.target);
                }
            });
        }, observerOptions);

        revealEls.forEach(el => observer.observe(el));
    }

    // ── Smooth anchor scroll ──
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function (e) {
            const href = this.getAttribute('href');
            if (href.length > 1) {
                const target = document.querySelector(href);
                if (target) {
                    e.preventDefault();
                    target.scrollIntoView({ behavior: 'smooth' });
                }
            }
        });
    });
});

