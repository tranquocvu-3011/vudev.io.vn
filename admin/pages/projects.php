<?php
$showForm = isset($_GET['action']) && in_array($_GET['action'], ['add', 'edit']);
$editProject = null;
if ($_GET['action'] ?? '' === 'edit' && isset($_GET['id'])) {
    $stmt = $pdo->prepare("SELECT * FROM projects WHERE id = ?");
    $stmt->execute([intval($_GET['id'])]);
    $editProject = $stmt->fetch();
}
?>

<?php if ($showForm): ?>
<!-- Project Form -->
<div class="content-card">
    <div class="card-header">
        <h2 class="card-title"><?= $editProject ? 'Chỉnh Sửa Dự Án' : 'Thêm Dự Án Mới' ?></h2>
        <a href="/admin/?page=projects" class="btn btn-ghost">← Quay Lại</a>
    </div>
    <form method="POST" enctype="multipart/form-data" class="admin-form">
        <?php csrf_field(); ?>
        <input type="hidden" name="action" value="save_project">
        <input type="hidden" name="project_id" value="<?= $editProject['id'] ?? 0 ?>">
        <input type="hidden" name="existing_thumbnail" value="<?= htmlspecialchars($editProject['thumbnail'] ?? '') ?>">
        
        <div class="form-grid-2">
            <div class="form-section">
                <h3>Thông Tin Dự Án</h3>
                <div class="form-group">
                    <label>Tên dự án (VI) <span class="required">*</span></label>
                    <input type="text" name="title" value="<?= htmlspecialchars($editProject['title'] ?? '') ?>" required placeholder="VD: Thủy Sinh NERI AQUARIUM">
                </div>
                <div class="form-group">
                    <label>Tên dự án (EN)</label>
                    <input type="text" name="title_en" value="<?= htmlspecialchars($editProject['title_en'] ?? '') ?>" placeholder="VD: NERI Aquarium E-Commerce">
                </div>
                <div class="form-group">
                    <label>Mô tả (VI) <span class="required">*</span></label>
                    <textarea name="description" rows="4" required placeholder="Mô tả ngắn về dự án..."><?= htmlspecialchars($editProject['description'] ?? '') ?></textarea>
                </div>
                <div class="form-group">
                    <label>Mô tả (EN)</label>
                    <textarea name="description_en" rows="4" placeholder="Short description in English..."><?= htmlspecialchars($editProject['description_en'] ?? '') ?></textarea>
                </div>
                <div class="form-group">
                    <label>Link dự án</label>
                    <input type="url" name="url" value="<?= htmlspecialchars($editProject['url'] ?? '') ?>" placeholder="https://example.com">
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label>Tên miền hiển thị</label>
                        <input type="text" name="domain_display" value="<?= htmlspecialchars($editProject['domain_display'] ?? '') ?>" placeholder="example.com">
                    </div>
                    <div class="form-group" style="max-width:120px">
                        <label>Thứ tự</label>
                        <input type="number" name="sort_order" value="<?= $editProject['sort_order'] ?? 0 ?>">
                    </div>
                </div>
                <div class="form-group">
                    <label>Công nghệ (phân cách bằng dấu phẩy)</label>
                    <input type="text" name="tech_tags" value="<?= htmlspecialchars($editProject['tech_tags'] ?? '') ?>" placeholder="PHP 8, MySQL, VUDEV UI">
                </div>
            </div>
            
            <div class="form-section">
                <h3>Hình Ảnh & Tùy Chọn</h3>
                <div class="form-group">
                    <label>Ảnh đại diện dự án</label>
                    <div class="upload-zone">
                        <input type="file" name="thumbnail" class="upload-input" accept="image/*">
                        <img src="<?= htmlspecialchars($editProject['thumbnail'] ?? '') ?>" class="upload-preview" style="<?= empty($editProject['thumbnail']) ? 'display:none' : '' ?>">
                        <div class="upload-placeholder" style="<?= !empty($editProject['thumbnail']) ? 'display:none' : '' ?>">
                            <svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><rect x="3" y="3" width="18" height="18" rx="2"/><circle cx="8.5" cy="8.5" r="1.5"/><polyline points="21 15 16 10 5 21"/></svg>
                            <span>Kéo thả hoặc nhấn để chọn ảnh</span>
                            <small>JPG, PNG, WebP — Tối đa 5MB</small>
                        </div>
                    </div>
                </div>
                <div class="form-group">
                    <label>Trạng thái</label>
                    <select name="status">
                        <option value="active" <?= ($editProject['status'] ?? 'active') === 'active' ? 'selected' : '' ?>>Hoạt động</option>
                        <option value="draft" <?= ($editProject['status'] ?? '') === 'draft' ? 'selected' : '' ?>>Ẩn</option>
                    </select>
                </div>
                <div class="form-group">
                    <label class="checkbox-label">
                        <input type="checkbox" name="is_featured" value="1" <?= ($editProject['is_featured'] ?? 1) ? 'checked' : '' ?>>
                        <span>Hiển thị trang chủ (Dự án tiêu biểu)</span>
                    </label>
                </div>
            </div>
        </div>
        
        <div class="form-actions">
            <a href="/admin/?page=projects" class="btn btn-ghost">Hủy</a>
            <button type="submit" class="btn btn-primary">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"/><polyline points="17 21 17 13 7 13 7 21"/><polyline points="7 3 7 8 15 8"/></svg>
                <?= $editProject ? 'Cập Nhật' : 'Tạo Dự Án' ?>
            </button>
        </div>
    </form>
