<?php
/**
 * VUDEV SEO Helper - Include vào <head> của mỗi trang
 * Cung cấp: favicon, preconnect, hreflang, Open Graph, Twitter Card, JSON-LD, canonical
 */

// Detect base URL
$is_https = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on') || 
            (isset($_SERVER['HTTP_X_FORWARDED_PROTO']) && $_SERVER['HTTP_X_FORWARDED_PROTO'] === 'https');
$_seo_protocol = $is_https ? 'https' : 'http';
$_seo_host = $_SERVER['HTTP_HOST'] ?? 'vudev.io.vn';
$_seo_base = $_seo_protocol . '://' . $_seo_host;
$_seo_path = explode('?', $_SERVER['REQUEST_URI'])[0];
$_seo_canonical = $_seo_base . $_seo_path;

// Detect alt lang
$_seo_alt_lang = ($current_lang ?? 'vi') === 'vi' ? 'en' : 'vi';
?>
<!-- ===== SEO GLOBAL: Favicon ===== -->
<link rel="icon" type="image/png" sizes="64x64" href="/favicon.png">
<link rel="apple-touch-icon" sizes="180x180" href="/favicon.png">
<meta name="theme-color" content="#0a0a0f">

<!-- ===== SEO GLOBAL: Preconnect / DNS Prefetch ===== -->
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link rel="dns-prefetch" href="https://fonts.googleapis.com">

<!-- ===== SEO GLOBAL: Canonical URL ===== -->
<link rel="canonical" href="<?= $_seo_canonical ?>">

<!-- ===== SEO GLOBAL: Hreflang (Song ngữ VI/EN) ===== -->
<link rel="alternate" hreflang="<?= $current_lang ?? 'vi' ?>" href="<?= $_seo_canonical ?>?lang=<?= $current_lang ?? 'vi' ?>">
<link rel="alternate" hreflang="<?= $_seo_alt_lang ?>" href="<?= $_seo_canonical ?>?lang=<?= $_seo_alt_lang ?>">
<link rel="alternate" hreflang="x-default" href="<?= $_seo_canonical ?>">

<!-- ===== SEO GLOBAL: Robots ===== -->
<meta name="robots" content="index, follow, max-snippet:-1, max-image-preview:large, max-video-preview:-1">
<meta name="author" content="Trần Quốc Vũ">

<?php
/**
 * Hàm render Open Graph + Twitter Card
 */
function seo_social($title, $description, $image = '/vudev.png', $type = 'website') {
    global $_seo_base, $_seo_canonical;
    $img = strpos($image, 'http') === 0 ? $image : $_seo_base . $image;
    echo "<!-- Open Graph -->\n";
    echo "<meta property=\"og:type\" content=\"{$type}\">\n";
    echo "<meta property=\"og:title\" content=\"" . htmlspecialchars($title) . "\">\n";
    echo "<meta property=\"og:description\" content=\"" . htmlspecialchars($description) . "\">\n";
    echo "<meta property=\"og:url\" content=\"{$_seo_canonical}\">\n";
    echo "<meta property=\"og:image\" content=\"{$img}\">\n";
    echo "<meta property=\"og:image:width\" content=\"1200\">\n";
    echo "<meta property=\"og:image:height\" content=\"630\">\n";
    echo "<meta property=\"og:site_name\" content=\"VUDEV\">\n";
    echo "<meta property=\"og:locale\" content=\"vi_VN\">\n";
    echo "<!-- Twitter Card -->\n";
    echo "<meta name=\"twitter:card\" content=\"summary_large_image\">\n";
    echo "<meta name=\"twitter:title\" content=\"" . htmlspecialchars($title) . "\">\n";
    echo "<meta name=\"twitter:description\" content=\"" . htmlspecialchars($description) . "\">\n";
    echo "<meta name=\"twitter:image\" content=\"{$img}\">\n";
}

/**
 * Hàm render JSON-LD schema
 */
function seo_jsonld($data) {
    echo '<script type="application/ld+json">' . "\n";
    echo json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT);
    echo "\n</script>\n";
}
?>
