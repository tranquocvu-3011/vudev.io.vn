/**
 * VUDEV Header - JavaScript Module Premium
 * Theme, Language, Mobile Panel Slide
 */

document.addEventListener('DOMContentLoaded', () => {
    initThemeToggle();
    initLangToggle();
    initMobileMenu();
    initScrollEffect();
    setActiveMenu();
    initNavHighlight();
    initStoreModal();
});

/* ========== Theme Toggle (Dark / Light) ========== */
function initThemeToggle() {
    const toggleBtns = document.querySelectorAll('.theme-toggle');
    if (!toggleBtns.length) return;

    // Load saved theme
    const savedTheme = localStorage.getItem('vudev_theme') || 'light';
    document.documentElement.setAttribute('data-theme', savedTheme);

    toggleBtns.forEach(btn => {
        btn.addEventListener('click', () => {
            const currentTheme = document.documentElement.getAttribute('data-theme');
            const newTheme = currentTheme === 'dark' ? 'light' : 'dark';
            
            document.documentElement.setAttribute('data-theme', newTheme);
            localStorage.setItem('vudev_theme', newTheme);
        });
    });
}

/* ========== Language Toggle (EN / VI) ========== */
function initLangToggle() {
    const langBtns = document.querySelectorAll('.lang-toggle');
    if (!langBtns.length) return;

    const savedLang = localStorage.getItem('vudev_lang') || 'vi';
    
    langBtns.forEach(btn => {
        updateLangDisplay(btn, savedLang);
        btn.addEventListener('click', () => {
            const currentLang = btn.getAttribute('data-lang');
            const newLang = currentLang === 'vi' ? 'en' : 'vi';

            langBtns.forEach(b => updateLangDisplay(b, newLang));
            localStorage.setItem('vudev_lang', newLang);
            window.dispatchEvent(new CustomEvent('langChange', { detail: { lang: newLang } }));
        });
    });
}

function updateLangDisplay(btn, lang) {
    const langText = btn.querySelector('.lang-text');
    btn.setAttribute('data-lang', lang);
    if (langText) langText.textContent = lang.toUpperCase();
}

/* ========== Mobile Menu (Slide Panel) ========== */
function initMobileMenu() {
    const hamburger = document.getElementById('hamburgerBtn');
    const mobilePanel = document.getElementById('mobilePanel');
    const overlay = document.getElementById('mobileOverlay');
    const closeBtn = document.getElementById('closePanelBtn');

    if (!hamburger || !mobilePanel) return;

    hamburger.addEventListener('click', () => openMobileMenu(hamburger, mobilePanel, overlay));
    if (closeBtn) closeBtn.addEventListener('click', () => closeMobileMenu(hamburger, mobilePanel, overlay));

    if (overlay) {
        overlay.addEventListener('click', () => closeMobileMenu(hamburger, mobilePanel, overlay));
    }

    window.addEventListener('resize', () => {
        if (window.innerWidth > 860) closeMobileMenu(hamburger, mobilePanel, overlay);
    });
}

function openMobileMenu(hamburger, panel, overlay) {
    hamburger.classList.add('active');
    panel.classList.add('active');
    if (overlay) overlay.classList.add('active');
    document.body.style.overflow = 'hidden';
}

function closeMobileMenu(hamburger, panel, overlay) {
    hamburger.classList.remove('active');
    panel.classList.remove('active');
    if (overlay) overlay.classList.remove('active');
    document.body.style.overflow = '';
}

/* ========== Scroll Effect ========== */
function initScrollEffect() {
    const header = document.querySelector('.vudev-header');
    if (!header) return;

    let lastScrollY = 0;
    let ticking = false;

    window.addEventListener('scroll', () => {
        lastScrollY = window.scrollY;
        if (!ticking) {
            window.requestAnimationFrame(() => {
                if (lastScrollY > 10) {
                    header.classList.add('scrolled');
                } else {
                    header.classList.remove('scrolled');
                }
                ticking = false;
            });
            ticking = true;
        }
    });
    
    if (window.scrollY > 10) header.classList.add('scrolled');
}

