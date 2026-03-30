<!-- Settings Page -->
<div class="content-card">
    <div class="card-header">
        <h2 class="card-title">Cài Đặt Website</h2>
    </div>
    <form method="POST" class="admin-form">
        <?php csrf_field(); ?>
        <input type="hidden" name="action" value="save_settings">
        
        <div class="form-grid-2">
            <div class="form-section">
                <h3>Thông Tin Chung</h3>
                <div class="form-group">
                    <label>Tên website</label>
                    <input type="text" name="site_name" value="<?= htmlspecialchars(getSetting('site_name', 'VUDEV')) ?>" placeholder="VUDEV">
                </div>
                <div class="form-group">
                    <label>Mô tả website</label>
                    <textarea name="site_desc" rows="3" placeholder="Mô tả ngắn cho SEO..."><?= htmlspecialchars(getSetting('site_desc', '')) ?></textarea>
                </div>
                <div class="form-group">
                    <label>Số điện thoại</label>
                    <input type="text" name="site_phone" value="<?= htmlspecialchars(getSetting('site_phone', '')) ?>" placeholder="0123 456 789">
                </div>
                <div class="form-group">
                    <label>Email liên hệ</label>
                    <input type="email" name="site_email" value="<?= htmlspecialchars(getSetting('site_email', '')) ?>" placeholder="contact@vudev.io.vn">
                </div>
                <div class="form-group">
                    <label>Địa chỉ</label>
                    <input type="text" name="site_address" value="<?= htmlspecialchars(getSetting('site_address', '')) ?>" placeholder="TP. Hồ Chí Minh, Việt Nam">
                </div>
            </div>
            
            <div class="form-section">
                <h3>Mạng Xã Hội</h3>
                <div class="form-group">
                    <label>Facebook</label>
                    <input type="url" name="social_facebook" value="<?= htmlspecialchars(getSetting('social_facebook', '')) ?>" placeholder="https://facebook.com/vudev">
                </div>
                <div class="form-group">
                    <label>Telegram</label>
                    <input type="url" name="social_telegram" value="<?= htmlspecialchars(getSetting('social_telegram', '')) ?>" placeholder="https://t.me/vudev">
                </div>
                <div class="form-group">
                    <label>Zalo</label>
                    <input type="text" name="social_zalo" value="<?= htmlspecialchars(getSetting('social_zalo', '')) ?>" placeholder="https://zalo.me/0123456789">
                </div>
                <div class="form-group">
                    <label>GitHub</label>
                    <input type="url" name="social_github" value="<?= htmlspecialchars(getSetting('social_github', '')) ?>" placeholder="https://github.com/vudev">
                </div>
            </div>
        </div>
        
        <div class="form-actions">
            <button type="submit" class="btn btn-primary">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"/><polyline points="17 21 17 13 7 13 7 21"/></svg>
                Lưu Cài Đặt
            </button>
        </div>
    </form>
</div>

<div class="content-card" style="margin-top: 24px;">
    <div class="card-header">
        <h2 class="card-title">Hệ Thống & Dữ Liệu</h2>
    </div>
    <div style="padding: 24px;">
        <p style="color: var(--text-muted); margin-bottom: 16px;">
            Hệ thống hỗ trợ tự động tải xuống bản nguyên trạng cơ sở dữ liệu hiện tại (bao gồm Bài Viết, Mã Nguồn, Dự Án, Liên Hệ, Cài Đặt) để phục vụ cho việc lưu trữ phòng hờ rủi ro.
        </p>
        <form method="POST" action="/admin/index.php">
            <?php csrf_field(); ?>
            <input type="hidden" name="action" value="export_database">
            <button type="submit" class="btn btn-secondary" style="background: rgba(16, 185, 129, 0.1); color: #10b981; border: 1px solid rgba(16, 185, 129, 0.2);">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path><polyline points="7 10 12 15 17 10"></polyline><line x1="12" y1="15" x2="12" y2="3"></line></svg>
                Sao Lưu Báo Cáo Database (.sql)
            </button>
        </form>
    </div>
</div>
