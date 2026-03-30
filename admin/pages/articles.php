<?php
$showForm = isset($_GET['action']) && in_array($_GET['action'], ['add', 'edit']);
$editArticle = null;
if (($_GET['action'] ?? '') === 'edit' && isset($_GET['id'])) {
    $stmt = $pdo->prepare("SELECT * FROM articles WHERE id = ?");
    $stmt->execute([intval($_GET['id'])]);
    $editArticle = $stmt->fetch();
}
?>

<?php if ($showForm): ?>
<!-- Article Form -->
<div class="content-card">
    <div class="card-header">
        <h2 class="card-title"><?= $editArticle ? 'Chỉnh Sửa Bài Viết' : 'Thêm Bài Viết Mới' ?></h2>
        <a href="/admin/?page=articles" class="btn btn-ghost">← Quay Lại</a>
    </div>
    <form method="POST" enctype="multipart/form-data" class="admin-form">
        <?php csrf_field(); ?>
        <input type="hidden" name="action" value="save_article">
        <input type="hidden" name="article_id" value="<?= $editArticle['id'] ?? 0 ?>">
        <input type="hidden" name="existing_thumbnail" value="<?= htmlspecialchars($editArticle['thumbnail'] ?? '') ?>">
        
        <div class="form-grid-2">
            <div class="form-section">
                <h3>Nội Dung</h3>
                <div class="form-group">
                    <label>Tiêu đề <span class="required">*</span></label>
                    <input type="text" name="title" id="articleTitle" value="<?= htmlspecialchars($editArticle['title'] ?? '') ?>" required placeholder="Tiêu đề bài viết...">
                </div>
                <div class="form-group">
                    <label>Slug (URL)</label>
                    <input type="text" name="slug" id="articleSlug" value="<?= htmlspecialchars($editArticle['slug'] ?? '') ?>" placeholder="tieu-de-bai-viet (tự tạo nếu để trống)">
                </div>
                <div class="form-group">
                    <label>Tóm tắt</label>
                    <textarea name="excerpt" rows="3" placeholder="Mô tả ngắn gọn nội dung bài viết..."><?= htmlspecialchars($editArticle['excerpt'] ?? '') ?></textarea>
                </div>
                <div class="form-group">
                    <label>Nội dung bài viết</label>
                    <textarea name="content" rows="15" class="content-editor" placeholder="Viết nội dung bài viết ở đây... Hỗ trợ HTML."><?= htmlspecialchars($editArticle['content'] ?? '') ?></textarea>
                    <small class="form-hint">Hỗ trợ HTML: &lt;h2&gt;, &lt;p&gt;, &lt;strong&gt;, &lt;ul&gt;, &lt;img&gt;, &lt;a&gt;...</small>
                </div>
            </div>
            
            <div class="form-section">
                <h3>Tùy Chọn</h3>
                <div class="form-group">
                    <label>Ảnh thumbnail</label>
                    <div class="upload-zone">
                        <input type="file" name="thumbnail" class="upload-input" accept="image/*">
                        <img src="<?= htmlspecialchars($editArticle['thumbnail'] ?? '') ?>" class="upload-preview" style="<?= empty($editArticle['thumbnail']) ? 'display:none' : '' ?>">
                        <div class="upload-placeholder" style="<?= !empty($editArticle['thumbnail']) ? 'display:none' : '' ?>">
                            <svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><rect x="3" y="3" width="18" height="18" rx="2"/><circle cx="8.5" cy="8.5" r="1.5"/><polyline points="21 15 16 10 5 21"/></svg>
                            <span>Kéo thả hoặc nhấn để chọn ảnh</span>
                            <small>JPG, PNG, WebP — Tối đa 5MB</small>
                        </div>
                    </div>
                </div>
                <div class="form-group">
                    <label>Trạng thái</label>
                    <select name="status">
                        <option value="published" <?= ($editArticle['status'] ?? 'published') === 'published' ? 'selected' : '' ?>>Xuất bản</option>
                        <option value="draft" <?= ($editArticle['status'] ?? '') === 'draft' ? 'selected' : '' ?>>Nháp</option>
                    </select>
                </div>
                <?php if ($editArticle): ?>
                <div class="form-group">
                    <label>Thông tin</label>
                    <div class="info-box">
                        <p>📅 Tạo: <?= date('d/m/Y H:i', strtotime($editArticle['created_at'])) ?></p>
                        <p>👁️ Lượt xem: <?= number_format($editArticle['views']) ?></p>
                    </div>
                </div>
                <?php endif; ?>
            </div>
        </div>
        
        <div class="form-actions">
            <a href="/admin/?page=articles" class="btn btn-ghost">Hủy</a>
            <button type="submit" class="btn btn-primary">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"/><polyline points="17 21 17 13 7 13 7 21"/></svg>
                <?= $editArticle ? 'Cập Nhật' : 'Đăng Bài' ?>
            </button>
        </div>
    </form>
