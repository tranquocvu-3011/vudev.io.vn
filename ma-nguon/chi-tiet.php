<?php
require_once $_SERVER['DOCUMENT_ROOT'] . '/includes/db.php';
require_once $_SERVER['DOCUMENT_ROOT'] . '/includes/lang.php';

$slug = isset($_GET['slug']) ? trim($_GET['slug']) : '';
if (empty($slug)) {
    header("Location: /ma-nguon/");
    exit;
}

// Lấy thông tin mã nguồn
$stmt = $pdo->prepare("SELECT * FROM source_codes WHERE slug = ? AND status = 'published' LIMIT 1");
$stmt->execute([$slug]);
$item = $stmt->fetch();

if (!$item) {
    header("Location: /ma-nguon/");
    exit;
}

// Lấy thông tin giá, link
$isFree = stripos(trim($item['price']), 'Miễn phí') !== false || trim($item['price']) === '0';
$priceLabel = $item['price'];
if(empty($priceLabel)) $priceLabel = 'Miễn phí';

$downloadLink = trim($item['download_url']);
if(empty($downloadLink)) {
    $downloadLink = '#'; // Fallback nếu admin nhỡ quên nhập link
}

// Tăng view
$pdo->prepare("UPDATE source_codes SET views = views + 1 WHERE id = ?")->execute([$item['id']]);
$item['views'] += 1;

$current_page = 'ma-nguon';
$title_seo = htmlspecialchars($item['title']) . ' - VUDEV Sources';
$desc_seo = htmlspecialchars($item['description']);
$date = date('d/m/Y', strtotime($item['created_at']));
$thumb = $item['thumbnail'] ? $item['thumbnail'] : '/image.png';

$tags = array_filter(array_map('trim', explode(',', $item['tech_tags'])));
$tagClasses = ['tag-php', 'tag-db', 'tag-ui'];

$protocol = isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http";
$current_url = $protocol . "://" . $_SERVER['HTTP_HOST'] . "/ma-nguon/" . urlencode($slug);
?>
<!DOCTYPE html>
<html lang="<?= $current_lang ?? 'vi' ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $title_seo; ?></title>
    <meta name="description" content="<?php echo $desc_seo; ?>">
    <meta name="keywords" content="source code, mã nguồn web, <?php echo htmlspecialchars($item['title']); ?>">
    <?php include_once $_SERVER['DOCUMENT_ROOT'] . '/includes/seo.php'; ?>
    <?php seo_social($title_seo, $desc_seo, $thumb, 'article'); ?>
    
    <link rel="stylesheet" href="/assets/css/home.css?v=<?= filemtime($_SERVER['DOCUMENT_ROOT'] . '/assets/css/home.css') ?>">
    <link rel="stylesheet" href="/assets/css/blog.css?v=<?= filemtime($_SERVER['DOCUMENT_ROOT'] . '/assets/css/blog.css') ?>">
    <script src="/assets/js/home.js?v=<?= filemtime($_SERVER['DOCUMENT_ROOT'] . '/assets/js/home.js') ?>" defer></script>

    <style>
        .src-detail-header {
            display: flex;
            align-items: flex-start;
            gap: 40px;
            margin-bottom: 60px;
        }
        .src-detail-img-box {
            flex: 1 1 50%;
            position: relative;
            background: rgba(15, 23, 42, 0.4);
            border: 1px solid rgba(255, 255, 255, 0.05);
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 20px 40px rgba(0,0,0,0.3);
        }
        .src-detail-info {
            flex: 1 1 50%;
            display: flex;
            flex-direction: column;
        }
        .src-price-big {
            font-size: 2.5rem;
            font-weight: 800;
            color: #10b981;
            margin: 20px 0;
        }
        .src-price-big.free {
            color: #3b82f6; 
        }
        
        .src-buy-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 12px;
            padding: 16px 36px;
            font-size: 1.15rem;
            font-weight: 600;
            border-radius: 100px;
            background: linear-gradient(90deg, #0ea5e9, #a855f7, #ec4899);
            color: #ffffff !important;
            text-decoration: none;
            box-shadow: 0 10px 30px rgba(168, 85, 247, 0.2);
            transition: all 0.3s;
            border: none;
            cursor: pointer;
            width: 100%;
            margin-bottom: 16px;
        }
        .src-buy-btn:hover {
            transform: translateY(-4px);
            box-shadow: 0 15px 40px rgba(168, 85, 247, 0.4);
        }

        .src-demo-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 12px;
            padding: 16px 36px;
            font-size: 1.15rem;
            font-weight: 600;
            border-radius: 100px;
            background: transparent;
            color: var(--text-color);
            text-decoration: none;
            border: 1px solid rgba(255,255,255,0.2);
            transition: all 0.3s;
            width: 100%;
        }
        .src-demo-btn:hover {
            background: rgba(255,255,255,0.05);
            border-color: rgba(255,255,255,0.4);
        }

        @media (max-width: 768px) {
            .src-detail-header {
                flex-direction: column;
                gap: 24px;
            }
            .src-detail-img-box, .src-detail-info {
                flex: none;
                width: 100%;
            }
        }
    </style>
