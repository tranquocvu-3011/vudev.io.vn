<?php 
require_once $_SERVER['DOCUMENT_ROOT'] . '/includes/db.php';
require_once $_SERVER['DOCUMENT_ROOT'] . '/includes/lang.php';
$current_page = 'bai-viet'; 

$protocol = isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http";
$current_url = $protocol . "://" . $_SERVER['HTTP_HOST'] . explode('?', $_SERVER['REQUEST_URI'])[0];
if (!empty($_GET['page']) && $_GET['page'] > 1) {
    $current_url .= "?page=" . (int)$_GET['page'];
}

// Xử lý Search
$search = rtrim(isset($_GET['q']) ? $_GET['q'] : '');
$whereClauses = [];
$params = [];

if (!empty($search)) {
    $whereClauses[] = "title LIKE :search OR content LIKE :search";
    $params[':search'] = "%$search%";
}

$whereSQL = count($whereClauses) > 0 ? "WHERE " . implode(' AND ', $whereClauses) : "";

// Phân trang
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
if ($page < 1) $page = 1;
$limit = 12;
$offset = ($page - 1) * $limit;

// Đếm tổng số bài viết
$countSql = "SELECT COUNT(id) FROM articles $whereSQL";
$stmtCount = $pdo->prepare($countSql);
$stmtCount->execute($params);
$totalRows = $stmtCount->fetchColumn();
$totalPages = ceil($totalRows / $limit);

// Lấy danh sách bài viết
$sql = "SELECT id, title, slug, excerpt, thumbnail, created_at, views FROM articles $whereSQL ORDER BY created_at DESC LIMIT $limit OFFSET $offset";
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$articles = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="<?= $current_lang ?? 'vi' ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= __('blog_meta_title') ?></title>
    <meta name="description" content="<?= __('blog_meta_desc') ?>">
    <meta name="keywords" content="tạo website, thiết kế web, VUDEV, vũ dev, Trần Quốc Vũ, chatGPT, gemini pro, app premium, dịch vụ seo">
    <?php include_once $_SERVER['DOCUMENT_ROOT'] . '/includes/seo.php'; ?>
    <?php seo_social(__('blog_meta_title'), __('blog_meta_desc')); ?>
    <?php seo_jsonld([
        '@context' => 'https://schema.org',
        '@type' => 'CollectionPage',
        'name' => __('blog_meta_title'),
        'description' => __('blog_meta_desc'),
        'url' => $current_url,
        'isPartOf' => ['@type' => 'WebSite', 'name' => 'VUDEV', 'url' => 'https://vudev.io.vn'],
        'publisher' => ['@type' => 'Organization', 'name' => 'VUDEV', 'logo' => ['@type' => 'ImageObject', 'url' => 'https://vudev.io.vn/vudev.png']]
    ]); ?>
    <link rel="stylesheet" href="/assets/css/home.css?v=<?= filemtime($_SERVER['DOCUMENT_ROOT'] . '/assets/css/home.css') ?>">
    <link rel="stylesheet" href="/assets/css/blog.css?v=<?= filemtime($_SERVER['DOCUMENT_ROOT'] . '/assets/css/blog.css') ?>">
    <script src="/assets/js/home.js?v=<?= filemtime($_SERVER['DOCUMENT_ROOT'] . '/assets/js/home.js') ?>" defer></script>
</head>
<body>
<?php include_once $_SERVER['DOCUMENT_ROOT'] . '/includes/loader.php'; ?>
<?php include_once $_SERVER['DOCUMENT_ROOT'] . '/includes/header.php'; ?>

