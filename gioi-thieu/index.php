<?php 
require_once $_SERVER['DOCUMENT_ROOT'] . '/includes/lang.php';
$current_page = 'gioi-thieu'; 
?>
<!DOCTYPE html>
<html lang="<?= $current_lang ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="<?= __('about_hero_desc') ?>">
    <meta name="keywords" content="VUDEV, Trần Quốc Vũ, giới thiệu, about us, founder, hệ sinh thái công nghệ, VUDEV.IO.VN, VUDEV.SHOP">
    <title><?= strip_tags(__('nav_about')) ?> - VUDEV</title>
    <?php include_once $_SERVER['DOCUMENT_ROOT'] . '/includes/seo.php'; ?>
    <?php seo_social(strip_tags(__('nav_about')) . ' - VUDEV', __('about_hero_desc')); ?>
    <?php seo_jsonld([
        '@context' => 'https://schema.org',
        '@type' => 'AboutPage',
        'mainEntity' => [
            '@type' => 'Person',
            'name' => 'Trần Quốc Vũ',
            'jobTitle' => 'Founder & CEO',
            'worksFor' => ['@type' => 'Organization', 'name' => 'VUDEV'],
            'birthDate' => '2005-11-30',
            'alumniOf' => ['@type' => 'EducationalOrganization', 'name' => 'HUTECH University'],
            'knowsAbout' => ['Web Development', 'UI/UX Design', 'SEO', 'AI Integration'],
            'url' => 'https://vudev.io.vn/gioi-thieu'
        ]
    ]); ?>
    <link rel="stylesheet" href="/assets/css/home.css?v=<?= filemtime($_SERVER['DOCUMENT_ROOT'] . '/assets/css/home.css') ?>">
    <link rel="stylesheet" href="/assets/css/about.css?v=<?= filemtime($_SERVER['DOCUMENT_ROOT'] . '/assets/css/about.css') ?>">
    <script src="/assets/js/home.js?v=<?= filemtime($_SERVER['DOCUMENT_ROOT'] . '/assets/js/home.js') ?>" defer></script>
</head>
<body>
<?php include_once $_SERVER['DOCUMENT_ROOT'] . '/includes/loader.php'; ?>
<?php include_once $_SERVER['DOCUMENT_ROOT'] . '/includes/header.php'; ?>

<main>
    <!-- HERO SECTION -->
    <section class="hero" style="min-height: 50vh; padding-top: 15vh; padding-bottom: 5vh;">
        <div class="hero-glow"></div>
        <div class="hero-content">
            <div class="hero-badge"><?= __('about_badge') ?></div>
            <h1 class="hero-title"><?= __('about_hero_title') ?></h1>
            <div class="hero-subtitle" style="margin-bottom: 0;">
                <p><?= __('about_hero_desc') ?></p>
            </div>
        </div>
    </section>

    <!-- FOUNDER SECTION -->
    <section class="about-section">
        <div class="about-container">
            
            <div class="founder-block reveal">
                <div class="founder-image-wrapper">
                    <img src="/image.png" alt="<?= __('about_founder_name') ?> - Founder VUDEV" class="founder-img">
                    <div class="founder-overlay"></div>
                    <div class="founder-tag"><?= __('about_founder_tag') ?></div>
                </div>
                
                <div class="founder-content">
                    <h2><?= __('about_founder_name') ?></h2>
                    <span class="founder-role"><?= __('about_founder_role') ?></span>
                    <p class="founder-desc"><?= __('about_founder_desc1') ?></p>
                    <p class="founder-desc"><?= __('about_founder_desc2') ?></p>
                </div>
            </div>

            <!-- ECOSYSTEM SECTION -->
            <div class="eco-block">
                <div class="factors-header reveal" style="margin-bottom: 40px;">
                    <span class="factors-badge" style="border-color: rgba(59, 130, 246, 0.4); color: #3b82f6; background: rgba(59, 130, 246, 0.1);"><?= __('about_eco_badge') ?></span>
                    <h2 class="factors-heading"><?= __('about_eco_title') ?></h2>
                </div>
                <p class="reveal reveal-delay-1"><?= __('about_eco_desc') ?></p>

                <div class="eco-grid">
                    <!-- IO.VN -->
                    <div class="eco-card reveal reveal-delay-1">
                        <div class="eco-icon">
                            <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polygon points="12 2 2 7 12 12 22 7 12 2"></polygon><polyline points="2 17 12 22 22 17"></polyline><polyline points="2 12 12 17 22 12"></polyline></svg>
                        </div>
                        <h3><?= __('about_io_title') ?></h3>
                        <p><?= __('about_io_desc') ?></p>
                        <ul class="eco-features">
                            <li><?= __('about_io_f1') ?></li>
                            <li><?= __('about_io_f2') ?></li>
                            <li><?= __('about_io_f3') ?></li>
                            <li><?= __('about_io_f4') ?></li>
                        </ul>
                    </div>

                    <!-- SHOP -->
                    <div class="eco-card shop reveal reveal-delay-2">
                        <div class="eco-icon">
                            <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"></circle><path d="M16 12l-4-4-4 4"></path><path d="M12 16V8"></path></svg>
                        </div>
                        <h3><?= __('about_shop_title') ?></h3>
                        <p><?= __('about_shop_desc') ?></p>
                        <ul class="eco-features">
                            <li><?= __('about_shop_f1') ?></li>
                            <li><?= __('about_shop_f2') ?></li>
                            <li><?= __('about_shop_f3') ?></li>
                            <li><?= __('about_shop_f4') ?></li>
                        </ul>
                    </div>
                </div>
            </div>

        </div>
    </section>
    
    <!-- TIMELINE -->
    <section class="milestone-section">
        <div class="about-container">
            <h2 class="factors-heading reveal" style="text-align: center; margin-bottom: 60px;"><?= __('about_timeline_title') ?></h2>
            
            <div class="timeline">
                <div class="timeline-item reveal">
                    <div class="timeline-dot"></div>
                    <div class="timeline-content">
                        <span class="timeline-date"><?= __('about_tl1_date') ?></span>
                        <h4><?= __('about_tl1_title') ?></h4>
                        <p><?= __('about_tl1_desc') ?></p>
                    </div>
                </div>
                
                <div class="timeline-item reveal">
                    <div class="timeline-dot" style="border-color: #ec4899;"></div>
                    <div class="timeline-content">
                        <span class="timeline-date"><?= __('about_tl2_date') ?></span>
                        <h4><?= __('about_tl2_title') ?></h4>
                        <p><?= __('about_tl2_desc') ?></p>
                    </div>
                </div>
                
                <div class="timeline-item reveal">
                    <div class="timeline-dot"></div>
                    <div class="timeline-content">
                        <span class="timeline-date"><?= __('about_tl3_date') ?></span>
                        <h4><?= __('about_tl3_title') ?></h4>
                        <p><?= __('about_tl3_desc') ?></p>
                    </div>
                </div>
                
                <div class="timeline-item reveal">
                    <div class="timeline-dot" style="border-color: #0ea5e9;"></div>
                    <div class="timeline-content">
                        <span class="timeline-date"><?= __('about_tl4_date') ?></span>
                        <h4><?= __('about_tl4_title') ?></h4>
                        <p><?= __('about_tl4_desc') ?></p>
                    </div>
                </div>
            </div>
        </div>
    </section>

