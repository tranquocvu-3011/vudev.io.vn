<?php 
require_once $_SERVER['DOCUMENT_ROOT'] . '/includes/lang.php';
require_once $_SERVER['DOCUMENT_ROOT'] . '/includes/db.php';
$current_page = 'lien-he';
$contactSuccess = false;
$contactError = '';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}
if (!isset($_SESSION['last_submit_time'])) {
    $_SESSION['last_submit_time'] = 0;
}

// Handle contact form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['contact_submit'])) {
    $fullname = trim($_POST['fullname'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $msg = trim($_POST['message'] ?? '');
    
    $csrf = $_POST['csrf_token'] ?? '';
    if (empty($fullname) || empty($msg)) {
        $contactError = 'Vui lòng điền đầy đủ thông tin!';
    } elseif (!hash_equals($_SESSION['csrf_token'], $csrf)) {
        $contactError = 'Xác thực bảo mật thất bại. Vui lòng tải lại trang!';
    } elseif (time() - $_SESSION['last_submit_time'] < 60) {
        $contactError = 'Bạn thao tác quá nhanh! Vui lòng chờ 1 phút để tiếp tục.';
    } else {
        try {
            $pdo->exec("CREATE TABLE IF NOT EXISTS `contacts` (
                `id` INT AUTO_INCREMENT PRIMARY KEY,
                `fullname` VARCHAR(255) NOT NULL,
                `phone` VARCHAR(50) DEFAULT '',
                `email` VARCHAR(255) DEFAULT '',
                `message` TEXT NOT NULL,
                `is_read` TINYINT(1) DEFAULT 0,
                `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
            $stmt = $pdo->prepare("INSERT INTO contacts (fullname, phone, email, message) VALUES (?, ?, ?, ?)");
            $stmt->execute([$fullname, $phone, $email, $msg]);
            $contactSuccess = true;
            $_SESSION['last_submit_time'] = time();
        } catch (PDOException $e) {
            $contactError = 'Có lỗi xảy ra, vui lòng thử lại!';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="<?= $current_lang ?? 'vi' ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= __('contact_meta_title') ?></title>
    <meta name="description" content="<?= __('contact_meta_desc') ?>">
    <meta name="keywords" content="liên hệ VUDEV, thiết kế website, báo giá web, contact, Trần Quốc Vũ, tư vấn thiết kế">
    <?php include_once $_SERVER['DOCUMENT_ROOT'] . '/includes/seo.php'; ?>
    <?php seo_social(__('contact_meta_title'), __('contact_meta_desc')); ?>
    <?php seo_jsonld([
        '@context' => 'https://schema.org',
        '@type' => 'ContactPage',
        'mainEntity' => [
            '@type' => 'Organization',
            'name' => 'VUDEV',
            'telephone' => '+84-869-226-687',
            'email' => 'tranquocvu301105@gmail.com',
            'url' => 'https://vudev.io.vn',
            'contactPoint' => [
                '@type' => 'ContactPoint',
                'telephone' => '+84-869-226-687',
                'contactType' => 'customer service',
                'availableLanguage' => ['Vietnamese', 'English']
            ]
        ]
    ]); ?>
    <link rel="stylesheet" href="/assets/css/home.css?v=<?= filemtime($_SERVER['DOCUMENT_ROOT'] . '/assets/css/home.css') ?>">
    <link rel="stylesheet" href="/assets/css/contact.css?v=<?= filemtime($_SERVER['DOCUMENT_ROOT'] . '/assets/css/contact.css') ?>">
    <script src="/assets/js/home.js?v=<?= filemtime($_SERVER['DOCUMENT_ROOT'] . '/assets/js/home.js') ?>" defer></script>
</head>
<body>
<?php include_once $_SERVER['DOCUMENT_ROOT'] . '/includes/loader.php'; ?>
<?php include_once $_SERVER['DOCUMENT_ROOT'] . '/includes/header.php'; ?>

<main>
    <!-- ===== HERO SECTION ===== -->
    <section class="contact-hero">
        <!-- Animated background particles -->
        <div class="hero-particles">
            <div class="particle p1"></div>
            <div class="particle p2"></div>
            <div class="particle p3"></div>
            <div class="particle p4"></div>
            <div class="particle p5"></div>
            <div class="particle p6"></div>
        </div>
        <div class="hero-glow-orb orb-1"></div>
        <div class="hero-glow-orb orb-2"></div>
        
        <div class="hero-inner" data-animate="fade-up">
            <span class="contact-badge">
                <span class="badge-dot"></span>
                <?= __('contact_badge') ?>
            </span>
            <h1 class="contact-title"><?= __('contact_title') ?></h1>
            <p class="contact-subtitle"><?= __('contact_subtitle') ?></p>
        </div>
    </section>

    <!-- ===== CONTACT GRID SECTION ===== -->
    <section class="contact-section">
        <div class="contact-container">
            
            <!-- LEFT COLUMN: INFO BOX -->
            <div class="contact-info-box" data-animate="fade-right">
                <!-- Viền gradient chạy xung quanh -->
                <div class="info-box-border"></div>
                
                <div class="info-group">
                    <h3 class="info-heading">
                        <span class="heading-icon blue-glow">
                            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5z"></path></svg>
                        </span>
                        <?= __('contact_direct') ?>
                    </h3>
                    <ul class="info-list">
                        <li class="info-item" data-animate="fade-up" data-delay="100">
                            <a href="tel:0869226687" class="info-icon pulse-blue" title="Gọi điện">
                                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"></path></svg>
                            </a>
                            <div class="info-text-blk">
                                <span class="info-label"><?= __('contact_phone_label') ?></span>
                                <a href="tel:0869226687" class="info-value">0869 226 687</a>
                            </div>
                        </li>
                        <li class="info-item" data-animate="fade-up" data-delay="200">
                            <a href="mailto:tranquocvu301105@gmail.com" class="info-icon pulse-pink" title="Gửi email">
                                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"></path><polyline points="22,6 12,13 2,6"></polyline></svg>
                            </a>
                            <div class="info-text-blk">
                                <span class="info-label"><?= __('contact_email_label') ?></span>
                                <a href="mailto:tranquocvu301105@gmail.com" class="info-value">tranquocvu301105@gmail.com</a>
                            </div>
                        </li>
                    </ul>
                </div>

                <div class="info-divider"></div>

                <div class="info-group">
                    <h3 class="info-heading">
                        <span class="heading-icon purple-glow">
                            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"></circle><path d="M12 2a14.5 14.5 0 0 0 0 20 14.5 14.5 0 0 0 0-20"></path><path d="M2 12h20"></path></svg>
                        </span>
                        <?= __('contact_network') ?>
                    </h3>
                    <ul class="info-list">
                        <li class="info-item" data-animate="fade-up" data-delay="300">
                            <a href="https://t.me/vudev05" target="_blank" class="info-icon pulse-tele" title="Telegram">
                                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m22 2-7 20-4-9-9-4Z"/><path d="M22 2 11 13"/></svg>
                            </a>
                            <div class="info-text-blk">
                                <span class="info-label">Telegram</span>
                                <a href="https://t.me/vudev05" target="_blank" class="info-value">@vudev05</a>
                            </div>
                        </li>
                        <li class="info-item" data-animate="fade-up" data-delay="400">
                            <a href="https://facebook.com/vudev05" target="_blank" class="info-icon pulse-fb" title="Facebook">
                                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z"></path></svg>
                            </a>
                            <div class="info-text-blk">
                                <span class="info-label">Facebook</span>
                                <a href="https://facebook.com/vudev05" target="_blank" class="info-value">VUDEV.05</a>
                            </div>
                        </li>
                        <li class="info-item" data-animate="fade-up" data-delay="500">
                            <a href="https://github.com/tranquocvu-3011" target="_blank" class="info-icon pulse-gh" title="GitHub">
                                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 19c-5 1.5-5-2.5-7-3m14 6v-3.87a3.37 3.37 0 0 0-.94-2.61c3.14-.35 6.44-1.54 6.44-7A5.44 5.44 0 0 0 20 4.77 5.07 5.07 0 0 0 19.91 1S18.73.65 16 2.48a13.38 13.38 0 0 0-7 0C6.27.65 5.09 1 5.09 1A5.07 5.07 0 0 0 5 4.77a5.44 5.44 0 0 0-1.5 3.78c0 5.42 3.3 6.61 6.44 7A3.37 3.37 0 0 0 9 18.13V22"></path></svg>
                            </a>
                            <div class="info-text-blk">
                                <span class="info-label">GitHub</span>
                                <a href="https://github.com/tranquocvu-3011" target="_blank" class="info-value">tranquocvu-3011</a>
                            </div>
                        </li>
                    </ul>
                </div>

                <!-- Status bar -->
                <div class="status-bar">
                    <span class="status-dot"></span>
                    <?= __('contact_status') ?>
                </div>
            </div>

            <!-- RIGHT COLUMN: FORM BOX -->
            <div class="contact-form-box" data-animate="fade-left">
                <!-- Viền gradient chạy -->
                <div class="form-box-border"></div>
                <div class="form-box-inner">
                    <div class="form-header">
                        <h2 class="form-title"><?= __('contact_form_title') ?></h2>
                        <p class="form-desc"><?= __('contact_form_desc') ?></p>
                    </div>
                    
                    <?php if ($contactSuccess): ?>
                    <div style="text-align:center;padding:40px 20px;">
                        <svg width="64" height="64" viewBox="0 0 24 24" fill="none" stroke="#00b894" stroke-width="2"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
                        <h3 style="color:#00b894;margin:16px 0 8px;font-size:20px;">Gửi thành công!</h3>
                        <p style="color:rgba(255,255,255,.6);font-size:14px;">Cảm ơn bạn đã liên hệ. Chúng tôi sẽ phản hồi sớm nhất!</p>
                    </div>
                    <?php else: ?>
                    <?php if ($contactError): ?><div style="background:rgba(231,76,60,.1);border:1px solid rgba(231,76,60,.3);color:#e74c3c;padding:10px 16px;border-radius:8px;margin-bottom:16px;font-size:13px;"><?= htmlspecialchars($contactError) ?></div><?php endif; ?>
                    <form action="" method="POST" id="vudevContactForm" autocomplete="off">
                        <div class="form-row">
                            <div class="input-group">
                                <input type="text" class="input-control" id="fullname" name="fullname" placeholder=" " required>
                                <label for="fullname" class="input-label"><?= __('contact_form_name') ?></label>
                                <div class="input-highlight"></div>
                            </div>
                            <div class="input-group">
                                <input type="tel" class="input-control" id="phone" name="phone" placeholder=" " required>
                                <label for="phone" class="input-label"><?= __('contact_form_phone') ?></label>
                                <div class="input-highlight"></div>
                            </div>
                        </div>
                        
                        <div class="input-group">
                            <input type="email" class="input-control" id="email" name="email" placeholder=" ">
                            <label for="email" class="input-label"><?= __('contact_form_email') ?></label>
                            <div class="input-highlight"></div>
                        </div>

                        <div class="input-group">
                            <textarea class="input-control" id="message" name="message" placeholder=" " required></textarea>
                            <label for="message" class="input-label"><?= __('contact_form_message') ?></label>
                            <div class="input-highlight"></div>
                        </div>

                        <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token'] ?>">
                        <input type="hidden" name="contact_submit" value="1">
                        <button type="submit" class="submit-btn" id="submitBtn">
                            <span class="btn-text"><?= __('contact_form_submit') ?></span>
                            <span class="btn-icon">
                                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="5" y1="12" x2="19" y2="12"></line><polyline points="12 5 19 12 12 19"></polyline></svg>
                            </span>
                            <span class="btn-shine"></span>
                        </button>
                    </form>
                    <?php endif; ?>
                </div>
            </div>
            
        </div>
    </section>
</main>

<?php include_once $_SERVER['DOCUMENT_ROOT'] . '/includes/footer.php'; ?>

<!-- Scroll Animations -->
<script>
document.addEventListener('DOMContentLoaded', () => {
    const animElements = document.querySelectorAll('[data-animate]');
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                const delay = entry.target.getAttribute('data-delay') || 0;
                setTimeout(() => {
                    entry.target.classList.add('animated');
                }, delay);
                observer.unobserve(entry.target);
            }
        });
    }, { threshold: 0.1 });
    animElements.forEach(el => observer.observe(el));

    // Magnetic Buttons
    const submitBtn = document.getElementById('submitBtn');
    if (submitBtn) {
        submitBtn.addEventListener('mousemove', (e) => {
            const rect = submitBtn.getBoundingClientRect();
            const x = e.clientX - rect.left - rect.width / 2;
            const y = e.clientY - rect.top - rect.height / 2;
            submitBtn.style.transform = `translate(${x * 0.15}px, ${y * 0.15}px)`;
        });
        submitBtn.addEventListener('mouseleave', () => {
            submitBtn.style.transform = 'translate(0, 0)';
        });
    }

    // Input ripple effect
    document.querySelectorAll('.input-control').forEach(input => {
        input.addEventListener('focus', function() {
            const highlight = this.parentElement.querySelector('.input-highlight');
            if (highlight) highlight.classList.add('active');
        });
        input.addEventListener('blur', function() {
            const highlight = this.parentElement.querySelector('.input-highlight');
            if (highlight) highlight.classList.remove('active');
        });
    });
});
</script>
</body>
</html>
