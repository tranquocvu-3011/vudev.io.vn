<?php
require_once $_SERVER['DOCUMENT_ROOT'] . '/includes/lang.php';
$current_page = 'index';
?>
<!DOCTYPE html>
<html lang="<?= $current_lang ?>">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="<?= __('hero_subtitle2') ?>">
    <meta name="keywords"
        content="thiết kế website, tạo web, VUDEV, vudev.io.vn, landing page, e-commerce, website giới thiệu, tối ưu SEO, Trần Quốc Vũ">
    <title>VUDEV - <?= strip_tags(__('hero_title')) ?></title>
    <?php include_once $_SERVER['DOCUMENT_ROOT'] . '/includes/seo.php'; ?>
    <?php seo_social('VUDEV - ' . strip_tags(__('hero_title')), __('hero_subtitle2')); ?>
    <?php seo_jsonld([
        '@context' => 'https://schema.org',
        '@graph' => [
            [
                '@type' => 'Organization',
                '@id' => 'https://vudev.io.vn/#organization',
                'name' => 'VUDEV',
                'url' => 'https://vudev.io.vn',
                'logo' => [
                    '@type' => 'ImageObject',
                    'url' => 'https://vudev.io.vn/vudev.png'
                ],
                'founder' => [
                    '@type' => 'Person',
                    'name' => 'Trần Quốc Vũ'
                ],
                'contactPoint' => [
                    '@type' => 'ContactPoint',
                    'telephone' => '+84-869-226-687',
                    'contactType' => 'customer service',
                    'availableLanguage' => ['Vietnamese', 'English']
                ],
                'sameAs' => [
                    'https://facebook.com/vudev05',
                    'https://t.me/vudev05',
                    'https://github.com/tranquocvu-3011'
                ]
            ],
            [
                '@type' => 'WebSite',
                '@id' => 'https://vudev.io.vn/#website',
                'url' => 'https://vudev.io.vn',
                'name' => 'VUDEV',
                'publisher' => ['@id' => 'https://vudev.io.vn/#organization'],
                'inLanguage' => ['vi', 'en'],
                'potentialAction' => [
                    '@type' => 'SearchAction',
                    'target' => 'https://vudev.io.vn/bai-viet/?q={search_term_string}',
                    'query-input' => 'required name=search_term_string'
                ]
            ]
        ]
    ]); ?>
    <link rel="stylesheet"
        href="/assets/css/home.css?v=<?= filemtime($_SERVER['DOCUMENT_ROOT'] . '/assets/css/home.css') ?>">
    <script src="/assets/js/home.js?v=<?= filemtime($_SERVER['DOCUMENT_ROOT'] . '/assets/js/home.js') ?>"
        defer></script>
</head>

