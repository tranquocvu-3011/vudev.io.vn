<?php 
require_once $_SERVER['DOCUMENT_ROOT'] . '/includes/db.php';
require_once $_SERVER['DOCUMENT_ROOT'] . '/includes/lang.php';
$current_page = 'ma-nguon';

$protocol = isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http";
$current_url = $protocol . "://" . $_SERVER['HTTP_HOST'] . explode('?', $_SERVER['REQUEST_URI'])[0];

// Xử lý Search
$search = rtrim(isset($_GET['q']) ? $_GET['q'] : '');
$whereClauses = ["status = 'published'"];
$params = [];

if (!empty($search)) {
    $whereClauses[] = "(title LIKE :search OR description LIKE :search)";
    $params[':search'] = "%$search%";
}

$whereSQL = "WHERE " . implode(' AND ', $whereClauses);

// Phân trang
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
if ($page < 1) $page = 1;
$limit = 12;
$offset = ($page - 1) * $limit;

// Fetch Database
try {
    // Đếm tổng số
    $countSql = "SELECT COUNT(id) FROM source_codes $whereSQL";
    $stmtCount = $pdo->prepare($countSql);
    $stmtCount->execute($params);
    $totalRows = $stmtCount->fetchColumn();
    $totalPages = ceil($totalRows / $limit);

    $sql = "SELECT * FROM source_codes $whereSQL ORDER BY id DESC LIMIT $limit OFFSET $offset";
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    $items = $stmt->fetchAll();
} catch(Exception $e) {
    // Trường hợp table chưa được tạo
    $items = [];
    $totalRows = 0;
    $totalPages = 0;
}
?>
<!DOCTYPE html>
<html lang="<?= $current_lang ?? 'vi' ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= __('src_meta_title') ?></title>
    <meta name="description" content="<?= __('src_meta_desc') ?>">
    <meta name="keywords" content="source code, mã nguồn web, php, laravel, web bán hàng, landing page">
    <?php include_once $_SERVER['DOCUMENT_ROOT'] . '/includes/seo.php'; ?>
    <?php seo_social(__('src_meta_title'), __('src_meta_desc')); ?>
    <link rel="stylesheet" href="/assets/css/home.css?v=<?= filemtime($_SERVER['DOCUMENT_ROOT'] . '/assets/css/home.css') ?>">
    <link rel="stylesheet" href="/assets/css/blog.css?v=<?= filemtime($_SERVER['DOCUMENT_ROOT'] . '/assets/css/blog.css') ?>">
    <script src="/assets/js/home.js?v=<?= filemtime($_SERVER['DOCUMENT_ROOT'] . '/assets/js/home.js') ?>" defer></script>
    <style>
        .src-price {
            font-size: 1.25rem;
            font-weight: 700;
            color: #10b981; /* Emerald green */
            margin: 12px 0;
            display: inline-block;
        }
        .src-price.free {
            color: #3b82f6; 
        }
        .src-actions {
            display: flex;
            gap: 12px;
            margin-top: auto;
            align-items: center;
        }
        .portfolio-card {
            display: flex;
            flex-direction: column;
            height: 100%;
        }
        .portfolio-content {
            flex-grow: 1;
            display: flex;
            flex-direction: column;
        }
        .portfolio-content p {
            flex-grow: 1;
        }
        .btn-down-src {
            padding: 8px 10px;
            border-radius: 8px;
            background: linear-gradient(135deg, #0ea5e9, #d946ef);
            color: #fff;
            text-decoration: none;
            font-size: 0.75rem;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 4px;
            flex: 1;
            transition: opacity 0.3s;
            text-align: center;
            white-space: nowrap;
        }
        .btn-down-src:hover { opacity: 0.9; }
        .btn-demo-src {
            padding: 8px 10px;
            border-radius: 8px;
            background: rgba(255,255,255,0.05);
            border: 1px solid rgba(255,255,255,0.1);
            color: var(--text-base);
            text-decoration: none;
            font-size: 0.75rem;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 4px;
            flex: 1;
            transition: background 0.3s;
            text-align: center;
            white-space: nowrap;
        }
        .btn-demo-src:hover { background: rgba(255,255,255,0.1); }
        .hero-title-src { font-size: 3rem; font-weight: 900; margin-bottom: 24px; line-height: 1.2; text-align: center; }
        .src-grid {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 20px;
        }
        
        /* OVERRIDE HOMEPAGE CLASES FOR COMPACT 4-COL VIEW */
        .portfolio-card { padding: 16px !important; }
        .portfolio-image-wrapper { margin-bottom: 20px !important; }
        .tech-tags { margin-bottom: 12px !important; gap: 6px !important; }
        .tech-tags .tag { padding: 3px 8px !important; font-size: 0.7rem !important; }
        .portfolio-content h3 {
            font-size: 1.1rem !important;
            line-height: 1.4 !important;
            margin-bottom: 8px !important;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }
        .portfolio-content p {
            font-size: 0.85rem !important;
            line-height: 1.5 !important;
            display: -webkit-box;
            -webkit-line-clamp: 3;
            -webkit-box-orient: vertical;
            overflow: hidden;
            margin-bottom: 12px !important;
        }
        .src-price { margin: 12px 0 0 0; font-size: 1.1rem; }
        .src-actions { flex-direction: row; gap: 8px; margin-top: 16px; }
        @media(max-width: 768px) {
            .src-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
                gap: 12px;
            }
            .portfolio-content { padding: 12px !important; }
            .tech-tags { gap: 4px; margin-bottom: 6px !important; }
            .tech-tags .tag { padding: 2px 6px; font-size: 0.65rem; }
            .portfolio-card h3 { 
                font-size: 0.9rem !important; 
                margin-top: 0; 
                line-height: 1.4;
                display: -webkit-box;
                -webkit-line-clamp: 3;
                -webkit-box-orient: vertical;
                overflow: hidden;
            }
            .portfolio-content p { display: none; }
            .src-price { font-size: 1rem; margin: 8px 0; }
            .src-actions { flex-direction: column; gap: 6px; }
            .btn-demo-src, .btn-down-src { 
                width: 100%; 
                padding: 8px 10px; 
                font-size: 0.8rem;
            }
            .hero-title-src { font-size: 2rem; }
            .mac-header { padding: 6px 8px; }
            .mac-title {
                max-width: 80px;
                white-space: nowrap;
                overflow: hidden;
                text-overflow: ellipsis;
            }
            .mac-circles { gap: 3px; }
            .mac-circle { width: 8px; height: 8px; }
        }
        @media(max-width: 480px) {
            .src-grid { grid-template-columns: repeat(1, minmax(0, 1fr)); }
            .portfolio-content p {
                display: -webkit-box !important;
                margin-bottom: 12px !important;
                -webkit-line-clamp: 2;
                font-size: 0.85rem !important;
            }
            .src-actions { flex-direction: row; }
        }
    </style>
