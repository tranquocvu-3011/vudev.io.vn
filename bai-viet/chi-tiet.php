<?php
require_once $_SERVER['DOCUMENT_ROOT'] . '/includes/db.php';
require_once $_SERVER['DOCUMENT_ROOT'] . '/includes/lang.php';

$slug = isset($_GET['slug']) ? trim($_GET['slug']) : '';
if (empty($slug)) {
    header("Location: /bai-viet/");
    exit;
}

// Lấy thông tin bài viết
$stmt = $pdo->prepare("SELECT * FROM articles WHERE slug = ? LIMIT 1");
$stmt->execute([$slug]);
$article = $stmt->fetch();

if (!$article) {
    header("Location: /bai-viet/");
    exit;
}

// Tăng view
$pdo->prepare("UPDATE articles SET views = views + 1 WHERE id = ?")->execute([$article['id']]);
$article['views'] += 1;

$current_page = 'bai-viet';
$title_seo = htmlspecialchars($article['title']) . ' - VUDEV';
$desc_seo = htmlspecialchars($article['excerpt']);
$date = date('d/m/Y', strtotime($article['created_at']));
$thumb = $article['thumbnail'] ? $article['thumbnail'] : '/image.png';

// Lấy 3 bài viết liên quan ngẫu nhiên
$stmtRel = $pdo->prepare("SELECT title, slug, thumbnail, created_at, views FROM articles WHERE id != ? ORDER BY RAND() LIMIT 4");
$stmtRel->execute([$article['id']]);
$related = $stmtRel->fetchAll();

$protocol = isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http";
$current_url = $protocol . "://" . $_SERVER['HTTP_HOST'] . "/bai-viet/" . urlencode($slug);
?>
<!DOCTYPE html>
<html lang="<?= $current_lang ?? 'vi' ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $title_seo; ?></title>
    <meta name="description" content="<?php echo $desc_seo; ?>">
    <meta name="keywords" content="thiết kế web, VUDEV, tài khoản premium, chia sẻ kiến thức, seo website, <?php echo htmlspecialchars($article['title']); ?>">
    <?php include_once $_SERVER['DOCUMENT_ROOT'] . '/includes/seo.php'; ?>
    <?php seo_social($title_seo, $desc_seo, $thumb, 'article'); ?>
    <meta property="article:published_time" content="<?php echo date('c', strtotime($article['created_at'])); ?>">
    <meta property="article:author" content="Trần Quốc Vũ">
    <?php seo_jsonld([
        '@context' => 'https://schema.org',
        '@type' => 'Article',
        'mainEntityOfPage' => ['@type' => 'WebPage', '@id' => $current_url],
        'headline' => $article['title'],
        'image' => $thumb,
        'author' => ['@type' => 'Person', 'name' => 'Trần Quốc Vũ', 'url' => 'https://vudev.io.vn'],
        'publisher' => ['@type' => 'Organization', 'name' => 'VUDEV', 'logo' => ['@type' => 'ImageObject', 'url' => 'https://vudev.io.vn/vudev.png']],
        'datePublished' => date('c', strtotime($article['created_at'])),
        'dateModified' => date('c', strtotime($article['created_at'])),
        'description' => $article['excerpt'],
        'wordCount' => str_word_count(strip_tags($article['content'])),
        'inLanguage' => $current_lang ?? 'vi'
    ]); ?>
    <link rel="stylesheet" href="/assets/css/home.css?v=<?= filemtime($_SERVER['DOCUMENT_ROOT'] . '/assets/css/home.css') ?>">
    <link rel="stylesheet" href="/assets/css/blog.css?v=<?= filemtime($_SERVER['DOCUMENT_ROOT'] . '/assets/css/blog.css') ?>">
    <script src="/assets/js/home.js?v=<?= filemtime($_SERVER['DOCUMENT_ROOT'] . '/assets/js/home.js') ?>" defer></script>
</head>
<body>
<?php include_once $_SERVER['DOCUMENT_ROOT'] . '/includes/loader.php'; ?>
<?php include_once $_SERVER['DOCUMENT_ROOT'] . '/includes/header.php'; ?>

