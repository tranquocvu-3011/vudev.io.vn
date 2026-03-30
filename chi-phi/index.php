<?php 
require_once $_SERVER['DOCUMENT_ROOT'] . '/includes/lang.php';
$current_page = 'chi-phi'; 
?>
<!DOCTYPE html>
<html lang="<?= $current_lang ?? 'vi' ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="<?= __('price_hero_sub1') ?>">
    <meta name="keywords" content="bảng giá thiết kế web, chi phí làm website, VUDEV pricing, landing page, website doanh nghiệp, thương mại điện tử">
    <title><?= strip_tags(__('nav_pricing')) ?> - VUDEV</title>
    <?php include_once $_SERVER['DOCUMENT_ROOT'] . '/includes/seo.php'; ?>
    <?php seo_social(strip_tags(__('nav_pricing')) . ' - VUDEV', __('price_hero_sub1')); ?>
    <?php seo_jsonld([
        '@context' => 'https://schema.org',
        '@type' => 'Service',
        'provider' => ['@type' => 'Organization', 'name' => 'VUDEV', 'url' => 'https://vudev.io.vn'],
        'serviceType' => 'Web Design & Development',
        'areaServed' => ['@type' => 'Country', 'name' => 'Vietnam'],
        'hasOfferCatalog' => [
            '@type' => 'OfferCatalog',
            'name' => 'Web Design Services',
            'itemListElement' => [
                ['@type' => 'Offer', 'itemOffered' => ['@type' => 'Service', 'name' => 'Landing Page'], 'priceSpecification' => ['@type' => 'PriceSpecification', 'priceCurrency' => 'VND', 'price' => '499000']],
                ['@type' => 'Offer', 'itemOffered' => ['@type' => 'Service', 'name' => 'Business Website'], 'priceSpecification' => ['@type' => 'PriceSpecification', 'priceCurrency' => 'VND', 'price' => '1200000']],
                ['@type' => 'Offer', 'itemOffered' => ['@type' => 'Service', 'name' => 'E-Commerce Website'], 'priceSpecification' => ['@type' => 'PriceSpecification', 'priceCurrency' => 'VND', 'price' => '3600000']]
            ]
        ]
    ]); ?>
    <link rel="stylesheet" href="/assets/css/home.css?v=<?= filemtime($_SERVER['DOCUMENT_ROOT'] . '/assets/css/home.css') ?>">
    <link rel="stylesheet" href="/assets/css/pricing.css?v=<?= filemtime($_SERVER['DOCUMENT_ROOT'] . '/assets/css/pricing.css') ?>">
    <script src="/assets/js/home.js?v=<?= filemtime($_SERVER['DOCUMENT_ROOT'] . '/assets/js/home.js') ?>" defer></script>
</head>
<body>
<?php include_once $_SERVER['DOCUMENT_ROOT'] . '/includes/loader.php'; ?>
<?php include_once $_SERVER['DOCUMENT_ROOT'] . '/includes/header.php'; ?>

<main id="pricing-page-wrapper">
    <section class="hero">
        <div class="hero-glow"></div>
        <div class="hero-content">
            <div class="hero-badge"><?= __('price_badge') ?></div>
            <h1 class="hero-title"><?= __('price_hero_title') ?></h1>
            <div class="hero-subtitle">
                <p><?= __('price_hero_sub1') ?></p>
                <p><?= __('price_hero_sub2') ?></p>
            </div>
            <div class="hero-actions">
                <div class="hero-cta-wrapper">
                    <a href="/lien-he" class="hero-cta">
                        <span><?= __('price_hero_btn') ?></span>
                        <svg class="arrow" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <line x1="5" y1="12" x2="19" y2="12"></line>
                            <polyline points="12 5 19 12 12 19"></polyline>
                        </svg>
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- BẢNG GIÁ -->
    <section class="pricing-section" id="pricing">
        <div class="pricing-container">
            <div class="factors-header">
                <span class="factors-badge"><?= __('price_section_badge') ?></span>
                <h2 class="factors-heading"><?= __('price_section_title') ?></h2>
            </div>
            
            <!-- Tabs -->
            <div class="pricing-tabs">
                <button class="tab-btn active" data-target="pricing-landing"><?= __('price_tab_landing') ?></button>
                <button class="tab-btn" data-target="pricing-business"><?= __('price_tab_business') ?></button>
                <button class="tab-btn" data-target="pricing-ecommerce"><?= __('price_tab_ecom') ?></button>
            </div>
            
            <!-- 1. LANDING PAGE -->
            <div class="pricing-grid active-grid" id="pricing-landing">
                <div class="pricing-desc-header"><?= __('price_ld_desc') ?></div>
                
                <!-- Basic -->
                <div class="price-card">
                    <div class="plan-name"><?= __('plan_basic') ?></div>
                    <div class="plan-desc"><?= __('price_ld_basic_desc') ?></div>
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
                    <div class="plan-desc"><?= __('price_ld_std_desc') ?></div>
                    <div class="plan-price text-gradient">1.199.000 <span class="currency" style="color:#3b82f6;">đ</span></div>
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
                    <div class="plan-desc"><?= __('price_ld_pre_desc') ?></div>
                    <div class="plan-price text-gradient">2.299.000 <span class="currency" style="color:#a855f7;">đ</span></div>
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

            <!-- 2. WEB GIỚI THIỆU -->
            <div class="pricing-grid" id="pricing-business" style="display: none;">
                <div class="pricing-desc-header"><?= __('price_biz_desc') ?></div>
                
                <div class="price-card">
                    <div class="plan-name"><?= __('plan_basic') ?></div>
                    <div class="plan-desc"><?= __('price_biz_basic_desc') ?></div>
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
                <div class="price-card popular">
                    <div class="popular-badge"><?= __('plan_popular') ?></div>
                    <div class="plan-name"><?= __('plan_standard') ?></div>
                    <div class="plan-desc"><?= __('price_biz_std_desc') ?></div>
                    <div class="plan-price text-gradient">2.999.000 <span class="currency" style="color:#3b82f6;">đ</span></div>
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
                <div class="price-card premium">
                    <div class="plan-name text-gradient"><?= __('plan_premium') ?></div>
                    <div class="plan-desc"><?= __('price_biz_pre_desc') ?></div>
                    <div class="plan-price text-gradient">3.999.000 <span class="currency" style="color:#a855f7;">đ</span></div>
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

            <!-- 3. WEB TMĐT -->
            <div class="pricing-grid" id="pricing-ecommerce" style="display: none;">
                <div class="pricing-desc-header"><?= __('price_ec_desc') ?></div>
                
                <div class="price-card">
                    <div class="plan-name"><?= __('plan_basic') ?></div>
                    <div class="plan-desc"><?= __('price_ec_basic_desc') ?></div>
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
                <div class="price-card popular">
                    <div class="popular-badge"><?= __('plan_popular') ?></div>
                    <div class="plan-name"><?= __('plan_standard') ?></div>
                    <div class="plan-desc"><?= __('price_ec_std_desc') ?></div>
                    <div class="plan-price text-gradient">4.499.000 <span class="currency" style="color:#3b82f6;">đ</span></div>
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
                <div class="price-card premium">
                    <div class="plan-name text-gradient"><?= __('plan_premium') ?></div>
                    <div class="plan-desc"><?= __('price_ec_pre_desc') ?></div>
                    <div class="plan-price text-gradient">5.999.000 <span class="currency" style="color:#a855f7;">đ</span></div>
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
</main>

<?php include_once $_SERVER['DOCUMENT_ROOT'] . '/includes/footer.php'; ?>
</body>
</html>