</head>
<body>
<?php include_once $_SERVER['DOCUMENT_ROOT'] . '/includes/loader.php'; ?>
<?php include_once $_SERVER['DOCUMENT_ROOT'] . '/includes/header.php'; ?>

<main>
    <section class="hero" style="min-height: 50vh; padding-top: 150px; padding-bottom: 50px;">
        <div class="hero-glow"></div>
        <div class="hero-content">
            <div class="hero-badge"><?= __('src_badge') ?></div>
            <h1 class="hero-title-src"><?= __('src_hero_title') ?></h1>
            <div class="hero-subtitle">
                <p><?= __('src_hero_sub1') ?></p>
                <p><?= __('src_hero_sub2') ?></p>
            </div>
        </div>
    </section>

    <!-- Danh sách Source Code -->
    <section class="portfolio-section" style="padding-top: 0;">
        <div class="portfolio-container">
            <!-- Tìm kiếm -->
            <div class="blog-tools" style="justify-content: center; margin-bottom: 60px;">
                <form action="/ma-nguon/" method="GET" class="search-box cursor-hover">
                    <input type="text" name="q" class="search-input" placeholder="<?= __('src_search_placeholder') ?>" value="<?php echo htmlspecialchars($search); ?>">
                    <button type="submit" class="search-btn">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line></svg>
                    </button>
                </form>
            </div>

            <?php if (count($items) > 0): ?>
                <div class="src-grid">
                    <?php 
                    $tagClasses = ['tag-php', 'tag-db', 'tag-ui']; 
                    foreach ($items as $item): 
                        $thumb = $item['thumbnail'] ? $item['thumbnail'] : '/image.png';
                        $tags = array_filter(array_map('trim', explode(',', $item['tech_tags'])));
                        $isFree = stripos(trim($item['price']), 'Miễn phí') !== false || trim($item['price']) === '0';
                    ?>
                    <div class="portfolio-card glass-panel cursor-hover">
                        <div class="portfolio-image-wrapper">
                            <a href="/ma-nguon/<?= htmlspecialchars($item['slug']) ?>" style="display: block; width: 100%; height: 100%;">
                                <div class="mac-window">
                                    <div class="mac-header">
                                        <div class="mac-circles">
                                            <span class="mac-circle close"></span>
                                            <span class="mac-circle min"></span>
                                            <span class="mac-circle max"></span>
                                        </div>
                                        <div class="mac-title" style="flex:1;text-align:center;font-size:11px;color:rgba(255,255,255,0.4);"><?= htmlspecialchars($item['slug'] . '.zip') ?></div>
                                    </div>
                                    <div class="mac-body">
                                        <img src="<?php echo htmlspecialchars($thumb); ?>" alt="<?= htmlspecialchars($item['title']) ?>" class="mac-img" loading="lazy">
                                        <div class="portfolio-overlay"></div>
                                    </div>
                                </div>
                            </a>
                        </div>
                        <div class="portfolio-content">
                            <?php if(!empty($tags)): ?>
                            <div class="tech-tags">
                                <?php foreach (array_slice($tags, 0, 4) as $i => $tag): ?>
                                    <span class="tag <?= $tagClasses[$i % 3] ?>"><?= htmlspecialchars($tag) ?></span>
                                <?php endforeach; ?>
                            </div>
                            <?php endif; ?>
                            
                            <h3 style="margin-top: 12px; font-size: 1.25rem;">
                                <a href="/ma-nguon/<?= htmlspecialchars($item['slug']) ?>" style="color: inherit; text-decoration: none;"><?php echo htmlspecialchars($item['title']); ?></a>
                            </h3>
                            <p style="margin-bottom: 8px; font-size: 0.95rem; color: var(--text-muted);"><?php echo nl2br(htmlspecialchars($item['description'])); ?></p>
                            
                            <div class="src-price <?= $isFree ? 'free' : '' ?>">
                                <?= htmlspecialchars($item['price']) ?>
                            </div>

                            <div class="src-actions">
                                <?php if(!empty($item['demo_url'])): ?>
                                <a href="<?= htmlspecialchars($item['demo_url']) ?>" target="_blank" class="btn-demo-src cursor-hover">
                                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path><circle cx="12" cy="12" r="3"></circle></svg>
                                    <?= __('src_btn_demo') ?>
                                </a>
                                <?php endif; ?>

                                <?php if(!empty($item['download_url'])): ?>
                                <a href="<?= htmlspecialchars($item['download_url']) ?>" target="_blank" class="btn-down-src cursor-hover">
                                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path><polyline points="7 10 12 15 17 10"></polyline><line x1="12" y1="15" x2="12" y2="3"></line></svg>
                                    <?= __('src_btn_down') ?>
                                </a>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>

                <!-- Phân trang -->
                <?php if ($totalPages > 1): ?>
                    <div class="pagination" style="margin-top: 50px;">
                        <?php if ($page > 1): ?>
                            <a href="?q=<?php echo urlencode($search); ?>&page=<?php echo $page - 1; ?>" class="page-btn cursor-hover">
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="15 18 9 12 15 6"></polyline></svg>
                            </a>
                        <?php endif; ?>

                        <?php 
                        $startPage = max(1, $page - 2);
                        $endPage = min($totalPages, $page + 2);
                        for ($i = $startPage; $i <= $endPage; $i++): 
                        ?>
                            <a href="?q=<?php echo urlencode($search); ?>&page=<?php echo $i; ?>" class="page-btn <?php echo ($i === $page) ? 'active' : ''; ?> cursor-hover">
                                <?php echo $i; ?>
                            </a>
                        <?php endfor; ?>

                        <?php if ($page < $totalPages): ?>
                            <a href="?q=<?php echo urlencode($search); ?>&page=<?php echo $page + 1; ?>" class="page-btn cursor-hover">
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="9 18 15 12 9 6"></polyline></svg>
                            </a>
                        <?php endif; ?>
                    </div>
                <?php endif; ?>

            <?php else: ?>
                <div style="text-align:center; padding: 50px 0; color: #9ca3af;">
                    <div style="margin-bottom: 24px;">
                        <svg width="64" height="64" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" style="opacity:0.3;"><path d="M22 19a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h5l2 3h9a2 2 0 0 1 2 2z"></path></svg>
                    </div>
                    <h3><?= __('src_no_result') ?></h3>
                    <p><?= __('src_no_result_desc') ?></p>
                    <a href="/" class="btn-glow-border cursor-hover" style="margin-top: 20px; display: inline-block;"><?= __('blog_back_home') ?></a>
                </div>
            <?php endif; ?>
        </div>
    </section>
</main>

<?php include_once $_SERVER['DOCUMENT_ROOT'] . '/includes/footer.php'; ?>
</body>
</html>