<body>
    <?php include_once $_SERVER['DOCUMENT_ROOT'] . '/includes/loader.php'; ?>

    <!-- Header Component -->
    <?php include_once $_SERVER['DOCUMENT_ROOT'] . '/includes/header.php'; ?>

    <main>
        <!-- HERO SECTION QUỐC TẾ TỐI GIẢN -->
        <section class="hero">
            <!-- Ánh sáng ảo (Mesh Gradient) đằng sau -->
            <div class="hero-glow"></div>

            <div class="hero-content">

                <!-- Tiêu đề khủng -->
                <h1 class="hero-title"><?= __('hero_title') ?></h1>

                <!-- Phụ đề phân tầng chuyên nghiệp -->
                <div class="hero-subtitle">
                    <p><?= __('hero_subtitle1') ?></p>
                    <p><?= __('hero_subtitle2') ?></p>
                    <p><?= __('hero_subtitle3') ?></p>
                </div>

                <!-- Khu vực Nút Bấm Xịn (Primary + Secondary) -->
                <div class="hero-actions">
                    <div class="hero-cta-wrapper">
                        <a href="/lien-he" class="hero-cta">
                            <span><?= __('hero_btn_start') ?></span>
                            <svg class="arrow" width="22" height="22" viewBox="0 0 24 24" fill="none"
                                stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <line x1="5" y1="12" x2="19" y2="12"></line>
                                <polyline points="12 5 19 12 12 19"></polyline>
                            </svg>
                        </a>
                    </div>
                </div>
            </div>
        </section>

        <!-- HỆ SINH THÁI CÔNG NGHỆ (VUDEV ECOSYSTEM) -->
        <section class="ecosystem-section">
            <div class="eco-container">
                <h2 class="eco-heading"><?= __('eco_title') ?></h2>
                <p class="eco-desc"><?= __('eco_desc') ?></p>

                <div class="tech-swarm-container" id="techSwarm">
                    <!-- Lõi Trung Tâm VUDEV -->
                    <div class="tech-center" id="techCenter">
                        <span class="text-gradient" style="animation: none;">VUDEV</span>
                    </div>

                    <!-- 17 Vi hạt Công nghệ (Bouncing Nodes) -->
                    <?php
                    $techItems = [
                        'react.svg' => ['React', '#61dafb'],
                        'nextjs.svg' => ['Next.js', '#aaaaaa'],
                        'html.svg' => ['HTML', '#e34f26'],
                        'css.svg' => ['CSS', '#1572b6'],
                        'js.svg' => ['JavaScript', '#f7df1e'],
                        'ts.svg' => ['TypeScript', '#3178c6'],
                        'tailwind.svg' => ['Tailwind CSS', '#06b6d4'],
                        'nodejs.svg' => ['Node.js', '#339933'],
                        'express.svg' => ['Express', '#999999'],
                        'mysql.svg' => ['MySQL', '#4479a1'],
                        'github.svg' => ['GitHub', '#ffffff'],
                        'hono.svg' => ['Hono', '#e36002'],
                        'prisma.svg' => ['Prisma', '#5a67d8'],
                        'shadcn.svg' => ['Shadcn UI', '#000000'],
                        'tanstack.svg' => ['TanStack', '#ff4154'],
                        'vercel.svg' => ['Vercel', '#ffffff'],
                        'vite.svg' => ['Vite', '#646cff']
                    ];

                    foreach ($techItems as $file => $data) {
                        $name = $data[0];
                        $color = $data[1];
                        echo "<div class='tech-node'>
                            <div class='tech-icon' style='--node-color: {$color};'><img src='/icon/{$file}' alt='{$name}'></div>
                            <span class='tech-tooltip' style='--node-color: {$color};'>{$name}</span>
                          </div>";
                    }
                    ?>
                </div>
            </div>
        </section>

        <!-- 12 YẾU TỐ TẠO NÊN MỘT WEBSITE HIỆU QUẢ -->
        <section class="factors-section" id="factors-section">

            <div class="factors-container">
                <div class="factors-header">
                    <span class="factors-badge"><?= __('factor_badge') ?></span>
                    <h2 class="factors-heading"><?= __('factor_title') ?></h2>
                </div>

                <div class="factors-circle-wrapper">
                    <!-- KIM ĐỒNG HỒ NĂNG LƯỢNG -->
                    <div class="clock-hand" id="clock-hand"></div>

                    <!-- LOGO TRUNG TÂM (HÌNH THOI ĐỘC ĐÁO) -->
                    <div class="factors-orb" id="factors-logo">
                        <!-- Vòng sáng quét Radar bao quanh lõi -->
                        <div class="orb-ring"></div>

                        <div class="orb-content">
                            <span class="text-gradient">VUDEV<br>WEBSITE</span>
                        </div>
                    </div>

                    <?php
                    $factors = [
                        [__('factor_1_title'), __('factor_1_desc')],
                        [__('factor_2_title'), __('factor_2_desc')],
                        [__('factor_3_title'), __('factor_3_desc')],
                        [__('factor_4_title'), __('factor_4_desc')],
                        [__('factor_5_title'), __('factor_5_desc')],
                        [__('factor_6_title'), __('factor_6_desc')],
                        [__('factor_7_title'), __('factor_7_desc')],
                        [__('factor_8_title'), __('factor_8_desc')],
                        [__('factor_9_title'), __('factor_9_desc')],
                        [__('factor_10_title'), __('factor_10_desc')],
                        [__('factor_11_title'), __('factor_11_desc')],
                        [__('factor_12_title'), __('factor_12_desc')]
                    ];

                    // Bán kính hình tròn tăng lên 45% để các vệ tinh nở ra ôm trọn lấy khung (giảm khoảng trống)
                    $radiusPercent = 45;

                    foreach ($factors as $index => $item) {
                        $cardNumber = $index + 1;
                        $num = str_pad($cardNumber, 2, '0', STR_PAD_LEFT);
                        $cardId = 'factor-card-' . $cardNumber;

                        // Tính tọa độ điểm trên hình tròn theo công thức kim đồng hồ
                        // Góc 12h: Card 12 -> 270 độ (-90 độ)
                        // Góc 1h: Card 1 -> -60 độ
                        $angle = (-90 + $cardNumber * 30) * (pi() / 180);
                        $leftPos = 50 + $radiusPercent * cos($angle);
                        $topPos = 50 + $radiusPercent * sin($angle);

                        echo "<div class='factor-card' id='{$cardId}' style='left: {$leftPos}%; top: {$topPos}%;'>
                            <div class='factor-num'>{$num}</div>
                            <h3 class='factor-title'>{$item[0]}</h3>
                            <div class='factor-tooltip'>{$item[1]}</div>
                          </div>";
                    }
                    ?>
                </div>
            </div>
        </section>
        <!-- DỰ ÁN TIÊU BIỂU (FEATURED PROJECTS) - Dynamic from DB -->
        <section class="portfolio-section" id="portfolio">
            <div class="portfolio-container">
                <div class="factors-header">
                    <span class="factors-badge"
                        style="border-color: rgba(236, 72, 153, 0.4); color: #ec4899; background: rgba(236, 72, 153, 0.1);"><?= __('portfolio_badge') ?></span>
                    <h2 class="factors-heading"><?= __('portfolio_title') ?></h2>
                </div>

                <div class="portfolio-grid">
                    <?php
                    // Lấy dự án từ DB (tự tạo bảng nếu chưa có)
                    require_once $_SERVER['DOCUMENT_ROOT'] . '/includes/db.php';
                    $dbProjects = [];
                    try {
                        $pdo->exec("CREATE TABLE IF NOT EXISTS `projects` (
                        `id` INT AUTO_INCREMENT PRIMARY KEY,
                        `title` VARCHAR(255) NOT NULL,
                        `title_en` VARCHAR(255) DEFAULT NULL,
                        `description` TEXT NOT NULL,
                        `description_en` TEXT DEFAULT NULL,
                        `thumbnail` VARCHAR(500) NOT NULL DEFAULT '',
                        `url` VARCHAR(500) DEFAULT '#',
                        `domain_display` VARCHAR(255) DEFAULT '',
                        `tech_tags` VARCHAR(500) DEFAULT '',
                        `is_featured` TINYINT(1) DEFAULT 1,
                        `sort_order` INT DEFAULT 0,
                        `status` ENUM('active','draft') DEFAULT 'active',
                        `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                        `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
                    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");

                        $stmtProjects = $pdo->query("SELECT * FROM projects WHERE status = 'active' AND is_featured = 1 ORDER BY sort_order ASC, created_at DESC");
                        $dbProjects = $stmtProjects->fetchAll();
                    } catch (Exception $e) {
                        $dbProjects = [];
                    }

                    if (!empty($dbProjects)):
                        foreach ($dbProjects as $proj):
                            $projTitle = ($current_lang === 'en' && !empty($proj['title_en'])) ? $proj['title_en'] : $proj['title'];
                            $projDesc = ($current_lang === 'en' && !empty($proj['description_en'])) ? $proj['description_en'] : $proj['description'];
                            $tags = array_filter(array_map('trim', explode(',', $proj['tech_tags'])));
                            $tagClasses = ['tag-php', 'tag-db', 'tag-ui']; // Rotate classes for color variety
                            ?>
                            <div class="portfolio-card glass-panel">
                                <div class="portfolio-image-wrapper">
                                    <div class="mac-window">
                                        <div class="mac-header">
                                            <div class="mac-circles">
                                                <span class="mac-circle close"></span>
                                                <span class="mac-circle min"></span>
                                                <span class="mac-circle max"></span>
                                            </div>
                                            <div class="mac-title">
                                                <?= htmlspecialchars($proj['domain_display'] ?: parse_url($proj['url'], PHP_URL_HOST) ?: 'project') ?>
                                            </div>
                                        </div>
                                        <div class="mac-body">
                                            <img src="<?= htmlspecialchars($proj['thumbnail']) ?>"
                                                alt="<?= htmlspecialchars($projTitle) ?>" class="mac-img" loading="lazy">
                                            <div class="portfolio-overlay"></div>
                                        </div>
                                    </div>
                                </div>
                                <div class="portfolio-content">
                                    <div class="tech-tags">
                                        <?php foreach (array_slice($tags, 0, 3) as $i => $tag): ?>
                                            <span class="tag <?= $tagClasses[$i % 3] ?>"><?= htmlspecialchars($tag) ?></span>
                                        <?php endforeach; ?>
                                    </div>
                                    <h3><?= htmlspecialchars($projTitle) ?></h3>
                                    <p><?= htmlspecialchars($projDesc) ?></p>
                                    <a href="<?= htmlspecialchars($proj['url']) ?>" target="_blank" class="portfolio-btn">
                                        <?= __('port_btn_explore') ?>
                                        <span class="btn-icon-circle">
                                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                                <line x1="7" y1="17" x2="17" y2="7"></line>
                                                <polyline points="7 7 17 7 17 17"></polyline>
                                            </svg>
                                        </span>
                                    </a>
                                </div>
                            </div>
                        <?php
                        endforeach;
                    else:
                        ?>
                        <!-- Fallback: 2 dự án mặc định khi DB chưa có dữ liệu -->
                        <div class="portfolio-card glass-panel" id="project-neri">
                            <div class="portfolio-image-wrapper">
                                <div class="mac-window">
                                    <div class="mac-header">
                                        <div class="mac-circles">
                                            <span class="mac-circle close"></span>
                                            <span class="mac-circle min"></span>
                                            <span class="mac-circle max"></span>
                                        </div>
                                        <div class="mac-title">neriaquarium.com</div>
                                    </div>
                                    <div class="mac-body">
                                        <img src="/image.png" alt="Thủy Sinh NERI AQUARIUM" class="mac-img" loading="lazy">
                                        <div class="portfolio-overlay"></div>
                                    </div>
                                </div>
                            </div>
                            <div class="portfolio-content">
                                <div class="tech-tags">
                                    <span class="tag tag-php">PHP 8</span>
                                    <span class="tag tag-db">MySQL</span>
                                    <span class="tag tag-ui">VUDEV UI</span>
                                </div>
                                <h3><?= __('port_neri_title') ?></h3>
                                <p><?= __('port_neri_desc') ?></p>
                                <a href="https://neriaquarium.com" target="_blank" class="portfolio-btn">
                                    <?= __('port_btn_explore') ?>
                                    <span class="btn-icon-circle">
                                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                            stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                            <line x1="7" y1="17" x2="17" y2="7"></line>
                                            <polyline points="7 7 17 7 17 17"></polyline>
                                        </svg>
                                    </span>
                                </a>
                            </div>
                        </div>

                        <div class="portfolio-card glass-panel" id="project-vudev">
                            <div class="portfolio-image-wrapper">
                                <div class="mac-window">
                                    <div class="mac-header">
                                        <div class="mac-circles">
                                            <span class="mac-circle close"></span>
                                            <span class="mac-circle min"></span>
                                            <span class="mac-circle max"></span>
                                        </div>
                                        <div class="mac-title">vudev.vn</div>
                                    </div>
                                    <div class="mac-body">
                                        <img src="/vudev.png" alt="Hệ Sinh Thái VUDEV" class="mac-img" loading="lazy">
                                        <div class="portfolio-overlay"></div>
                                    </div>
                                </div>
                            </div>
                            <div class="portfolio-content">
                                <div class="tech-tags">
                                    <span class="tag tag-php">PHP 8</span>
                                    <span class="tag tag-ui">Glassmorphism</span>
                                    <span class="tag tag-db">VUDEV UI</span>
                                </div>
                                <h3><?= __('port_vudev_title') ?></h3>
                                <p><?= __('port_vudev_desc') ?></p>
                                <a href="/" class="portfolio-btn">
                                    <?= __('port_btn_explore') ?>
                                    <span class="btn-icon-circle">
                                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                            stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                            <line x1="7" y1="17" x2="17" y2="7"></line>
                                            <polyline points="7 7 17 7 17 17"></polyline>
                                        </svg>
                                    </span>
                                </a>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </section>

        <!-- DỊCH VỤ CUNG CẤP & BẢNG GIÁ (SERVICES & PRICING) -->
        <section class="pricing-section" id="pricing">
            <div class="pricing-container">
                <div class="factors-header">
                    <span class="factors-badge"><?= __('pricing_badge') ?></span>
                    <h2 class="factors-heading"><?= __('pricing_title') ?></h2>
                </div>

                <!-- Navbar Tabs Hệ Thống Giá -->
                <div class="pricing-tabs">
                    <button class="tab-btn active"
                        data-target="pricing-landing"><?= __('pricing_tab_landing') ?></button>
                    <button class="tab-btn" data-target="pricing-business"><?= __('pricing_tab_business') ?></button>
                    <button class="tab-btn" data-target="pricing-ecommerce"><?= __('pricing_tab_ecom') ?></button>
                </div>

                <!-- 1. LANDING PAGE -->
                <div class="pricing-grid active-grid" id="pricing-landing">
                    <div class="pricing-desc-header"><?= __('plan_ld_desc') ?></div>

                    <!-- Basic -->
                    <div class="price-card">
                        <div class="plan-name"><?= __('plan_basic') ?></div>
                        <div class="plan-desc"><?= __('plan_basic_ld_desc') ?></div>
                        <div class="plan-price">499.000 <span class="currency">đ</span></div>
                        <ul class="plan-features">
                            <li><?= __('feat_static_web') ?></li>
                            <li><?= __('feat_html') ?></li>
                            <li><?= __('feat_1_page') ?></li>
                            <li><?= __('feat_basic_seo') ?></li>
                            <li><?= __('feat_basic_resp') ?></li>
                            <li><?= __('feat_source_code') ?></li>
                            <li><?= __('feat_warranty_3m') ?></li>
                        </ul>
                        <a href="/lien-he" class="btn-glow-border"><?= __('btn_consult') ?></a>
                    </div>
                    <!-- Standard -->
                    <div class="price-card popular">
                        <div class="popular-badge"><?= __('plan_popular') ?></div>
                        <div class="plan-name"><?= __('plan_standard') ?></div>
                        <div class="plan-desc"><?= __('plan_standard_ld_desc') ?></div>
                        <div class="plan-price text-gradient">1.199.000 <span class="currency"
                                style="color:#3b82f6;">đ</span></div>
                        <ul class="plan-features">
                            <li><?= __('feat_static_web') ?></li>
                            <li><?= __('feat_adv_seo') ?></li>
                            <li><?= __('feat_adv_resp') ?></li>
                            <li><?= __('feat_std_uiux') ?></li>
                            <li><?= __('feat_speed_opt') ?></li>
                            <li><?= __('feat_multi_lang') ?></li>
                            <li><?= __('feat_api_int') ?></li>
                            <li><?= __('feat_basic_contact') ?></li>
                            <li><?= __('feat_source_code') ?></li>
                            <li><?= __('feat_docs') ?></li>
                            <li><?= __('feat_free_deploy') ?></li>
                            <li><?= __('feat_warranty_1y') ?></li>
                        </ul>
                        <a href="/lien-he" class="btn-glow-fill"><?= __('btn_start_now') ?></a>
                    </div>
                    <!-- Premium -->
                    <div class="price-card premium">
                        <div class="plan-name text-gradient"><?= __('plan_premium') ?></div>
                        <div class="plan-desc"><?= __('plan_premium_ld_desc') ?></div>
                        <div class="plan-price text-gradient">2.299.000 <span class="currency"
                                style="color:#a855f7;">đ</span></div>
                        <ul class="plan-features">
                            <li><?= __('feat_dynamic_web') ?></li>
                            <li><?= __('feat_expert_seo') ?></li>
                            <li><?= __('feat_adv_resp') ?></li>
                            <li><?= __('feat_excl_uiux') ?></li>
                            <li><?= __('feat_speed_opt') ?></li>
                            <li><?= __('feat_multi_lang') ?></li>
                            <li><?= __('feat_3rd_api') ?></li>
                            <li><?= __('feat_cms') ?></li>
                            <li><?= __('feat_detail_contact') ?></li>
                            <li><?= __('feat_source_code') ?></li>
                            <li><?= __('feat_docs') ?></li>
                            <li><?= __('feat_free_deploy') ?></li>
                            <li><?= __('feat_free_domain_1y') ?></li>
                            <li><?= __('feat_warranty_2y') ?></li>
                        </ul>
                        <a href="/lien-he" class="btn-glow-border style-premium"><?= __('btn_premium') ?></a>
                    </div>
                </div>

                <!-- 2. TRANG GIỚI THIỆU DOANH NGHIỆP -->
                <div class="pricing-grid" id="pricing-business" style="display: none;">
                    <div class="pricing-desc-header"><?= __('plan_biz_desc') ?></div>

                    <!-- Basic -->
                    <div class="price-card">
                        <div class="plan-name"><?= __('plan_basic') ?></div>
                        <div class="plan-desc"><?= __('plan_basic_biz_desc') ?></div>
                        <div class="plan-price">1.200.000 <span class="currency">đ</span></div>
                        <ul class="plan-features">
                            <li><?= __('feat_price_per_page') ?></li>
                            <li><?= __('feat_static_web') ?></li>
                            <li><?= __('feat_adv_seo') ?></li>
                            <li><?= __('feat_adv_resp') ?></li>
                            <li><?= __('feat_std_uiux') ?></li>
                            <li><?= __('feat_speed_opt') ?></li>
                            <li><?= __('feat_multi_lang') ?></li>
                            <li><?= __('feat_api_int') ?></li>
                            <li><?= __('feat_expert_contact') ?></li>
                            <li><?= __('feat_basic_form') ?></li>
                            <li><?= __('feat_source_code') ?></li>
                            <li><?= __('feat_docs') ?></li>
                            <li><?= __('feat_free_deploy') ?></li>
                            <li><?= __('feat_warranty_1y') ?></li>
                        </ul>
                        <a href="/lien-he" class="btn-glow-border"><?= __('btn_consult') ?></a>
                    </div>
                    <!-- Standard -->
                    <div class="price-card popular">
                        <div class="popular-badge"><?= __('plan_popular') ?></div>
                        <div class="plan-name"><?= __('plan_standard') ?></div>
                        <div class="plan-desc"><?= __('plan_standard_biz_desc') ?></div>
                        <div class="plan-price text-gradient">2.999.000 <span class="currency"
                                style="color:#3b82f6;">đ</span></div>
                        <ul class="plan-features">
                            <li><?= __('feat_5_basic_pages') ?></li>
                            <li><?= __('feat_static_web') ?></li>
                            <li><?= __('feat_adv_seo') ?></li>
                            <li><?= __('feat_adv_resp') ?></li>
                            <li><?= __('feat_std_uiux') ?></li>
                            <li><?= __('feat_speed_opt') ?></li>
                            <li><?= __('feat_multi_lang') ?></li>
                            <li><?= __('feat_api_int') ?></li>
                            <li><?= __('feat_expert_contact') ?></li>
                            <li><?= __('feat_adv_form') ?></li>
                            <li><?= __('feat_source_code') ?></li>
                            <li><?= __('feat_docs') ?></li>
                            <li><?= __('feat_free_deploy') ?></li>
                            <li><?= __('feat_warranty_2y') ?></li>
                        </ul>
                        <a href="/lien-he" class="btn-glow-fill"><?= __('btn_start_now') ?></a>
                    </div>
                    <!-- Premium -->
                    <div class="price-card premium">
                        <div class="plan-name text-gradient"><?= __('plan_premium') ?></div>
                        <div class="plan-desc"><?= __('plan_premium_biz_desc') ?></div>
                        <div class="plan-price text-gradient">3.999.000 <span class="currency"
                                style="color:#a855f7;">đ</span></div>
                        <ul class="plan-features">
                            <li><?= __('feat_dynamic_web') ?></li>
                            <li><?= __('feat_expert_seo') ?></li>
                            <li><?= __('feat_adv_resp') ?></li>
                            <li><?= __('feat_excl_uiux') ?></li>
                            <li><?= __('feat_speed_opt') ?></li>
                            <li><?= __('feat_multi_lang') ?></li>
                            <li><?= __('feat_3rd_api') ?></li>
                            <li><?= __('feat_cms') ?></li>
                            <li><?= __('feat_expert_contact') ?></li>
                            <li><?= __('feat_adv_form') ?></li>
                            <li><?= __('feat_source_code') ?></li>
                            <li><?= __('feat_docs') ?></li>
                            <li><?= __('feat_free_deploy') ?></li>
                            <li><?= __('feat_free_domain_1y') ?></li>
                            <li><?= __('feat_warranty_2y') ?></li>
                        </ul>
                        <a href="/lien-he" class="btn-glow-border style-premium"><?= __('btn_contact_consult') ?></a>
                    </div>
                </div>

                <!-- 3. WEB THƯƠNG MẠI ĐIỆN TỬ -->
                <div class="pricing-grid" id="pricing-ecommerce" style="display: none;">
                    <div class="pricing-desc-header"><?= __('plan_ec_desc') ?></div>

                    <!-- Basic -->
                    <div class="price-card">
                        <div class="plan-name"><?= __('plan_basic') ?></div>
                        <div class="plan-desc"><?= __('plan_basic_ec_desc') ?></div>
                        <div class="plan-price">3.600.000 <span class="currency">đ</span></div>
                        <ul class="plan-features">
                            <li><?= __('feat_adv_seo') ?></li>
                            <li><?= __('feat_adv_resp') ?></li>
                            <li><?= __('feat_mobile_mgt') ?></li>
                            <li><?= __('feat_std_uiux') ?></li>
                            <li><?= __('feat_speed_opt') ?></li>
                            <li><?= __('feat_multi_lang') ?></li>
                            <li><?= __('feat_api_int') ?></li>
                            <li><?= __('feat_cms') ?></li>
                            <li><?= __('feat_prod_search') ?></li>
                            <li><?= __('feat_prod_mgt') ?></li>
                            <li><?= __('feat_expert_contact') ?></li>
                            <li><?= __('feat_basic_form') ?></li>
                            <li><?= __('feat_source_code') ?></li>
                            <li><?= __('feat_docs') ?></li>
                            <li><?= __('feat_free_deploy') ?></li>
                            <li><?= __('feat_warranty_2y') ?></li>
                        </ul>
                        <a href="/lien-he" class="btn-glow-border"><?= __('btn_contact_consult') ?></a>
                    </div>
                    <!-- Standard -->
                    <div class="price-card popular">
                        <div class="popular-badge"><?= __('plan_popular') ?></div>
                        <div class="plan-name"><?= __('plan_standard') ?></div>
                        <div class="plan-desc"><?= __('plan_standard_ec_desc') ?></div>
                        <div class="plan-price text-gradient">4.499.000 <span class="currency"
                                style="color:#3b82f6;">đ</span></div>
                        <ul class="plan-features">
                            <li><?= __('feat_expert_seo') ?></li>
                            <li><?= __('feat_adv_resp') ?></li>
                            <li><?= __('feat_mobile_mgt') ?></li>
                            <li><?= __('feat_std_uiux') ?></li>
                            <li><?= __('feat_speed_opt') ?></li>
                            <li><?= __('feat_multi_lang') ?></li>
                            <li><?= __('feat_3rd_api') ?></li>
                            <li><?= __('feat_cms') ?></li>
                            <li><?= __('feat_prod_mgt') ?></li>
                            <li><?= __('feat_prod_search') ?></li>
                            <li><?= __('feat_smart_filter') ?></li>
                            <li><?= __('feat_smart_cart') ?></li>
                            <li><?= __('feat_order_mgt') ?></li>
                            <li><?= __('feat_weekly_dash') ?></li>
                            <li><?= __('feat_expert_contact') ?></li>
                            <li><?= __('feat_adv_form') ?></li>
                            <li><?= __('feat_source_code') ?></li>
                            <li><?= __('feat_docs') ?></li>
                            <li><?= __('feat_free_deploy') ?></li>
                            <li><?= __('feat_free_domain_1y') ?></li>
                            <li><?= __('feat_warranty_2y') ?></li>
                        </ul>
                        <a href="/lien-he" class="btn-glow-fill"><?= __('btn_contact_consult') ?></a>
                    </div>
                    <!-- Premium -->
                    <div class="price-card premium">
                        <div class="plan-name text-gradient"><?= __('plan_premium') ?></div>
                        <div class="plan-desc"><?= __('plan_premium_ec_desc') ?></div>
                        <div class="plan-price text-gradient">5.999.000 <span class="currency"
                                style="color:#a855f7;">đ</span></div>
                        <ul class="plan-features">
                            <li><?= __('feat_expert_seo') ?></li>
                            <li><?= __('feat_adv_resp') ?></li>
                            <li><?= __('feat_mobile_mgt') ?></li>
                            <li><?= __('feat_excl_uiux') ?></li>
                            <li><?= __('feat_speed_opt') ?></li>
                            <li><?= __('feat_multi_lang') ?></li>
                            <li><?= __('feat_3rd_api') ?></li>
                            <li><?= __('feat_cms') ?></li>
                            <li><?= __('feat_prod_mgt') ?></li>
                            <li><?= __('feat_prod_search') ?></li>
                            <li><?= __('feat_smart_filter') ?></li>
                            <li><?= __('feat_smart_cart') ?></li>
                            <li><?= __('feat_online_payment') ?></li>
                            <li><?= __('feat_order_mgt') ?></li>
                            <li><?= __('feat_revenue_report') ?></li>
                            <li><?= __('feat_expert_contact') ?></li>
                            <li><?= __('feat_adv_form') ?></li>
                            <li><?= __('feat_source_code') ?></li>
                            <li><?= __('feat_docs') ?></li>
                            <li><?= __('feat_free_deploy') ?></li>
                            <li><?= __('feat_free_domain_1y') ?></li>
                            <li><?= __('feat_warranty_3y') ?></li>
                            <li><?= __('feat_free_ssl') ?></li>
                            <li><?= __('feat_auto_backup') ?></li>
                        </ul>
                        <a href="/lien-he" class="btn-glow-border style-premium"><?= __('btn_contact_consult') ?></a>
                    </div>
                </div>
            </div>
        </section>

        <!-- LỘ TRÌNH KIẾN TẠO CHUẨN MỰC (HOLOGRAPH PIPELINE) -->
        <section class="workflow-section" id="workflow">
            <div class="workflow-container">
                <div class="factors-header">
                    <span class="factors-badge"
                        style="border-color: rgba(168, 85, 247, 0.4); color: #a855f7; background: rgba(168, 85, 247, 0.1);"><?= __('workflow_badge') ?></span>
                    <h2 class="factors-heading"><?= __('workflow_title') ?></h2>
                </div>

                <div class="workflow-grid">
                    <!-- Đường Cáp Laser chạy xuyên màn hình -->
                    <div class="sci-fi-wire"></div>

                    <!-- BƯỚC 1 -->
                    <div class="hanging-board-wrapper">
                        <div class="hook-chain"></div> <!-- Sợi xích dọc -->
                        <div class="hanging-board">
                            <div class="hook-clip"></div> <!-- Ngàm kẹp giấy -->
                            <div class="workflow-icon">
                                <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                    stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <circle cx="11" cy="11" r="8"></circle>
                                    <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                                    <polyline points="11 8 11 11 14 14"></polyline>
                                </svg>
                            </div>
                            <h3><?= __('wf_step1_title') ?></h3>
                            <p><?= __('wf_step1_desc') ?></p>
                            <div class="step-phantom-num">01</div>
                        </div>
                    </div>

                    <!-- BƯỚC 2 -->
                    <div class="hanging-board-wrapper">
                        <div class="hook-chain"></div>
                        <div class="hanging-board">
                            <div class="hook-clip"></div>
                            <div class="workflow-icon">
                                <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                    stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <polygon points="12 2 2 7 12 12 22 7 12 2"></polygon>
                                    <polyline points="2 17 12 22 22 17"></polyline>
                                    <polyline points="2 12 12 17 22 12"></polyline>
                                </svg>
                            </div>
                            <h3><?= __('wf_step2_title') ?></h3>
                            <p><?= __('wf_step2_desc') ?></p>
                            <div class="step-phantom-num">02</div>
                        </div>
                    </div>

                    <!-- BƯỚC 3 -->
                    <div class="hanging-board-wrapper">
                        <div class="hook-chain"></div>
                        <div class="hanging-board">
                            <div class="hook-clip"></div>
                            <div class="workflow-icon">
                                <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                    stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <polyline points="16 18 22 12 16 6"></polyline>
                                    <polyline points="8 6 2 12 8 18"></polyline>
                                </svg>
                            </div>
                            <h3><?= __('wf_step3_title') ?></h3>
                            <p><?= __('wf_step3_desc') ?></p>
                            <div class="step-phantom-num">03</div>
                        </div>
                    </div>

                    <!-- BƯỚC 4 -->
                    <div class="hanging-board-wrapper">
                        <div class="hook-chain"></div>
                        <div class="hanging-board">
                            <div class="hook-clip"></div>
                            <div class="workflow-icon">
                                <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                    stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path>
                                    <polyline points="22 4 12 14.01 9 11.01"></polyline>
                                </svg>
                            </div>
                            <h3><?= __('wf_step4_title') ?></h3>
                            <p><?= __('wf_step4_desc') ?></p>
                            <div class="step-phantom-num">04</div>
                        </div>
                    </div>

                    <!-- BƯỚC 5 -->
                    <div class="hanging-board-wrapper">
                        <div class="hook-chain"></div>
                        <div class="hanging-board">
                            <div class="hook-clip"></div>
                            <div class="workflow-icon">
                                <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                    stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path>
                                </svg>
                            </div>
                            <h3><?= __('wf_step5_title') ?></h3>
                            <p><?= __('wf_step5_desc') ?></p>
                            <div class="step-phantom-num">05</div>
                        </div>
                    </div>

                </div>
            </div>
        </section>
    </main>

    <!-- Footer Component -->
    <?php include_once $_SERVER['DOCUMENT_ROOT'] . '/includes/footer.php'; ?>

</body>

</html>