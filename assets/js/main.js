document.addEventListener('DOMContentLoaded', () => {
    /* ==================== THEME TOGGLE ==================== */
    if (window.ThemeManager) {
        window.ThemeManager.setupListeners();
    }

    /* ==================== LANGUAGE MENU ==================== */
    const langMenu = document.querySelector('.lang-menu');
    if (langMenu) {
        const langButton = langMenu.querySelector('button');
        if (langButton) {
            langButton.addEventListener('click', (e) => {
                e.stopPropagation();
                langMenu.classList.toggle('open');
            });
            document.addEventListener('click', (e) => {
                if (!langMenu.contains(e.target)) {
                    langMenu.classList.remove('open');
                }
            });
        }
    }

    /* ==================== MOBILE MENU ==================== */
    const menuToggle = document.getElementById('menu-toggle');
    const navLinks = document.getElementById('nav-links');
    if (menuToggle && navLinks) {
        menuToggle.addEventListener('click', (e) => {
            e.stopPropagation();
            const isOpen = navLinks.classList.toggle('open');
            menuToggle.classList.toggle('open', isOpen);
            menuToggle.setAttribute('aria-expanded', isOpen);
        });

        navLinks.querySelectorAll('a').forEach(link => {
            link.addEventListener('click', () => {
                navLinks.classList.remove('open');
                menuToggle.classList.remove('open');
                menuToggle.setAttribute('aria-expanded', 'false');
            });
        });

        document.addEventListener('click', (e) => {
            if (!navLinks.contains(e.target) && !menuToggle.contains(e.target)) {
                navLinks.classList.remove('open');
                menuToggle.classList.remove('open');
                menuToggle.setAttribute('aria-expanded', 'false');
            }
        });
    }

    /* ==================== SCROLL ANIMATIONS ==================== */
    function initPage() {
    const observerOptions = {
        threshold: 0.1,
        rootMargin: '0px 0px -50px 0px'
    };

    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('fade-in');
                observer.unobserve(entry.target);
            }
        });
    }, observerOptions);

    const animateElements = document.querySelectorAll('.bento-card, .work-card, .toolkit-card, .guestbook-form-card');
    animateElements.forEach((el, index) => {
        el.classList.add('fade-in-up');
        el.style.animationDelay = `${index * 50}ms`;
        observer.observe(el);
    });

    /* ==================== SECTION LINKS ANIMATION ==================== */
    const sectionLinks = document.querySelectorAll('.sections-links a, .index-section-link');

    sectionLinks.forEach(link => {
        link.addEventListener('mouseenter', (e) => {
            e.currentTarget.style.transition = 'transform 0.2s ease, opacity 0.2s ease';
            e.currentTarget.style.transform = 'translateX(6px)';
        });

        link.addEventListener('mouseleave', (e) => {
            e.currentTarget.style.transform = 'translateX(0px)';
        });
    });

    /* ==================== BREADCRUMBS ==================== */
    const pagePath = window.location.pathname;
    const currentPageData = document.body.getAttribute('data-page');
    
    const pageTitles = {
        'index': 'Inicio',
        'profile': 'Perfil',
        'work': 'Trabajos',
        'toolkit': 'Herramientas',
        'guestbook': 'Visitas',
        'cd-archive': 'CD Archive'
    };

    const pageTitle = document.querySelector('.work-title, .profile-sticky-title, .toolkit-title, .guestbook-title, .cd-title');
    if (currentPageData && currentPageData !== 'index' && pageTitle) {
        const mainContent = document.querySelector('.site-content');
        const existingBreadcrumb = mainContent?.querySelector('.breadcrumbs');
        
        if (mainContent && !existingBreadcrumb) {
            const breadcrumb = document.createElement('nav');
            breadcrumb.className = 'breadcrumbs';
            breadcrumb.innerHTML = `
                <a href="index.php"><i class="fas fa-home" style="margin-right: 0.3rem;"></i>home</a>
                <span class="separator">/</span>
                <span class="current">${pageTitle ? pageTitle.textContent.trim() : (pageTitles[currentPageData] || currentPageData)}</span>
            `;
            mainContent.insertBefore(breadcrumb, mainContent.firstChild);
        }
    }
    }

    // nav.js la vuelve a llamar tras cambiar el contenido sin recargar
    window.initPage = initPage;
    initPage();
});