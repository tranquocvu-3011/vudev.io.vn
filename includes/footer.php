<?php
/**
 * VUDEV Premium Minimal Footer Component
 * Tối ưu thương hiệu, tinh gọn, đẳng cấp, hỗ trợ Light/Dark mode.
 */
?>
<!-- Footer CSS -->
<link rel="stylesheet" href="/assets/css/footer.css">

<footer class="vudev-footer">
    <div class="footer-container">
        
        <!-- ===== 1. Khối CTA Tối Giản ===== -->
        <div class="footer-cta-section">
            <div class="cta-content">
                <h2 class="cta-title"><?= __('footer_cta_title') ?></h2>
                <p class="cta-desc"><?= __('footer_cta_desc') ?></p>
            </div>
            <div class="cta-actions">
                <a href="https://zalo.me/0869226687" target="_blank" class="btn btn-primary"><?= __('footer_btn_zalo') ?></a>
                <a href="https://t.me/vudev05" target="_blank" class="btn btn-outline"><?= __('footer_btn_tele') ?></a>
            </div>
        </div>

        <div class="footer-divider"></div>

        <!-- ===== 2. Main Footer ===== -->
        <div class="footer-main">
            <!-- Cột 1: Thương Hiệu -->
            <div class="footer-col brand-col">
                <a href="/" class="footer-logo">VUDEV</a>
                <p class="brand-desc"><?= __('footer_brand_desc') ?></p>
                <div class="social-links">
                    <a href="https://facebook.com/vudev05" aria-label="Facebook" title="vudev05" target="_blank">
                        <!-- Facebook -->
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z"></path></svg>
                    </a>
                    <a href="https://t.me/vudev05" aria-label="Telegram" title="vudev05" target="_blank">
                        <!-- Telegram -->
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="m22 2-7 20-4-9-9-4Z"/><path d="M22 2 11 13"/></svg>
                    </a>
                    <a href="https://zalo.me/0869226687" aria-label="Zalo" title="0869226687" target="_blank">
                        <!-- Zalo -->
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5z"></path></svg>
                    </a>
                    <a href="https://github.com/tranquocvu-3011" aria-label="GitHub" title="tranquocvu-3011" target="_blank">
                        <!-- GitHub -->
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M9 19c-5 1.5-5-2.5-7-3m14 6v-3.87a3.37 3.37 0 0 0-.94-2.61c3.14-.35 6.44-1.54 6.44-7A5.44 5.44 0 0 0 20 4.77 5.07 5.07 0 0 0 19.91 1S18.73.65 16 2.48a13.38 13.38 0 0 0-7 0C6.27.65 5.09 1 5.09 1A5.07 5.07 0 0 0 5 4.77a5.44 5.44 0 0 0-1.5 3.78c0 5.42 3.3 6.61 6.44 7A3.37 3.37 0 0 0 9 18.13V22"></path></svg>
                    </a>
                </div>
            </div>

            <!-- Cột 2: Điều Hướng -->
            <div class="footer-col accordion-col">
                <h4 class="col-title accordion-title">
                    <?= __('footer_nav_title') ?>
                    <svg class="chevron" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"></polyline></svg>
                </h4>
                <ul class="footer-nav accordion-content">
                    <li><a href="/"><?= __('nav_home') ?></a></li>
                    <li><a href="/bai-viet"><?= __('nav_blog') ?></a></li>
                    <li><a href="/gioi-thieu"><?= __('nav_about') ?></a></li>
                    <li><a href="/chi-phi"><?= __('nav_pricing') ?></a></li>
                    <li><a href="/lien-he"><?= __('nav_contact') ?></a></li>
                    <li><a href="https://vudev.shop"><?= __('nav_store') ?></a></li>
                </ul>
            </div>

            <!-- Cột 3: Dịch Vụ -->
            <div class="footer-col accordion-col">
                <h4 class="col-title accordion-title">
                    <?= __('footer_service_title') ?>
                    <svg class="chevron" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"></polyline></svg>
                </h4>
                <ul class="footer-nav accordion-content">
                    <li><a href="/dich-vu/landing-page"><?= __('footer_srv_landing') ?></a></li>
                    <li><a href="/dich-vu/web-gioi-thieu"><?= __('footer_srv_intro') ?></a></li>
                    <li><a href="/dich-vu/ecommerce"><?= __('footer_srv_ecom') ?></a></li>
                    <li><a href="/dich-vu/theo-yeu-cau"><?= __('footer_srv_custom') ?></a></li>
                    <li><a href="/dich-vu/toi-uu-seo"><?= __('footer_srv_seo') ?></a></li>
                </ul>
            </div>

            <!-- Cột 4: Liên Hệ -->
            <div class="footer-col accordion-col contact-col">
                <h4 class="col-title accordion-title">
                    <?= __('footer_contact_title') ?>
                    <svg class="chevron" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"></polyline></svg>
                </h4>
                <ul class="contact-info accordion-content">
                    <li>
                        <span class="info-label"><?= __('footer_ct_founder') ?></span>
                        <span class="info-text">Trần Quốc Vũ</span>
                    </li>
                    <li>
                        <span class="info-label"><?= __('footer_ct_brand') ?></span>
                        <span class="info-text">VUDEV</span>
                    </li>
                    <li>
                        <span class="info-label"><?= __('footer_ct_phone') ?></span>
                        <a href="tel:0869226687" class="info-text hover-line">0869 226 687</a>
                    </li>
                    <li>
                        <span class="info-label"><?= __('footer_ct_email') ?></span>
                        <a href="mailto:tranquocvu301105@gmail.com" class="info-text hover-line">tranquocvu301105@gmail.com</a>
                    </li>
                </ul>
            </div>
        </div>

        <div class="footer-divider subtle"></div>

        <!-- ===== 3. Footer Bottom ===== -->
        <div class="footer-bottom">
            <div class="copyright">
                &copy; <?= date('Y') ?> VUDEV. by Trần Quốc Vũ.
            </div>
        </div>
    </div>
</footer>

<!-- Footer Runtime JS for Accordion -->
<script>
document.addEventListener('DOMContentLoaded', () => {
    const accordionTitles = document.querySelectorAll('.vudev-footer .accordion-title');
    accordionTitles.forEach(title => {
        title.addEventListener('click', () => {
            if (window.innerWidth <= 640) {
                const col = title.parentElement;
                // Đóng các cột khác nếu muốn (Tuỳ chọn: ở đây cho phép mở nhiều cột)
                col.classList.toggle('active');
            }
        });
    });
});
</script>