</div>

<?php else: ?>
<!-- Article List -->
<div class="content-card">
    <div class="card-header">
        <h2 class="card-title">Danh Sách Bài Viết (<?= $stats['articles'] ?>)</h2>
        <a href="/admin/?page=articles&action=add" class="btn btn-primary">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
            Thêm Bài Viết
        </a>
    </div>
    <?php
    $articles = $pdo->query("SELECT * FROM articles ORDER BY created_at DESC")->fetchAll();
    if ($articles): ?>
    <div class="data-table-wrap">
        <table class="data-table">
            <thead>
                <tr><th>Ảnh</th><th>Tiêu Đề</th><th>Slug</th><th>Lượt Xem</th><th>Trạng Thái</th><th>Ngày Tạo</th><th>Thao Tác</th></tr>
            </thead>
            <tbody>
                <?php foreach ($articles as $a): ?>
                <tr>
                    <td><div class="table-thumb"><?php if(!empty($a['thumbnail'])): ?><img src="<?= htmlspecialchars($a['thumbnail']) ?>" alt=""><?php else: ?><div class="thumb-placeholder">📝</div><?php endif; ?></div></td>
                    <td><strong><?= htmlspecialchars($a['title']) ?></strong></td>
                    <td><code class="slug-code"><?= htmlspecialchars($a['slug']) ?></code></td>
                    <td><?= number_format($a['views'] ?? 0) ?></td>
                    <td><span class="status-badge status-<?= $a['status'] ?? 'published' ?>"><?= ($a['status'] ?? 'published') === 'published' ? 'Xuất bản' : 'Nháp' ?></span></td>
                    <td><?= date('d/m/Y', strtotime($a['created_at'])) ?></td>
                    <td>
                        <div class="action-btns">
                            <a href="/bai-viet/chi-tiet.php?slug=<?= urlencode($a['slug']) ?>" class="btn-icon" title="Xem" target="_blank">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
                            </a>
                            <a href="/admin/?page=articles&action=edit&id=<?= $a['id'] ?>" class="btn-icon" title="Sửa">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
                            </a>
                            <form method="POST" onsubmit="return confirm('Xóa bài viết này?')" style="display:inline">
                                <?php csrf_field(); ?>
                                <input type="hidden" name="action" value="delete_article">
                                <input type="hidden" name="article_id" value="<?= $a['id'] ?>">
                                <button type="submit" class="btn-icon btn-danger" title="Xóa">
                                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="3 6 5 6 21 6"/><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/></svg>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <?php else: ?>
    <div class="empty-state">
        <svg width="64" height="64" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/></svg>
        <p>Chưa có bài viết nào</p>
        <a href="/admin/?page=articles&action=add" class="btn btn-primary">Viết Bài Đầu Tiên</a>
    </div>
    <?php endif; ?>
</div>
<?php endif; ?>