</main>

<?php include_once $_SERVER['DOCUMENT_ROOT'] . '/includes/footer.php'; ?>

<!-- Scroll Reveal & Spotlight & Premium Hover Effects -->
<script>
document.addEventListener('DOMContentLoaded', () => {
    // ====== SCROLL REVEAL ======
    const revealElements = document.querySelectorAll('.reveal');
    const revealObserver = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('visible');
                revealObserver.unobserve(entry.target);
            }
        });
    }, { threshold: 0.15, rootMargin: '0px 0px -40px 0px' });
    revealElements.forEach(el => revealObserver.observe(el));

    // ====== SPOTLIGHT (Ánh sáng rọi theo chuột) ======
    const spotlightTargets = document.querySelectorAll('.founder-block, .eco-card, .timeline-content');
    spotlightTargets.forEach(card => {
        card.addEventListener('mousemove', (e) => {
            const rect = card.getBoundingClientRect();
            card.style.setProperty('--mouse-x', `${e.clientX - rect.left}px`);
            card.style.setProperty('--mouse-y', `${e.clientY - rect.top}px`);
        });
    });

    // ====== TILT 3D EFFECT (Nghiêng nhẹ theo chuột) ======
    const tiltCards = document.querySelectorAll('.eco-card, .timeline-content');
    tiltCards.forEach(card => {
        card.addEventListener('mousemove', (e) => {
            const rect = card.getBoundingClientRect();
            const x = e.clientX - rect.left;
            const y = e.clientY - rect.top;
            const centerX = rect.width / 2;
            const centerY = rect.height / 2;
            const rotateX = (y - centerY) / centerY * -4;
            const rotateY = (x - centerX) / centerX * 4;
            card.style.transform = `perspective(800px) rotateX(${rotateX}deg) rotateY(${rotateY}deg) translateY(-8px)`;
        });

        card.addEventListener('mouseleave', () => {
            card.style.transform = 'perspective(800px) rotateX(0) rotateY(0) translateY(0)';
        });
    });

    // ====== FOUNDER PARALLAX (Ảnh nhúng nhẹ) ======
    const founderBlock = document.querySelector('.founder-block');
    if (founderBlock) {
        founderBlock.addEventListener('mousemove', (e) => {
            const rect = founderBlock.getBoundingClientRect();
            const x = (e.clientX - rect.left) / rect.width - 0.5;
            const y = (e.clientY - rect.top) / rect.height - 0.5;
            const img = founderBlock.querySelector('.founder-img');
            if (img) {
                img.style.transform = `scale(1.03) translate(${x * 10}px, ${y * 10}px)`;
            }
        });

        founderBlock.addEventListener('mouseleave', () => {
            const img = founderBlock.querySelector('.founder-img');
            if (img) {
                img.style.transform = 'scale(1) translate(0, 0)';
            }
        });
    }

    // ====== MAGNETIC TIMELINE DOTS ======
    const timelineDots = document.querySelectorAll('.timeline-dot');
    timelineDots.forEach(dot => {
        dot.addEventListener('mouseenter', () => {
            dot.style.transform = 'translateX(-50%) scale(1.5)';
            dot.style.background = dot.style.borderColor || '#a855f7';
        });
        dot.addEventListener('mouseleave', () => {
            dot.style.transform = 'translateX(-50%) scale(1)';
            dot.style.background = '';
        });
    });
});
</script>
</body>
</html>
