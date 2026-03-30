<?php
/**
 * VUDEV Admin Panel - Main Router
 * Multi-page admin với ?page= routing
 */
session_start();
require_once $_SERVER['DOCUMENT_ROOT'] . '/includes/db.php';
require_once $_SERVER['DOCUMENT_ROOT'] . '/includes/lang.php';

// ===== CSRF TOKEN =====
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}
function csrf_field() {
    echo '<input type="hidden" name="csrf_token" value="' . $_SESSION['csrf_token'] . '">';
}
function verify_csrf() {
    return isset($_POST['csrf_token']) && hash_equals($_SESSION['csrf_token'], $_POST['csrf_token']);
}

// ===== AUTO-CREATE ALL TABLES =====
$pdo->exec("CREATE TABLE IF NOT EXISTS `admin_users` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `username` VARCHAR(100) NOT NULL UNIQUE,
    `password` VARCHAR(255) NOT NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");

$pdo->exec("CREATE TABLE IF NOT EXISTS `projects` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `title` VARCHAR(255) NOT NULL,
    `title_en` VARCHAR(255) DEFAULT NULL,
    `description` TEXT NOT NULL,
    `description_en` TEXT DEFAULT NULL,
    `thumbnail` VARCHAR(500) NOT NULL DEFAULT '',
    `url` VARCHAR(500) DEFAULT '#',
    `domain_display` VARCHAR(255) DEFAULT '',
    `tech_tags` VARCHAR(500) DEFAULT '',
    `is_featured` TINYINT(1) DEFAULT 1,
    `sort_order` INT DEFAULT 0,
    `status` ENUM('active','draft') DEFAULT 'active',
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");

$pdo->exec("CREATE TABLE IF NOT EXISTS `articles` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `title` VARCHAR(500) NOT NULL,
    `slug` VARCHAR(500) NOT NULL UNIQUE,
    `excerpt` TEXT DEFAULT NULL,
    `content` LONGTEXT DEFAULT NULL,
    `thumbnail` VARCHAR(500) DEFAULT '',
    `status` ENUM('published','draft') DEFAULT 'published',
    `views` INT DEFAULT 0,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");

$pdo->exec("CREATE TABLE IF NOT EXISTS `source_codes` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `title` VARCHAR(255) NOT NULL,
    `slug` VARCHAR(255) NOT NULL UNIQUE,
    `description` TEXT DEFAULT NULL,
    `content` LONGTEXT DEFAULT NULL,
    `thumbnail` VARCHAR(500) DEFAULT '',
    `price` VARCHAR(100) DEFAULT 'Miễn phí',
    `demo_url` VARCHAR(500) DEFAULT '',
    `download_url` VARCHAR(500) DEFAULT '',
    `tech_tags` VARCHAR(500) DEFAULT '',
    `status` ENUM('published','draft') DEFAULT 'published',
    `views` INT DEFAULT 0,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");

try {
    $pdo->exec("ALTER TABLE source_codes ADD COLUMN content LONGTEXT DEFAULT NULL AFTER description");
} catch(PDOException $e) {
    // Column might already exist, ignore exception
}

$pdo->exec("CREATE TABLE IF NOT EXISTS `contacts` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `fullname` VARCHAR(255) NOT NULL,
    `phone` VARCHAR(50) DEFAULT '',
    `email` VARCHAR(255) DEFAULT '',
    `message` TEXT NOT NULL,
    `is_read` TINYINT(1) DEFAULT 0,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");

$pdo->exec("CREATE TABLE IF NOT EXISTS `settings` (
    `setting_key` VARCHAR(100) PRIMARY KEY,
    `setting_value` TEXT DEFAULT NULL,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");

// Default admin account
$stmtCheck = $pdo->query("SELECT COUNT(*) FROM admin_users");
if ($stmtCheck->fetchColumn() == 0) {
    $defaultPass = password_hash('vudev@2026', PASSWORD_BCRYPT);
    $pdo->prepare("INSERT INTO admin_users (username, password) VALUES (?, ?)")->execute(['admin', $defaultPass]);
}

// ===== AUTH =====
$isLoggedIn = isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true;

// Handle Login
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'login') {
    $username = trim($_POST['username'] ?? '');
    $password = trim($_POST['password'] ?? '');
    $stmt = $pdo->prepare("SELECT * FROM admin_users WHERE username = ? LIMIT 1");
    $stmt->execute([$username]);
    $user = $stmt->fetch();
    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['admin_logged_in'] = true;
        $_SESSION['admin_username'] = $user['username'];
        header('Location: /admin/');
        exit;
    } else {
        $loginError = 'Sai tên đăng nhập hoặc mật khẩu!';
    }
}

// Handle Logout
if (isset($_GET['logout'])) {
    session_destroy();
    header('Location: /admin/');
    exit;
}

// ===== ROUTING =====
$page = $_GET['page'] ?? 'dashboard';
$validPages = ['dashboard', 'projects', 'articles', 'contacts', 'settings', 'password', 'source_codes', 'media'];
if (!in_array($page, $validPages)) $page = 'dashboard';

// Global message
$message = $_SESSION['admin_msg'] ?? '';
$messageType = $_SESSION['admin_msg_type'] ?? '';
unset($_SESSION['admin_msg'], $_SESSION['admin_msg_type']);

function setMsg($msg, $type = 'success') {
    $_SESSION['admin_msg'] = $msg;
    $_SESSION['admin_msg_type'] = $type;
}

// Helper: Upload image
function uploadImage($fileInput, $folder = 'uploads') {
    if (!isset($_FILES[$fileInput]) || $_FILES[$fileInput]['error'] !== UPLOAD_ERR_OK) return null;
    $uploadDir = $_SERVER['DOCUMENT_ROOT'] . '/' . $folder . '/';
    if (!is_dir($uploadDir)) mkdir($uploadDir, 0755, true);
    
    $tmpName = $_FILES[$fileInput]['tmp_name'];
    $mime = mime_content_type($tmpName);
    $filename = time() . '_' . bin2hex(random_bytes(4));
    
    // WebP Auto-convert for optimization
    if (in_array($mime, ['image/jpeg', 'image/png', 'image/webp'])) {
        $destPath = $uploadDir . $filename . '.webp';
        $finalUrl = '/' . $folder . '/' . $filename . '.webp';
        
        $image = null;
        if ($mime == 'image/jpeg') $image = @imagecreatefromjpeg($tmpName);
        elseif ($mime == 'image/png') {
            $image = @imagecreatefrompng($tmpName);
            if ($image) {
                imagepalettetotruecolor($image);
                imagealphablending($image, true);
                imagesavealpha($image, true);
            }
        }
        elseif ($mime == 'image/webp') $image = @imagecreatefromwebp($tmpName);
        
        if ($image !== false) {
            imagewebp($image, $destPath, 85); // 85% quality
            imagedestroy($image);
            return $finalUrl;
        }
    }
    
    // Fallback for gifs or if GD fails
    $ext = strtolower(pathinfo($_FILES[$fileInput]['name'], PATHINFO_EXTENSION));
    $allowed = ['jpg', 'jpeg', 'png', 'webp', 'gif'];
    if (!in_array($ext, $allowed)) return null;
    
    $destPath = $uploadDir . $filename . '.' . $ext;
    if (move_uploaded_file($tmpName, $destPath)) {
        return '/' . $folder . '/' . $filename . '.' . $ext;
    }
    return null;
}

// Helper: Generate slug
function generateSlug($string) {
    $slug = mb_strtolower($string, 'UTF-8');
    $map = ['à'=>'a','á'=>'a','ả'=>'a','ã'=>'a','ạ'=>'a','ă'=>'a','ằ'=>'a','ắ'=>'a','ẳ'=>'a','ẵ'=>'a','ặ'=>'a','â'=>'a','ầ'=>'a','ấ'=>'a','ẩ'=>'a','ẫ'=>'a','ậ'=>'a','đ'=>'d','è'=>'e','é'=>'e','ẻ'=>'e','ẽ'=>'e','ẹ'=>'e','ê'=>'e','ề'=>'e','ế'=>'e','ể'=>'e','ễ'=>'e','ệ'=>'e','ì'=>'i','í'=>'i','ỉ'=>'i','ĩ'=>'i','ị'=>'i','ò'=>'o','ó'=>'o','ỏ'=>'o','õ'=>'o','ọ'=>'o','ô'=>'o','ồ'=>'o','ố'=>'o','ổ'=>'o','ỗ'=>'o','ộ'=>'o','ơ'=>'o','ờ'=>'o','ớ'=>'o','ở'=>'o','ỡ'=>'o','ợ'=>'o','ù'=>'u','ú'=>'u','ủ'=>'u','ũ'=>'u','ụ'=>'u','ư'=>'u','ừ'=>'u','ứ'=>'u','ử'=>'u','ữ'=>'u','ự'=>'u','ỳ'=>'y','ý'=>'y','ỷ'=>'y','ỹ'=>'y','ỵ'=>'y'];
    $slug = strtr($slug, $map);
    $slug = preg_replace('/[^a-z0-9\s-]/', '', $slug);
    $slug = preg_replace('/[\s-]+/', '-', $slug);
    return trim($slug, '-');
}

// ===== PROCESS POST ACTIONS (per page) =====
if ($isLoggedIn && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    
    // --- PROJECTS ---
    if ($action === 'save_project' && verify_csrf()) {
        $id = intval($_POST['project_id'] ?? 0);
        $data = [
            trim($_POST['title'] ?? ''), trim($_POST['title_en'] ?? ''),
            trim($_POST['description'] ?? ''), trim($_POST['description_en'] ?? ''),
            '', trim($_POST['url'] ?? '#'), trim($_POST['domain_display'] ?? ''),
            trim($_POST['tech_tags'] ?? ''), isset($_POST['is_featured']) ? 1 : 0,
            intval($_POST['sort_order'] ?? 0), $_POST['status'] ?? 'active'
        ];
        $thumb = uploadImage('thumbnail', 'uploads/projects') ?? ($_POST['existing_thumbnail'] ?? '');
        $data[4] = $thumb;
        if (empty($data[0]) || empty($data[2])) {
            setMsg('Vui lòng điền đầy đủ tiêu đề và mô tả!', 'error');
        } else {
            try {
                if ($id > 0) {
                    $pdo->prepare("UPDATE projects SET title=?,title_en=?,description=?,description_en=?,thumbnail=?,url=?,domain_display=?,tech_tags=?,is_featured=?,sort_order=?,status=? WHERE id=?")->execute([...$data, $id]);
                    setMsg('Cập nhật dự án thành công!');
                } else {
                    $pdo->prepare("INSERT INTO projects (title,title_en,description,description_en,thumbnail,url,domain_display,tech_tags,is_featured,sort_order,status) VALUES (?,?,?,?,?,?,?,?,?,?,?)")->execute($data);
                    setMsg('Thêm dự án mới thành công!');
                }
            } catch (PDOException $e) { setMsg('Lỗi: ' . $e->getMessage(), 'error'); }
        }
        header('Location: /admin/?page=projects'); exit;
    }
    
    if ($action === 'delete_project' && verify_csrf()) {
        $id = intval($_POST['project_id'] ?? 0);
        if ($id > 0) {
            $stmt = $pdo->prepare("SELECT thumbnail FROM projects WHERE id = ?"); $stmt->execute([$id]); $proj = $stmt->fetch();
            if ($proj && $proj['thumbnail'] && strpos($proj['thumbnail'], '/uploads/') === 0) {
                $fp = $_SERVER['DOCUMENT_ROOT'] . $proj['thumbnail']; if (file_exists($fp)) unlink($fp);
            }
            $pdo->prepare("DELETE FROM projects WHERE id = ?")->execute([$id]);
            setMsg('Đã xóa dự án!');
        }
        header('Location: /admin/?page=projects'); exit;
    }
    
    // --- ARTICLES ---
    if ($action === 'save_article' && verify_csrf()) {
        $id = intval($_POST['article_id'] ?? 0);
        $title = trim($_POST['title'] ?? '');
        $slug = trim($_POST['slug'] ?? '') ?: generateSlug($title);
        $excerpt = trim($_POST['excerpt'] ?? '');
        $content = $_POST['content'] ?? '';
        $status = $_POST['status'] ?? 'published';
        $thumb = uploadImage('thumbnail', 'uploads/articles') ?? ($_POST['existing_thumbnail'] ?? '');
        
        if (empty($title)) { setMsg('Vui lòng nhập tiêu đề bài viết!', 'error'); }
        else {
            try {
                if ($id > 0) {
                    $pdo->prepare("UPDATE articles SET title=?,slug=?,excerpt=?,content=?,thumbnail=?,status=? WHERE id=?")->execute([$title,$slug,$excerpt,$content,$thumb,$status,$id]);
                    setMsg('Cập nhật bài viết thành công!');
                } else {
                    $pdo->prepare("INSERT INTO articles (title,slug,excerpt,content,thumbnail,status) VALUES (?,?,?,?,?,?)")->execute([$title,$slug,$excerpt,$content,$thumb,$status]);
                    setMsg('Thêm bài viết mới thành công!');
                }
            } catch (PDOException $e) { setMsg('Lỗi: ' . $e->getMessage(), 'error'); }
        }
        header('Location: /admin/?page=articles'); exit;
    }
    
    if ($action === 'delete_article' && verify_csrf()) {
        $id = intval($_POST['article_id'] ?? 0);
        if ($id > 0) {
            $stmt = $pdo->prepare("SELECT thumbnail FROM articles WHERE id = ?"); $stmt->execute([$id]); $art = $stmt->fetch();
            if ($art && $art['thumbnail'] && strpos($art['thumbnail'], '/uploads/') === 0) {
                $fp = $_SERVER['DOCUMENT_ROOT'] . $art['thumbnail']; if (file_exists($fp)) unlink($fp);
            }
            $pdo->prepare("DELETE FROM articles WHERE id = ?")->execute([$id]);
            setMsg('Đã xóa bài viết!');
        }
        header('Location: /admin/?page=articles'); exit;
    }
    
    // --- SOURCE CODES ---
    if ($action === 'save_source_code' && verify_csrf()) {
        $src_id = intval($_POST['source_code_id'] ?? 0);
        $title = trim($_POST['title'] ?? '');
        $slug = trim($_POST['slug'] ?? '') ?: generateSlug($title);
        $description = $_POST['description'] ?? '';
        $content = $_POST['content'] ?? '';
        $price = $_POST['price'] ?? 'Miễn phí';
        $demo_url = $_POST['demo_url'] ?? '';
        $download_url = $_POST['download_url'] ?? '';
        $tech_tags = $_POST['tech_tags'] ?? '';
        $status = $_POST['status'] ?? 'published';
        $thumbnail = uploadImage('thumbnail', 'uploads/source_codes') ?? ($_POST['existing_thumbnail'] ?? '');
        
        if (empty($title)) { setMsg('Vui lòng nhập tên mã nguồn!', 'error'); }
        else {
            try {
                if ($src_id > 0) {
                    $stmt = $pdo->prepare("UPDATE source_codes SET title=?, slug=?, description=?, content=?, thumbnail=?, price=?, demo_url=?, download_url=?, tech_tags=?, status=? WHERE id=?");
                    $stmt->execute([$title, $slug, $description, $content, $thumbnail, $price, $demo_url, $download_url, $tech_tags, $status, $src_id]);
                    setMsg('Cập nhật mã nguồn thành công!');
                } else {
                    $stmt = $pdo->prepare("INSERT INTO source_codes (title, slug, description, content, thumbnail, price, demo_url, download_url, tech_tags, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
                    $stmt->execute([$title, $slug, $description, $content, $thumbnail, $price, $demo_url, $download_url, $tech_tags, $status]);
                    setMsg('Thêm mã nguồn mới thành công!');
                }
            } catch (PDOException $e) { setMsg('Lỗi: ' . $e->getMessage(), 'error'); }
        }
        header('Location: /admin/?page=source_codes'); exit;
    }
    
    if ($action === 'delete_source_code' && verify_csrf()) {
        $id = intval($_POST['source_code_id'] ?? 0);
        if ($id > 0) {
            $stmt = $pdo->prepare("SELECT thumbnail FROM source_codes WHERE id = ?"); $stmt->execute([$id]); $src = $stmt->fetch();
            if ($src && $src['thumbnail'] && strpos($src['thumbnail'], '/uploads/') === 0) {
                $fp = $_SERVER['DOCUMENT_ROOT'] . $src['thumbnail']; if (file_exists($fp)) unlink($fp);
            }
            $pdo->prepare("DELETE FROM source_codes WHERE id = ?")->execute([$id]);
            setMsg('Đã xóa mã nguồn!');
        }
        header('Location: /admin/?page=source_codes'); exit;
    }
    
    // --- CONTACTS ---
    if ($action === 'mark_read' && verify_csrf()) {
        $id = intval($_POST['contact_id'] ?? 0);
        if ($id > 0) { $pdo->prepare("UPDATE contacts SET is_read = 1 WHERE id = ?")->execute([$id]); }
        header('Location: /admin/?page=contacts'); exit;
    }
    if ($action === 'delete_contact' && verify_csrf()) {
        $id = intval($_POST['contact_id'] ?? 0);
        if ($id > 0) { $pdo->prepare("DELETE FROM contacts WHERE id = ?")->execute([$id]); setMsg('Đã xóa tin nhắn!'); }
        header('Location: /admin/?page=contacts'); exit;
    }

    // --- MỤC CÀI ĐẶT ---
    if ($action === 'export_database' && verify_csrf()) {
        try {
            $tables = [];
            $result = $pdo->query("SHOW TABLES");
            while ($row = $result->fetch(PDO::FETCH_NUM)) {
                $tables[] = $row[0];
            }
            $sql = "-- VUDEV Database Backup\n-- Date: " . date('Y-m-d H:i:s') . "\n\n";
            foreach ($tables as $table) {
                $sql .= "DROP TABLE IF EXISTS `$table`;\n";
                $row2 = $pdo->query("SHOW CREATE TABLE `$table`")->fetch(PDO::FETCH_NUM);
                $sql .= $row2[1] . ";\n\n";
                $result = $pdo->query("SELECT * FROM `$table`");
                while ($row = $result->fetch(PDO::FETCH_ASSOC)) {
                    $vals = array_map(function($val) use ($pdo) {
                        return $val === null ? 'NULL' : $pdo->quote($val);
                    }, array_values($row));
                    $sql .= "INSERT INTO `$table` VALUES(" . implode(', ', $vals) . ");\n";
                }
                $sql .= "\n\n";
            }
            $filename = "vudev_backup_" . date('Ymd_His') . ".sql";
            header('Content-Type: application/octet-stream');
            header('Content-Disposition: attachment; filename="'.$filename.'"');
            echo $sql;
            exit;
        } catch(Exception $e) {
            setMsg('Lỗi xuất dữ liệu: ' . $e->getMessage(), 'error');
            header('Location: /admin/?page=settings'); exit;
        }
    }

    // --- XÓA FILE (MEDIA) ---
    if ($action === 'delete_media' && verify_csrf()) {
        $path = $_POST['file_path'] ?? '';
        $fullPath = realpath($_SERVER['DOCUMENT_ROOT'] . $path);
        $uploadsDir = realpath($_SERVER['DOCUMENT_ROOT'] . '/uploads');
        if ($fullPath && strpos($fullPath, $uploadsDir) === 0 && is_file($fullPath)) {
            unlink($fullPath);
            setMsg('Đã xoá tệp thành công!');
        } else {
            setMsg('Không thể xoá tệp này!', 'error');
        }
        header('Location: /admin/?page=media'); exit;
    }
    
    // --- SETTINGS ---
    if ($action === 'save_settings' && verify_csrf()) {
        $keys = ['site_name','site_desc','site_phone','site_email','site_address','social_facebook','social_telegram','social_zalo','social_github'];
        foreach ($keys as $k) {
            $v = trim($_POST[$k] ?? '');
            $pdo->prepare("INSERT INTO settings (setting_key, setting_value) VALUES (?, ?) ON DUPLICATE KEY UPDATE setting_value = VALUES(setting_value)")->execute([$k, $v]);
        }
        setMsg('Cập nhật cài đặt thành công!');
        header('Location: /admin/?page=settings'); exit;
    }
    
    // --- PASSWORD ---
    if ($action === 'change_password' && verify_csrf()) {
        $oldPass = $_POST['old_password'] ?? '';
        $newPass = $_POST['new_password'] ?? '';
        $confirmPass = $_POST['confirm_password'] ?? '';
        $stmt = $pdo->prepare("SELECT * FROM admin_users WHERE username = ?");
        $stmt->execute([$_SESSION['admin_username']]);
        $u = $stmt->fetch();
        if (!$u || !password_verify($oldPass, $u['password'])) { setMsg('Mật khẩu cũ không đúng!', 'error'); }
        elseif (strlen($newPass) < 6) { setMsg('Mật khẩu mới phải ít nhất 6 ký tự!', 'error'); }
        elseif ($newPass !== $confirmPass) { setMsg('Xác nhận mật khẩu không khớp!', 'error'); }
        else {
            $pdo->prepare("UPDATE admin_users SET password = ? WHERE id = ?")->execute([password_hash($newPass, PASSWORD_BCRYPT), $u['id']]);
            setMsg('Đổi mật khẩu thành công!');
        }
        header('Location: /admin/?page=password'); exit;
    }
}

// ===== FETCH DATA =====
$stats = [];
if ($isLoggedIn) {
    $stats['projects'] = $pdo->query("SELECT COUNT(*) FROM projects")->fetchColumn();
    $stats['projects_active'] = $pdo->query("SELECT COUNT(*) FROM projects WHERE status='active'")->fetchColumn();
    $stats['articles'] = $pdo->query("SELECT COUNT(*) FROM articles")->fetchColumn();
    $stats['source_codes'] = $pdo->query("SELECT COUNT(*) FROM source_codes")->fetchColumn();
    $stats['articles_views'] = $pdo->query("SELECT COALESCE(SUM(views),0) FROM articles")->fetchColumn();
    $stats['contacts'] = $pdo->query("SELECT COUNT(*) FROM contacts")->fetchColumn();
    $stats['contacts_unread'] = $pdo->query("SELECT COUNT(*) FROM contacts WHERE is_read=0")->fetchColumn();
}

// Helper: get setting
function getSetting($key, $default = '') {
    global $pdo;
    $stmt = $pdo->prepare("SELECT setting_value FROM settings WHERE setting_key = ?");
    $stmt->execute([$key]);
    $r = $stmt->fetch();
    return $r ? $r['setting_value'] : $default;
}
?>
<!DOCTYPE html>
<html lang="vi" data-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex, nofollow">
    <title>VUDEV Admin<?= $isLoggedIn ? ' - ' . ucfirst($page) : '' ?></title>
    <link rel="icon" type="image/png" href="/favicon.png">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="/assets/css/admin.css?v=<?= time() ?>">
</head>
<body>

<?php if (!$isLoggedIn): ?>
<!-- LOGIN -->
<div class="login-wrapper">
    <div class="login-glow"></div>
    <div class="login-card">
        <div class="login-logo">
            <span class="logo-gradient">VUDEV</span>
            <span class="logo-sub">ADMIN PANEL</span>
        </div>
        <?php if (!empty($loginError)): ?>
            <div class="alert alert-error"><?= htmlspecialchars($loginError) ?></div>
        <?php endif; ?>
        <form method="POST" class="login-form">
            <input type="hidden" name="action" value="login">
            <div class="form-group">
                <label>Tên đăng nhập</label>
                <input type="text" name="username" required autofocus placeholder="admin">
            </div>
            <div class="form-group">
                <label>Mật khẩu</label>
                <input type="password" name="password" required placeholder="••••••••">
            </div>
            <button type="submit" class="btn-login">
                <span>Đăng Nhập</span>
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
            </button>
        </form>
    </div>
</div>

<?php else: ?>
<!-- ADMIN LAYOUT -->
<div class="admin-layout">
    <!-- Sidebar -->
    <aside class="admin-sidebar" id="adminSidebar">
        <div class="sidebar-logo">
            <span class="logo-gradient">VUDEV</span>
            <span class="logo-sub">ADMIN</span>
        </div>
        <nav class="sidebar-nav">
            <a href="/admin/?page=dashboard" class="nav-item <?= $page==='dashboard'?'active':'' ?>">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="14" y="14" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/></svg>
                <span>Dashboard</span>
            </a>
            <a href="/admin/?page=projects" class="nav-item <?= $page==='projects'?'active':'' ?>">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="7" width="20" height="14" rx="2" ry="2"/><path d="M16 21V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v16"/></svg>
                <span>Dự Án</span>
            </a>
            <a href="/admin/?page=articles" class="nav-item <?= $page==='articles'?'active':'' ?>">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/></svg>
                <span>Bài Viết</span>
                <?php if ($stats['articles'] > 0): ?><span class="nav-badge"><?= $stats['articles'] ?></span><?php endif; ?>
            </a>
            <a href="/admin/?page=source_codes" class="nav-item <?= $page==='source_codes'?'active':'' ?>">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="m18 16 4-4-4-4"/><path d="m6 8-4 4 4 4"/><path d="m14.5 4-5 16"/></svg>
                <span>Mã Nguồn</span>
                <?php if ($stats['source_codes'] > 0): ?><span class="nav-badge"><?= $stats['source_codes'] ?></span><?php endif; ?>
            </a>
            <a href="/admin/?page=contacts" class="nav-item <?= $page==='contacts'?'active':'' ?>">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>
                <span>Liên Hệ</span>
                <?php if ($stats['contacts_unread'] > 0): ?><span class="nav-badge pulse"><?= $stats['contacts_unread'] ?></span><?php endif; ?>
            </a>
            <a href="/admin/?page=media" class="nav-item <?= $page==='media'?'active':'' ?>">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="18" height="18" rx="2" ry="2"/><circle cx="8.5" cy="8.5" r="1.5"/><polyline points="21 15 16 10 5 21"/></svg>
                <span>Thư Viện Tệp</span>
            </a>
            <a href="/admin/?page=settings" class="nav-item <?= $page==='settings'?'active':'' ?>">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="3"/><path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 0 1 0 2.83 2 2 0 0 1-2.83 0l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-2 2 2 2 0 0 1-2-2v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 0 1-2.83 0 2 2 0 0 1 0-2.83l.06-.06A1.65 1.65 0 0 0 4.68 15a1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1-2-2 2 2 0 0 1 2-2h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 0 1 0-2.83 2 2 0 0 1 2.83 0l.06.06A1.65 1.65 0 0 0 9 4.68a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 2-2 2 2 0 0 1 2 2v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 0 1 2.83 0 2 2 0 0 1 0 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 2 2 2 2 0 0 1-2 2h-.09a1.65 1.65 0 0 0-1.51 1z"/></svg>
                <span>Cài Đặt</span>
            </a>
            <a href="/admin/?page=password" class="nav-item <?= $page==='password'?'active':'' ?>">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
                <span>Đổi Mật Khẩu</span>
            </a>
            <div class="nav-divider"></div>
            <a href="/" class="nav-item" target="_blank">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="2" y1="12" x2="22" y2="12"/><path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"/></svg>
                <span>Xem Website</span>
            </a>
        </nav>
        <div class="sidebar-footer">
            <div class="admin-user">
                <div class="user-avatar"><?= strtoupper(substr($_SESSION['admin_username'] ?? 'A', 0, 1)) ?></div>
                <span><?= htmlspecialchars($_SESSION['admin_username'] ?? 'Admin') ?></span>
            </div>
            <a href="/admin/?logout=1" class="btn-logout" title="Đăng xuất">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg>
            </a>
        </div>
    </aside>
    
    <!-- Sidebar Overlay for Mobile -->
    <div class="sidebar-overlay" id="sidebarOverlay"></div>
    
    <!-- Main Content -->
    <main class="admin-main">
        <header class="admin-header">
            <div class="header-left">
                <button class="mobile-menu-toggle" id="sidebarToggle">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="3" y1="12" x2="21" y2="12"/><line x1="3" y1="6" x2="21" y2="6"/><line x1="3" y1="18" x2="21" y2="18"/></svg>
                </button>
                <h1 class="page-title"><?php
                    $pageTitles = ['dashboard'=>'Dashboard','projects'=>'Quản Lý Dự Án','articles'=>'Quản Lý Bài Viết','source_codes'=>'Quản Lý Mã Nguồn','contacts'=>'Tin Nhắn Liên Hệ','settings'=>'Cài Đặt Website','password'=>'Đổi Mật Khẩu'];
                    echo $pageTitles[$page] ?? 'Dashboard';
                ?></h1>
            </div>
        </header>
        
        <?php if ($message): ?>
            <div class="alert alert-<?= $messageType ?>"><?= htmlspecialchars($message) ?></div>
        <?php endif; ?>
        
        <?php
        // Load page content
        $pageFile = __DIR__ . '/pages/' . $page . '.php';
        if (file_exists($pageFile)) {
            include $pageFile;
        } else {
            echo '<div class="content-card"><p>Trang không tồn tại.</p></div>';
        }
        ?>
    </main>
</div>
<?php endif; ?>

<script>
// Sidebar Toggle & Overlay
const sidebar = document.getElementById('adminSidebar');
const overlay = document.getElementById('sidebarOverlay');

document.getElementById('sidebarToggle')?.addEventListener('click', () => {
    sidebar?.classList.add('open');
    overlay?.classList.add('show');
});

overlay?.addEventListener('click', () => {
    sidebar?.classList.remove('open');
    overlay?.classList.remove('show');
});

// Upload Zone (reusable)
document.querySelectorAll('.upload-zone').forEach(zone => {
    const input = zone.querySelector('.upload-input');
    const preview = zone.querySelector('.upload-preview');
    const placeholder = zone.querySelector('.upload-placeholder');
    if (!input) return;
    zone.addEventListener('click', () => input.click());
    zone.addEventListener('dragover', e => { e.preventDefault(); zone.classList.add('dragover'); });
    zone.addEventListener('dragleave', () => zone.classList.remove('dragover'));
    zone.addEventListener('drop', e => {
        e.preventDefault(); zone.classList.remove('dragover');
        if (e.dataTransfer.files.length) { input.files = e.dataTransfer.files; showPreview(e.dataTransfer.files[0]); }
    });
    input.addEventListener('change', e => { if (e.target.files.length) showPreview(e.target.files[0]); });
    function showPreview(file) {
        if (!file.type.startsWith('image/')) return;
        const reader = new FileReader();
        reader.onload = e => { if(preview){preview.src=e.target.result;preview.style.display='block';} if(placeholder)placeholder.style.display='none'; };
        reader.readAsDataURL(file);
    }
});

// Auto slug
const titleInput = document.getElementById('articleTitle');
const slugInput = document.getElementById('articleSlug');
if (titleInput && slugInput && !slugInput.value) {
    titleInput.addEventListener('input', () => {
        let s = titleInput.value.toLowerCase();
        const map = {'à':'a','á':'a','ả':'a','ã':'a','ạ':'a','ă':'a','ằ':'a','ắ':'a','ẳ':'a','ẵ':'a','ặ':'a','â':'a','ầ':'a','ấ':'a','ẩ':'a','ẫ':'a','ậ':'a','đ':'d','è':'e','é':'e','ẻ':'e','ẽ':'e','ẹ':'e','ê':'e','ề':'e','ế':'e','ể':'e','ễ':'e','ệ':'e','ì':'i','í':'i','ỉ':'i','ĩ':'i','ị':'i','ò':'o','ó':'o','ỏ':'o','õ':'o','ọ':'o','ô':'o','ồ':'o','ố':'o','ổ':'o','ỗ':'o','ộ':'o','ơ':'o','ờ':'o','ớ':'o','ở':'o','ỡ':'o','ợ':'o','ù':'u','ú':'u','ủ':'u','ũ':'u','ụ':'u','ư':'u','ừ':'u','ứ':'u','ử':'u','ữ':'u','ự':'u','ỳ':'y','ý':'y','ỷ':'y','ỹ':'y','ỵ':'y'};
        for(let k in map) s = s.split(k).join(map[k]);
        slugInput.value = s.replace(/[^a-z0-9\s-]/g,'').replace(/[\s-]+/g,'-').replace(/^-|-$/g,'');
    });
}
</script>
</body>
</html>