</head>
<body>
<?php include_once $_SERVER['DOCUMENT_ROOT'] . '/includes/loader.php'; ?>
<?php include_once $_SERVER['DOCUMENT_ROOT'] . '/includes/header.php'; ?>

<main style="padding-top: 120px; min-height: 80vh;">
    <section class="factors-section" style="padding-bottom: 20px;">
        <div class="factors-container" style="max-width: 1000px;">
            
            <a href="/ma-nguon/" style="color: var(--text-muted); text-decoration: none; display: inline-block; margin-bottom: 30px;">
                &larr; <?= __('blog_back_home') ?? 'Quay lại' ?>
            </a>

            <!-- Header Chi Tiết -->
            <div class="src-detail-header">
                <!-- Hình ảnh lớn -->
                <div class="src-detail-img-box">
                    <div class="mac-window" style="margin: 0; box-shadow: none;">
                        <div class="mac-header">
                            <div class="mac-circles">
                                <span class="mac-circle close"></span>
                                <span class="mac-circle min"></span>
                                <span class="mac-circle max"></span>
                            </div>
                            <div class="mac-title" style="flex:1;text-align:center;font-size:12px;color:rgba(255,255,255,0.4);"><?= htmlspecialchars($item['slug'] . '.zip') ?></div>
                        </div>
                        <img src="<?php echo $thumb; ?>" alt="<?php echo htmlspecialchars($item['title']); ?>" style="width: 100%; height: auto; display: block;">
                    </div>
                </div>

                <!-- Info mua hàng -->
                <div class="src-detail-info">
                    <h1 style="font-size: 2rem; font-weight: 800; line-height: 1.3; margin-top: 0; margin-bottom: 12px;">
                        <?php echo htmlspecialchars($item['title']); ?>
                    </h1>
                    
                    <div style="color: var(--text-muted); font-size: 1.05rem; line-height: 1.6; margin-bottom: 20px;">
                        <?php echo nl2br(htmlspecialchars($item['description'])); ?>
                    </div>

                    <?php if(!empty($tags)): ?>
                        <div class="tech-tags" style="margin-bottom: 24px;">
                            <?php foreach ($tags as $i => $tag): ?>
                                <span class="tag <?= $tagClasses[$i % 3] ?>"><?= htmlspecialchars($tag) ?></span>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>

                    <div style="border-top: 1px solid rgba(255,255,255,0.1); padding-top: 20px; font-size: 0.95rem; color: var(--text-muted);">
                        <span style="display:inline-block; margin-right: 16px;">
                            <svg style="vertical-align:-4px;" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect><line x1="16" y1="2" x2="16" y2="6"></line><line x1="8" y1="2" x2="8" y2="6"></line><line x1="3" y1="10" x2="21" y2="10"></line></svg>
                            Ngày đăng: <?= $date ?>
                        </span>
                        <span>
                            <svg style="vertical-align:-4px;" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path><circle cx="12" cy="12" r="3"></circle></svg>
                            Lượt xem: <?= number_format($item['views']) ?>
                        </span>
                    </div>

                    <div class="src-price-big <?= $isFree ? 'free' : '' ?>">
                        <?= htmlspecialchars($priceLabel) ?>
                    </div>

                    <a href="<?= htmlspecialchars($downloadLink) ?>" target="_blank" class="src-buy-btn cursor-hover">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path><polyline points="7 10 12 15 17 10"></polyline><line x1="12" y1="15" x2="12" y2="3"></line></svg>
                        Tải Về / Mua Ngay
                    </a>

                    <?php if(!empty($item['demo_url'])): ?>
                    <a href="<?= htmlspecialchars($item['demo_url']) ?>" target="_blank" class="src-demo-btn cursor-hover">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path><circle cx="12" cy="12" r="3"></circle></svg>
                        Xem Demo Trực Tiếp
                    </a>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Bài viết Mô tả chi tiết -->
            <?php if (!empty(trim($item['content'] ?? ''))): ?>
            <div class="article-content" style="margin-top: 60px; border-top: 1px solid rgba(255,255,255,0.05); padding-top: 40px;">
                <h2 style="font-size: 1.8rem; margin-bottom: 30px;">Thông Tin Chi Tiết</h2>
                <?php echo $item['content']; ?>
            </div>
            <?php endif; ?>
            
            <div style="margin-top: 60px; padding-top: 30px; border-top: 1px solid rgba(255, 255, 255, 0.1); display: flex; align-items: center; justify-content: space-between;">
                <span style="color: #fff; font-weight: 600; font-size: 18px;"><?= __('blog_detail_share') ?? 'Chia sẻ mã nguồn này' ?></span>
                <div style="display: flex; gap: 15px;">
                    <a href="#" class="page-btn cursor-hover" title="Share Facebook">F</a>
                    <a href="#" class="page-btn cursor-hover" title="Share Zalo">Z</a>
                    <a href="#" class="page-btn cursor-hover" title="Copy Link">L</a>
                </div>
            </div>

        </div>
    </section>
</main>

<?php include_once $_SERVER['DOCUMENT_ROOT'] . '/includes/footer.php'; ?>
</body>
</html>
