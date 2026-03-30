<?php
/**
 * VUDEV Header - Premium Minimalist Edition
 */
require_once $_SERVER['DOCUMENT_ROOT'] . '/includes/lang.php';

if (!isset($current_page)) {
    $current_page = basename($_SERVER['PHP_SELF'], '.php');
}
?>
<!-- Fonts -->
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<!-- CSS -->
<link rel="stylesheet" href="/assets/css/header.css?v=2.2">

<header class="vudev-header" id="vudevHeader">
    <!-- Khối viền trượt độc lập để tránh rỉ màu vào trong -->
    <div class="animated-border" aria-hidden="true"></div>
    
    <div class="header-container">
        
        <!-- ===== 1. LOGO ===== -->
        <a href="/" class="vudev-logo" aria-label="VUDEV - Trang chủ">
            <span class="logo-text">VUDEV</span>
        </a>

        <!-- ===== 2. DEKSTOP NAV ===== -->
        <div class="header-right">
            <nav aria-label="Menu chính" class="desktop-nav">
                <ul class="nav-menu" id="navMenu">
                    <div class="nav-highlight" aria-hidden="true" id="navHighlight"></div>
                    <li>
                        <a href="/" class="nav-link <?= ($current_page === 'index' || $current_page === '') ? 'active' : '' ?>">
                            <svg class="nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m3 9 9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/></svg>
                            <span><?= __('nav_home') ?></span>
                        </a>
                    </li>
                    <li>
                        <a href="/bai-viet" class="nav-link <?= ($current_page === 'bai-viet') ? 'active' : '' ?>">
                            <svg class="nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/><polyline points="10 9 9 9 8 9"/></svg>
                            <span><?= __('nav_blog') ?></span>
                        </a>
                    </li>
                    <li>
                        <a href="/ma-nguon" class="nav-link <?= ($current_page === 'ma-nguon') ? 'active' : '' ?>">
                            <svg class="nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m18 16 4-4-4-4"/><path d="m6 8-4 4 4 4"/><path d="m14.5 4-5 16"/></svg>
                            <span><?= __('nav_source_code') ?></span>
                        </a>
                    </li>
                    <li>
                        <a href="/gioi-thieu" class="nav-link <?= ($current_page === 'gioi-thieu') ? 'active' : '' ?>">
                            <svg class="nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M16 21v-2a4 4 0 0 0-4-4H5c-1.1 0-2 .9-2 2v2"/><circle cx="8.5" cy="7" r="4"/><line x1="20" y1="8" x2="20" y2="14"/><line x1="23" y1="11" x2="17" y2="11"/></svg>
                            <span><?= __('nav_about') ?></span>
                        </a>
                    </li>
                    <li>
                        <a href="/chi-phi" class="nav-link <?= ($current_page === 'chi-phi') ? 'active' : '' ?>">
                            <svg class="nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="1" x2="12" y2="23"/><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg>
                            <span><?= __('nav_pricing') ?></span>
                        </a>
                    </li>
                    <li>
                        <a href="/lien-he" class="nav-link <?= ($current_page === 'lien-he') ? 'active' : '' ?>">
                            <svg class="nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>
                            <span><?= __('nav_contact') ?></span>
                        </a>
                    </li>
                    <!-- Cửa Hàng (Thường) -->
                    <li>
                        <a href="https://vudev.shop" class="nav-link store-link">
                            <svg class="nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M6 2 3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"/><line x1="3" y1="6" x2="21" y2="6"/><path d="M16 10a4 4 0 0 1-8 0"/></svg>
                            <span><?= __('nav_store') ?></span>
                        </a>
                    </li>
                </ul>
            </nav>

            <!-- TOOLS -->
            <div class="header-tools">
                <button class="tool-btn theme-toggle" aria-label="Giao diện sáng/tối" title="Chuyển đổi giao diện">
                    <svg class="icon-sun" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="5"/><line x1="12" y1="1" x2="12" y2="3"/><line x1="12" y1="21" x2="12" y2="23"/><line x1="4.22" y1="4.22" x2="5.64" y2="5.64"/><line x1="18.36" y1="18.36" x2="19.78" y2="19.78"/><line x1="1" y1="12" x2="3" y2="12"/><line x1="21" y1="12" x2="23" y2="12"/><line x1="4.22" y1="19.78" x2="5.64" y2="18.36"/><line x1="18.36" y1="5.64" x2="19.78" y2="4.22"/></svg>
                    <svg class="icon-moon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"/></svg>
                </button>
                <a href="?lang=<?= $current_lang === 'vi' ? 'en' : 'vi' ?>" class="tool-btn lang-toggle" title="Chuyển đổi ngôn ngữ">
                    <span class="lang-text"><?= strtoupper($current_lang) ?></span>
                </a>
            </div>


        </div>
    </div>