</div>

<?php else: ?>
<!-- Project List -->
<div class="content-card">
    <div class="card-header">
        <h2 class="card-title">Danh Sách Dự Án (<?= $stats['projects'] ?>)</h2>
        <a href="/admin/?page=projects&action=add" class="btn btn-primary">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
            Thêm Dự Án
        </a>
    </div>
    <?php
    $projects = $pdo->query("SELECT * FROM projects ORDER BY sort_order ASC, created_at DESC")->fetchAll();
    if ($projects): ?>
    <div class="data-table-wrap">
        <table class="data-table">
            <thead>
                <tr><th>Ảnh</th><th>Tên Dự Án</th><th>URL</th><th>Công Nghệ</th><th>Trạng Thái</th><th>Thao Tác</th></tr>
            </thead>
            <tbody>
                <?php foreach ($projects as $p): ?>
                <tr>
                    <td><div class="table-thumb"><?php if($p['thumbnail']): ?><img src="<?= htmlspecialchars($p['thumbnail']) ?>" alt=""><?php else: ?><div class="thumb-placeholder">?</div><?php endif; ?></div></td>
                    <td><strong><?= htmlspecialchars($p['title']) ?></strong></td>
                    <td><a href="<?= htmlspecialchars($p['url']) ?>" target="_blank" class="table-link"><?= htmlspecialchars($p['domain_display'] ?: '—') ?></a></td>
                    <td><div class="tech-tags"><?php foreach(explode(',', $p['tech_tags']) as $t): $t=trim($t); if($t): ?><span class="tag"><?= htmlspecialchars($t) ?></span><?php endif; endforeach; ?></div></td>
                    <td><span class="status-badge status-<?= $p['status'] ?>"><?= $p['status'] === 'active' ? 'Hoạt động' : 'Nháp' ?></span></td>
                    <td>
                        <div class="action-btns">
                            <a href="/admin/?page=projects&action=edit&id=<?= $p['id'] ?>" class="btn-icon" title="Sửa">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
                            </a>
                            <form method="POST" onsubmit="return confirm('Xóa dự án này?')" style="display:inline">
                                <?php csrf_field(); ?>
                                <input type="hidden" name="action" value="delete_project">
                                <input type="hidden" name="project_id" value="<?= $p['id'] ?>">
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
        <svg width="64" height="64" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1"><rect x="2" y="7" width="20" height="14" rx="2"/><path d="M16 21V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v16"/></svg>
        <p>Chưa có dự án nào</p>
        <a href="/admin/?page=projects&action=add" class="btn btn-primary">Thêm Dự Án Đầu Tiên</a>
    </div>
    <?php endif; ?>
</div>
<?php endif; ?>
