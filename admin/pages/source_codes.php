<?php
if (!isset($isLoggedIn) || !$isLoggedIn) exit;

$action = $_GET['action'] ?? 'list';

if ($action === 'add' || $action === 'edit') {
    $id = intval($_GET['id'] ?? 0);
    $editItem = null;
    if ($id > 0) {
        $stmt = $pdo->prepare("SELECT * FROM source_codes WHERE id = ?");
        $stmt->execute([$id]);
        $editItem = $stmt->fetch();
        if (!$editItem) { setMsg('Mã nguồn không tồn tại!', 'error'); header('Location: /admin/?page=source_codes'); exit; }
    }
?>
    <div class="content-header">
        <h2><?= $id > 0 ? 'Sửa Mã Nguồn: ' . htmlspecialchars($editItem['title']) : 'Thêm Mã Nguồn Mới' ?></h2>
        <a href="/admin/?page=source_codes" class="btn btn-ghost">Quay Lại</a>
    </div>

    <form method="POST" action="/admin/?page=source_codes" enctype="multipart/form-data" class="admin-form">
        <input type="hidden" name="action" value="save_source_code">
        <input type="hidden" name="source_code_id" value="<?= $id ?>">
        <?php csrf_field(); ?>
        
        <div class="form-grid-2">
            <div class="form-section">
                <h3>Thông Tin Cơ Bản</h3>
                
                <div class="form-group">
                    <label>Tên mã nguồn</label>
                    <input type="text" name="title" id="articleTitle" value="<?= htmlspecialchars($editItem['title'] ?? '') ?>" required placeholder="VD: Bán hàng E-Commerce">
                </div>

                <div class="form-group">
                    <label>Slug (Đường dẫn tĩnh)</label>
                    <input type="text" name="slug" id="articleSlug" value="<?= htmlspecialchars($editItem['slug'] ?? '') ?>" placeholder="Để trống để tự tạo từ tên mã nguồn">
                </div>

                <div class="form-group">
                    <label>Mô tả ngắn</label>
                    <textarea name="description" rows="3" placeholder="Mô tả các tính năng chính"><?= htmlspecialchars($editItem['description'] ?? '') ?></textarea>
                </div>
                
                <div class="form-row">
                    <div class="form-group">
                        <label>Giá bán</label>
                        <input type="text" name="price" value="<?= htmlspecialchars($editItem['price'] ?? 'Miễn phí') ?>" placeholder="VD: 500.000đ hoặc Miễn phí">
                    </div>
                </div>
            </div>

            <div class="form-section">
                <h3>Kết Nối & Cấu Hình</h3>
                
                <div class="form-group">
                    <label>Link Demo (Live Preview)</label>
                    <input type="text" name="demo_url" value="<?= htmlspecialchars($editItem['demo_url'] ?? '') ?>" placeholder="https://demo.domain.com">
                </div>
                
                <div class="form-group">
                    <label>Link Tải Về Mua Hàng</label>
                    <input type="text" name="download_url" value="<?= htmlspecialchars($editItem['download_url'] ?? '') ?>" placeholder="https://zalo.me/... hoặc link GG Drive">
                </div>
                
                <div class="form-group">
                    <label>Công nghệ sử dụng (Cách nhau dấu phẩy)</label>
                    <input type="text" name="tech_tags" value="<?= htmlspecialchars($editItem['tech_tags'] ?? '') ?>" placeholder="PHP, Laravel, MySQL">
                </div>
                
                <div class="form-row">
                    <div class="form-group" style="max-width: 150px">
                        <label>Trạng thái</label>
                        <select name="status">
                            <option value="published" <?= ($editItem['status']??'published')==='published'?'selected':'' ?>>Hiển thị</option>
                            <option value="draft" <?= ($editItem['status']??'')==='draft'?'selected':'' ?>>Ẩn / Bản nháp</option>
                        </select>
                    </div>
                </div>

                <div class="form-group" style="margin-top: 24px;">
                    <label>Ảnh đại diện (Thumbnail)</label>
                    <div class="upload-zone" style="height: 180px;">
                        <input type="file" name="thumbnail" class="upload-input" accept="image/*">
                        <div class="upload-placeholder" style="<?= !empty($editItem['thumbnail']) ? 'display:none' : '' ?>">
                            <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="18" height="18" rx="2" ry="2"/><circle cx="8.5" cy="8.5" r="1.5"/><polyline points="21 15 16 10 5 21"/></svg>
                            <span>Click hoặc kéo thả ảnh (Khuyên dùng tỷ lệ 16:9)</span>
                        </div>
                        <img class="upload-preview" src="<?= !empty($editItem['thumbnail']) ? htmlspecialchars($editItem['thumbnail']) : '' ?>" alt="" style="<?= !empty($editItem['thumbnail']) ? 'display:block' : 'display:none' ?>">
                    </div>
                    <?php if(!empty($editItem['thumbnail'])): ?>
                        <input type="hidden" name="existing_thumbnail" value="<?= htmlspecialchars($editItem['thumbnail']) ?>">
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <div class="form-section" style="margin-top: 24px;">
            <h3>Nội Dung Chi Tiết (Tùy Chọn)</h3>
            <div class="form-group">
                <textarea name="content" rows="15" class="content-editor" placeholder="Viết chi tiết các chức năng, cách cài đặt mã nguồn... Hỗ trợ HTML."><?= htmlspecialchars($editItem['content'] ?? '') ?></textarea>
            </div>
        </div>

        <div class="form-actions" style="margin-top: 24px;">
            <button type="submit" class="btn btn-primary">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"/><polyline points="17 21 17 13 7 13 7 21"/><polyline points="7 3 7 8 15 8"/></svg>
                Lưu Mã Nguồn
            </button>
        </div>
    </form>
<?php
} else {
    // List Mode
    $stmt = $pdo->query("SELECT * FROM source_codes ORDER BY id DESC");
    $list = $stmt->fetchAll();
?>
    <div class="content-header">
        <a href="/admin/?page=source_codes&action=add" class="btn btn-primary">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
            Thêm Mã Nguồn Mới
        </a>
    </div>

    <div class="content-card" style="padding: 0;">
        <div class="data-table-wrap">
            <table class="data-table">
                <thead>
                    <tr>
                        <th width="60">ID</th>
                        <th width="80">Ảnh</th>
                        <th>Tên Mã Nguồn</th>
                        <th>Giá Bán</th>
                        <th>Trạng Thái</th>
                        <th width="120" style="text-align:right">Thao Tác</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($list)): ?>
                    <tr>
                        <td colspan="6" class="empty-text">Chưa có mã nguồn nào. Hãy tạo mã nguồn đầu tiên!</td>
                    </tr>
                    <?php else: foreach ($list as $p): ?>
                    <tr>
                        <td>#<?= $p['id'] ?></td>
                        <td>
                            <div class="table-thumb">
                                <?php if($p['thumbnail']): ?><img src="<?= htmlspecialchars($p['thumbnail']) ?>" alt=""><?php else: ?><div class="thumb-placeholder">?</div><?php endif; ?>
                            </div>
                        </td>
                        <td>
                            <strong><?= htmlspecialchars($p['title']) ?></strong>
                            <div style="font-size: 12px; color: var(--text-muted); margin-top: 4px;"><?= htmlspecialchars($p['tech_tags']) ?></div>
                        </td>
                        <td>
                            <?= htmlspecialchars($p['price']) ?>
                        </td>
                        <td>
                            <?php if($p['status'] === 'published'): ?>
                                <span class="badge badge-success">Hiển thị</span>
                            <?php else: ?>
                                <span class="badge badge-error">Ẩn</span>
                            <?php endif; ?>
                        </td>
                        <td style="text-align:right">
                            <a href="/admin/?page=source_codes&action=edit&id=<?= $p['id'] ?>" class="btn btn-sm btn-ghost" title="Chỉnh sửa">
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
                            </a>
                            <form method="POST" action="/admin/?page=source_codes" style="display:inline" onsubmit="return confirm('Bạn có chắc muốn xóa mã nguồn này?');">
                                <input type="hidden" name="action" value="delete_source_code">
                                <input type="hidden" name="source_code_id" value="<?= $p['id'] ?>">
                                <?php csrf_field(); ?>
                                <button type="submit" class="btn btn-sm btn-ghost" title="Xóa" style="color: #ef4444;">
                                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="3 6 5 6 21 6"/><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/><line x1="10" y1="11" x2="10" y2="17"/><line x1="14" y1="11" x2="14" y2="17"/></svg>
                                </button>
                            </form>
                        </td>
                    </tr>
                    <?php endforeach; endif; ?>
                </tbody>
            </table>
        </div>
    </div>
<?php } ?>