</header>

<!-- ===== 3. MOBILE BOTTOM NAVIGATION ===== -->
<nav class="mobile-bottom-nav">
    <div class="animated-border" aria-hidden="true"></div>
    <a href="/" class="bottom-nav-item <?= ($current_page === 'index' || $current_page === '') ? 'active' : '' ?>">
        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="m3 9 9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/></svg>
    </a>
    <a href="/bai-viet" class="bottom-nav-item <?= ($current_page === 'bai-viet') ? 'active' : '' ?>">
        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/><polyline points="10 9 9 9 8 9"/></svg>
    </a>
    <a href="/ma-nguon" class="bottom-nav-item <?= ($current_page === 'ma-nguon') ? 'active' : '' ?>">
        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="m18 16 4-4-4-4"/><path d="m6 8-4 4 4 4"/><path d="m14.5 4-5 16"/></svg>
    </a>
    <a href="/gioi-thieu" class="bottom-nav-item <?= ($current_page === 'gioi-thieu') ? 'active' : '' ?>">
        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M16 21v-2a4 4 0 0 0-4-4H5c-1.1 0-2 .9-2 2v2"/><circle cx="8.5" cy="7" r="4"/><line x1="20" y1="8" x2="20" y2="14"/><line x1="23" y1="11" x2="17" y2="11"/></svg>
    </a>
    <a href="/chi-phi" class="bottom-nav-item <?= ($current_page === 'chi-phi') ? 'active' : '' ?>">
        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="1" x2="12" y2="23"/><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg>
    </a>
    <a href="/lien-he" class="bottom-nav-item <?= ($current_page === 'lien-he') ? 'active' : '' ?>">
        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>
    </a>
    <a href="#" class="bottom-nav-item store-link">
        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M6 2 3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"/><line x1="3" y1="6" x2="21" y2="6"/><path d="M16 10a4 4 0 0 1-8 0"/></svg>
    </a>
</nav>

<!-- ===== 4. PREMIUM MODAL CỬA HÀNG ===== -->
<div class="store-modal-overlay" id="storeModalOverlay">
    <div class="store-modal" role="dialog" aria-modal="true">
        <div class="modal-icon-premium">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M6 2 3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"/><line x1="3" y1="6" x2="21" y2="6"/><path d="M16 10a4 4 0 0 1-8 0"/></svg>
        </div>
        <h3 class="modal-title"><?= __('modal_store_title') ?></h3>
        <p class="modal-desc">
            <?= __('modal_store_desc1') ?> <br>
            <span class="premium-text-vudev">VUDEV.SHOP</span><br>
            <?= __('modal_store_desc2') ?>
        </p>
        <div class="modal-actions-premium">
            <button class="btn-premium-no" id="btnStoreCancel"><?= __('btn_no') ?></button>
            <button class="btn-premium-yes" id="btnStoreContinue"><?= __('btn_yes') ?></button>
        </div>
    </div>
</div>

<!-- Header JS -->
<script src="/assets/js/header.js" defer></script>