<main>
    <section class="hero" style="min-height: 50vh; padding-top: 150px; padding-bottom: 50px;">
        <div class="hero-glow"></div>
        <div class="hero-content">
            <div class="hero-badge"><?= __('blog_badge') ?></div>
            <h1 class="hero-title"><?= __('blog_hero_title') ?></h1>
            <div class="hero-subtitle">
                <p><?= __('blog_hero_sub1') ?></p>
                <p><?= __('blog_hero_sub2') ?></p>
            </div>
        </div>
    </section>

    <!-- Danh sách bài viết -->
    <section class="blog-section">
        <!-- Tìm kiếm -->
        <div class="blog-tools">
            <form action="/bai-viet/" method="GET" class="search-box">
                <input type="text" name="q" class="search-input" placeholder="<?= __('blog_search_placeholder') ?>" value="<?php echo htmlspecialchars($search); ?>">
                <button type="submit" class="search-btn">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line></svg>
                </button>
            </form>
        </div>

        <?php if (count($articles) > 0): ?>
            <div class="blog-grid">
                <?php foreach ($articles as $art): 
                    $date = date('d/m/Y', strtotime($art['created_at']));
                    $thumb = $art['thumbnail'] ? $art['thumbnail'] : '/image.png';
                ?>
                    <a href="/bai-viet/<?php echo $art['slug']; ?>" class="blog-card">
                        <div class="blog-image-wrapper">
                            <img src="<?php echo $thumb; ?>" alt="<?php echo htmlspecialchars($art['title']); ?>" class="blog-img" loading="lazy">
                            <span class="blog-category"><?= __('blog_category') ?></span>
                        </div>
                        <div class="blog-content">
                            <div class="blog-meta">
                                <span class="meta-item">
                                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect><line x1="16" y1="2" x2="16" y2="6"></line><line x1="8" y1="2" x2="8" y2="6"></line><line x1="3" y1="10" x2="21" y2="10"></line></svg>
                                    <?php echo $date; ?>
                                </span>
                                <span class="meta-item">
                                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path><circle cx="12" cy="12" r="3"></circle></svg>
                                    <?php echo number_format($art['views']); ?>
                                </span>
                            </div>
                            <h3 class="blog-card-title"><?php echo htmlspecialchars($art['title']); ?></h3>
                            <p class="blog-excerpt"><?php echo htmlspecialchars($art['excerpt']); ?></p>
                            <span class="blog-readmore">
                                <?= __('blog_readmore') ?>
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="5" y1="12" x2="19" y2="12"></line><polyline points="12 5 19 12 12 19"></polyline></svg>
                            </span>
                        </div>
                    </a>
                <?php endforeach; ?>
            </div>

            <!-- Phân trang -->
            <?php if ($totalPages > 1): ?>
                <div class="pagination">
                    <?php if ($page > 1): ?>
                        <a href="?q=<?php echo urlencode($search); ?>&page=<?php echo $page - 1; ?>" class="page-btn">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="15 18 9 12 15 6"></polyline></svg>
                        </a>
                    <?php endif; ?>

                    <?php 
                    $startPage = max(1, $page - 2);
                    $endPage = min($totalPages, $page + 2);

                    for ($i = $startPage; $i <= $endPage; $i++): 
                    ?>
                        <a href="?q=<?php echo urlencode($search); ?>&page=<?php echo $i; ?>" class="page-btn <?php echo ($i === $page) ? 'active' : ''; ?>">
                            <?php echo $i; ?>
                        </a>
                    <?php endfor; ?>

                    <?php if ($page < $totalPages): ?>
                        <a href="?q=<?php echo urlencode($search); ?>&page=<?php echo $page + 1; ?>" class="page-btn">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="9 18 15 12 9 6"></polyline></svg>
                        </a>
                    <?php endif; ?>
                </div>
            <?php endif; ?>

        <?php else: ?>
            <div style="text-align:center; padding: 50px 0; color: #9ca3af;">
                <h3><?= __('blog_no_result') ?></h3>
                <p><?= __('blog_no_result_desc') ?></p>
                <a href="/" class="btn-glow-border" style="margin-top: 20px; display: inline-block;"><?= __('blog_back_home') ?></a>
            </div>
        <?php endif; ?>
    </section>
</main>

<?php include_once $_SERVER['DOCUMENT_ROOT'] . '/includes/footer.php'; ?>
</body>
</html>
