<!-- Password Change Page -->
<div class="content-card" style="max-width: 600px;">
    <div class="card-header">
        <h2 class="card-title">Đổi Mật Khẩu Admin</h2>
    </div>
    <form method="POST" class="admin-form">
        <?php csrf_field(); ?>
        <input type="hidden" name="action" value="change_password">
        
        <div class="form-section">
            <div class="form-group">
                <label>Mật khẩu hiện tại <span class="required">*</span></label>
                <input type="password" name="old_password" required placeholder="••••••••">
            </div>
            <div class="form-group">
                <label>Mật khẩu mới <span class="required">*</span></label>
                <input type="password" name="new_password" required minlength="6" placeholder="Tối thiểu 6 ký tự">
            </div>
            <div class="form-group">
                <label>Xác nhận mật khẩu mới <span class="required">*</span></label>
                <input type="password" name="confirm_password" required placeholder="Nhập lại mật khẩu mới">
            </div>
        </div>
        
        <div class="form-actions">
            <button type="submit" class="btn btn-primary">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
                Đổi Mật Khẩu
            </button>
        </div>
    </form>
</div>