/* ========== Set Active Menu Item ========== */
function setActiveMenu() {
    const currentPath = window.location.pathname;
    const navLinks = document.querySelectorAll('.nav-link, .mobile-nav-link');

    navLinks.forEach(link => {
        const href = link.getAttribute('href');
        if (href && currentPath.includes(href) && href !== '/') {
            link.classList.add('active');
        } else if (href === '/' && (currentPath === '/' || currentPath === '/index.php')) {
            link.classList.add('active');
        }
    });

    // Sau khi set active, set vị trí ban đầu cho highlight nếu dang active luôn
    setTimeout(() => {
        const activeLink = document.querySelector('.nav-menu .nav-link.active');
        const highlight = document.getElementById('navHighlight');
        const navMenu = document.getElementById('navMenu');
        
        if (activeLink && highlight && navMenu) {
            const rect = activeLink.getBoundingClientRect();
            const parentRect = navMenu.getBoundingClientRect();
            highlight.style.width = `${rect.width}px`;
            highlight.style.height = `${rect.height}px`;
            highlight.style.transform = `translateX(${rect.left - parentRect.left}px)`;
            highlight.style.opacity = '0'; // Giữ mờ lúc không hover
        }
    }, 100);
}

/* ========== Hover Effect Sliding Pill ========== */
function initNavHighlight() {
    const navMenu = document.getElementById('navMenu');
    const highlight = document.getElementById('navHighlight');
    const links = document.querySelectorAll('.nav-menu .nav-link');

    if (!navMenu || !highlight || !links.length) return;

    links.forEach(link => {
        link.addEventListener('mouseenter', () => {
            const rect = link.getBoundingClientRect();
            const parentRect = navMenu.getBoundingClientRect();
            
            highlight.style.width = `${rect.width}px`;
            highlight.style.height = `${rect.height}px`;
            highlight.style.transform = `translateX(${rect.left - parentRect.left}px)`;
            highlight.style.opacity = '1';
        });
    });

    navMenu.addEventListener('mouseleave', () => {
        highlight.style.opacity = '0';
        
        // Nếu có item active thì thu về item active thay vì biến mất hoàn toàn
        const activeLink = document.querySelector('.nav-menu .nav-link.active');
        if (activeLink) {
            const rect = activeLink.getBoundingClientRect();
            const parentRect = navMenu.getBoundingClientRect();
            highlight.style.width = `${rect.width}px`;
            highlight.style.transform = `translateX(${rect.left - parentRect.left}px)`;
        }
    });
}

/* ========== Store Premium Modal ========== */
function initStoreModal() {
    const storeLinks = document.querySelectorAll('.store-link');
    const modalOverlay = document.getElementById('storeModalOverlay');
    const btnCancel = document.getElementById('btnStoreCancel');
    const btnContinue = document.getElementById('btnStoreContinue');

    if (!modalOverlay || !storeLinks.length) return;

    // Mở modal
    storeLinks.forEach(link => {
        link.addEventListener('click', (e) => {
            e.preventDefault();
            modalOverlay.classList.add('active');
            document.body.style.overflow = 'hidden';
            
            // Nếu mở từ mobile menu thì tắt mobile menu trước
            const hamburger = document.getElementById('hamburgerBtn');
            const mobilePanel = document.getElementById('mobilePanel');
            const overlay = document.getElementById('mobileOverlay');
            if (hamburger && hamburger.classList.contains('active')) {
                closeMobileMenu(hamburger, mobilePanel, overlay);
            }
        });
    });

    const closeModal = () => {
        modalOverlay.classList.remove('active');
        document.body.style.overflow = '';
    };

    // Đóng modal
    if (btnCancel) btnCancel.addEventListener('click', closeModal);
    modalOverlay.addEventListener('click', (e) => {
        if (e.target === modalOverlay) closeModal();
    });

    // Tiếp tục
    if (btnContinue) {
        btnContinue.addEventListener('click', () => {
            closeModal();
            window.open('https://vudev.shop', '_blank');
        });
    }
}