<main style="padding-top: 100px;">
    <section class="article-section">
        <div class="article-header">
            <span class="blog-category" style="position: relative; top: auto; left: auto; display: inline-block; margin-bottom: 20px;"><?= __('blog_detail_category') ?></span>
            <h1 class="article-title"><?php echo htmlspecialchars($article['title']); ?></h1>
            
            <div class="article-meta">
                <span class="meta-item">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect><line x1="16" y1="2" x2="16" y2="6"></line><line x1="8" y1="2" x2="8" y2="6"></line><line x1="3" y1="10" x2="21" y2="10"></line></svg>
                    <?php echo $date; ?>
                </span>
                <span class="meta-item">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path><circle cx="12" cy="12" r="3"></circle></svg>
                    <?php echo number_format($article['views']); ?> <?= __('blog_detail_views') ?>
                </span>
                <span class="meta-item">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path><circle cx="12" cy="7" r="4"></circle></svg>
                    <?= __('blog_detail_author') ?>
                </span>
            </div>
        </div>

        <div class="article-thumb-wrapper">
            <img src="<?php echo $thumb; ?>" alt="<?php echo htmlspecialchars($article['title']); ?>">
        </div>

        <div class="article-content">
            <!-- Tóm tắt đầu bài -->
            <div style="font-size: 20px; font-weight: 500; font-style: italic; color: #a855f7; margin-bottom: 40px; border-left: 4px solid #a855f7; padding-left: 20px;">
                "<?php echo nl2br(htmlspecialchars($article['excerpt'])); ?>"
            </div>

            <!-- Nội dung chính chuẩn SEO -->
            <?php echo $article['content']; ?>
        </div>

        <!-- Vùng Share bài viết -->
        <div style="margin-top: 60px; padding-top: 30px; border-top: 1px solid rgba(255, 255, 255, 0.1); display: flex; align-items: center; justify-content: space-between;">
            <span style="color: #fff; font-weight: 600; font-size: 18px;"><?= __('blog_detail_share') ?></span>
            <div style="display: flex; gap: 15px;">
                <a href="#" class="page-btn" title="Share Facebook">F</a>
                <a href="#" class="page-btn" title="Share Zalo">Z</a>
                <a href="#" class="page-btn" title="Copy Link">L</a>
            </div>
        </div>
    </section>

    <!-- Bài viết liên quan -->
    <?php if (count($related) > 0): ?>
    <section class="blog-section" style="padding-top: 0;">
        <div class="factors-header" style="margin-bottom: 40px; text-align: left;">
            <h2 class="factors-heading" style="font-size: 32px;"><?= __('blog_detail_related') ?></h2>
        </div>
        
        <div class="blog-grid related-grid">
            <?php foreach ($related as $rel): 
                $r_date = date('d/m/Y', strtotime($rel['created_at']));
                $r_thumb = $rel['thumbnail'] ? $rel['thumbnail'] : '/image.png';
            ?>
                <a href="/bai-viet/chi-tiet.php?slug=<?php echo $rel['slug']; ?>" class="blog-card">
                    <div class="blog-image-wrapper">
                        <img src="<?php echo $r_thumb; ?>" alt="<?php echo htmlspecialchars($rel['title']); ?>" class="blog-img">
                    </div>
                    <div class="blog-content">
                        <h3 class="blog-card-title" style="font-size: 18px;"><?php echo htmlspecialchars($rel['title']); ?></h3>
                        <div class="blog-meta" style="margin-top: auto; margin-bottom: 0;">
                            <span class="meta-item"><svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect><line x1="16" y1="2" x2="16" y2="6"></line><line x1="8" y1="2" x2="8" y2="6"></line><line x1="3" y1="10" x2="21" y2="10"></line></svg> <?php echo $r_date; ?></span>
                            <span class="meta-item"><svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path><circle cx="12" cy="12" r="3"></circle></svg> <?php echo number_format($rel['views']); ?></span>
                        </div>
                    </div>
                </a>
            <?php endforeach; ?>
        </div>
    </section>
    <?php endif; ?>
</main>

<?php include_once $_SERVER['DOCUMENT_ROOT'] . '/includes/footer.php'; ?>
</body>
</html>
