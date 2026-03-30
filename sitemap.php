<?php
/**
 * VUDEV Dynamic Sitemap Generator
 * Tự động tạo sitemap.xml từ database + static pages
 */
header('Content-Type: application/xml; charset=utf-8');

require_once $_SERVER['DOCUMENT_ROOT'] . '/includes/db.php';

$base = 'https://vudev.io.vn';
$today = date('Y-m-d');

// Static pages
$pages = [
    ['loc' => '/',            'priority' => '1.0', 'changefreq' => 'weekly'],
    ['loc' => '/gioi-thieu',  'priority' => '0.8', 'changefreq' => 'monthly'],
    ['loc' => '/chi-phi',     'priority' => '0.9', 'changefreq' => 'monthly'],
    ['loc' => '/lien-he',     'priority' => '0.7', 'changefreq' => 'monthly'],
    ['loc' => '/bai-viet',    'priority' => '0.9', 'changefreq' => 'daily'],
];

echo '<?xml version="1.0" encoding="UTF-8"?>';
?>

<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9"
        xmlns:xhtml="http://www.w3.org/1999/xhtml">
<?php foreach ($pages as $p): ?>
    <url>
        <loc><?= $base . $p['loc'] ?></loc>
        <lastmod><?= $today ?></lastmod>
        <changefreq><?= $p['changefreq'] ?></changefreq>
        <priority><?= $p['priority'] ?></priority>
        <xhtml:link rel="alternate" hreflang="vi" href="<?= $base . $p['loc'] ?>?lang=vi" />
        <xhtml:link rel="alternate" hreflang="en" href="<?= $base . $p['loc'] ?>?lang=en" />
    </url>
<?php endforeach; ?>

<?php
// Dynamic articles
try {
    $stmt = $pdo->query("SELECT slug, created_at FROM articles ORDER BY created_at DESC");
    $articles = $stmt->fetchAll();
    foreach ($articles as $art):
        $date = date('Y-m-d', strtotime($art['created_at']));
?>
    <url>
        <loc><?= $base ?>/bai-viet/<?= urlencode($art['slug']) ?></loc>
        <lastmod><?= $date ?></lastmod>
        <changefreq>monthly</changefreq>
        <priority>0.7</priority>
    </url>
<?php
    endforeach;
} catch (Exception $e) {
    // Silent fail - don't break sitemap
}
?>
</urlset>
