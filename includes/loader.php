<?php
/**
 * VUDEV Premium Loading Screen
 * Include ngay sau <body> trên mỗi trang
 */
?>
<!-- VUDEV Loading Screen -->
<div id="vudevLoader" class="vudev-loader">
    <div class="loader-inner">
        <div class="loader-logo">
            <img src="/favicon.png" alt="VUDEV" class="loader-icon">
        </div>
        <div class="loader-text">
            <span class="loader-brand">VUDEV</span>
            <span class="loader-dots">
                <span class="dot">.</span>
                <span class="dot">.</span>
                <span class="dot">.</span>
            </span>
        </div>
        <div class="loader-bar">
            <div class="loader-bar-fill"></div>
        </div>
    </div>
</div>

<style>
/* ===== VUDEV LOADING SCREEN ===== */
.vudev-loader {
    position: fixed;
    inset: 0;
    z-index: 99999;
    display: flex;
    align-items: center;
    justify-content: center;
    background: #0a0a0f;
    transition: opacity 0.5s ease, visibility 0.5s ease;
}

[data-theme="light"] .vudev-loader {
    background: #ffffff;
}

.vudev-loader.hide {
    opacity: 0;
    visibility: hidden;
    pointer-events: none;
}

.loader-inner {
    text-align: center;
    animation: loaderFadeIn 0.4s ease;
}

@keyframes loaderFadeIn {
    from { opacity: 0; transform: translateY(15px); }
    to   { opacity: 1; transform: translateY(0); }
}

/* Logo icon */
.loader-logo {
    margin-bottom: 20px;
}

.loader-icon {
    width: 72px;
    height: 72px;
    object-fit: contain;
    animation: logoPulse 1.8s ease-in-out infinite;
    filter: drop-shadow(0 0 20px rgba(168, 85, 247, 0.3));
}

@keyframes logoPulse {
    0%, 100% { transform: scale(1); opacity: 1; }
    50%      { transform: scale(1.08); opacity: 0.85; }
}

/* Brand text */
.loader-text {
    display: flex;
    align-items: baseline;
    justify-content: center;
    gap: 2px;
    margin-bottom: 24px;
}

.loader-brand {
    font-family: 'Inter', sans-serif;
    font-size: 28px;
    font-weight: 800;
    letter-spacing: 6px;
    background: linear-gradient(135deg, #f9a8d4, #93c5fd);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
}

[data-theme="light"] .loader-brand {
    background: linear-gradient(135deg, #ec4899, #3b82f6);
    -webkit-background-clip: text;
    background-clip: text;
}

/* Animated dots */
.loader-dots {
    display: flex;
    gap: 3px;
    margin-left: 4px;
}

.loader-dots .dot {
    font-family: 'Inter', sans-serif;
    font-size: 28px;
    font-weight: 800;
    background: linear-gradient(135deg, #f9a8d4, #93c5fd);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
    animation: dotBounce 1.4s ease-in-out infinite;
}

.loader-dots .dot:nth-child(1) { animation-delay: 0s; }
.loader-dots .dot:nth-child(2) { animation-delay: 0.2s; }
.loader-dots .dot:nth-child(3) { animation-delay: 0.4s; }

@keyframes dotBounce {
    0%, 60%, 100% { transform: translateY(0); opacity: 0.3; }
    30%           { transform: translateY(-8px); opacity: 1; }
}

/* Progress bar */
.loader-bar {
    width: 200px;
    height: 3px;
    background: rgba(255,255,255,0.08);
    border-radius: 10px;
    overflow: hidden;
    margin: 0 auto;
}

[data-theme="light"] .loader-bar {
    background: rgba(0,0,0,0.06);
}

.loader-bar-fill {
    height: 100%;
    width: 0%;
    border-radius: 10px;
    background: linear-gradient(90deg, #f9a8d4, #a855f7, #3b82f6);
    animation: barFill 1.2s ease-out forwards;
}

@keyframes barFill {
    0%   { width: 0%; }
    40%  { width: 50%; }
    80%  { width: 85%; }
    100% { width: 100%; }
}
</style>

<script>
// Auto-hide loader when page fully loaded
window.addEventListener('load', function() {
    const loader = document.getElementById('vudevLoader');
    if (loader) {
        // Đợi progress bar chạy xong
        setTimeout(function() {
            loader.classList.add('hide');
            // Xóa khỏi DOM sau animation
            setTimeout(function() {
                loader.remove();
            }, 500);
        }, 1400);
    }
});
</script>
