<!-- Contacts Page -->
<div class="content-card">
    <div class="card-header">
        <h2 class="card-title">Tin Nhắn Liên Hệ (<?= $stats['contacts'] ?> · <?= $stats['contacts_unread'] ?> chưa đọc)</h2>
    </div>
    
    <?php
    $contacts = $pdo->query("SELECT * FROM contacts ORDER BY is_read ASC, created_at DESC")->fetchAll();
    if ($contacts): ?>
    <div class="contacts-list">
        <?php foreach ($contacts as $c): ?>
        <div class="contact-card <?= !$c['is_read'] ? 'unread' : '' ?>">
            <div class="contact-header">
                <div class="contact-info">
                    <div class="contact-avatar"><?= strtoupper(mb_substr($c['fullname'], 0, 1, 'UTF-8')) ?></div>
                    <div>
                        <strong class="contact-name"><?= htmlspecialchars($c['fullname']) ?></strong>
                        <div class="contact-meta">
                            <?php if ($c['email']): ?><span>📧 <?= htmlspecialchars($c['email']) ?></span><?php endif; ?>
                            <?php if ($c['phone']): ?><span>📱 <?= htmlspecialchars($c['phone']) ?></span><?php endif; ?>
                            <span>🕐 <?= date('d/m/Y H:i', strtotime($c['created_at'])) ?></span>
                        </div>
                    </div>
                </div>
                <div class="contact-actions">
                    <?php if (!$c['is_read']): ?>
                    <form method="POST" style="display:inline">
                        <?php csrf_field(); ?>
                        <input type="hidden" name="action" value="mark_read">
                        <input type="hidden" name="contact_id" value="<?= $c['id'] ?>">
                        <button type="submit" class="btn btn-sm btn-ghost" title="Đánh dấu đã đọc">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="20 6 9 17 4 12"/></svg>
                            Đã đọc
                        </button>
                    </form>
                    <?php endif; ?>
                    <form method="POST" onsubmit="return confirm('Xóa tin nhắn này?')" style="display:inline">
                        <?php csrf_field(); ?>
                        <input type="hidden" name="action" value="delete_contact">
                        <input type="hidden" name="contact_id" value="<?= $c['id'] ?>">
                        <button type="submit" class="btn-icon btn-danger" title="Xóa">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="3 6 5 6 21 6"/><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/></svg>
                        </button>
                    </form>
                </div>
            </div>
            <div class="contact-message"><?= nl2br(htmlspecialchars($c['message'])) ?></div>
        </div>
        <?php endforeach; ?>
    </div>
    <?php else: ?>
    <div class="empty-state">
        <svg width="64" height="64" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>
        <p>Chưa có tin nhắn nào</p>
        <span class="empty-sub">Tin nhắn từ trang Liên Hệ sẽ hiển thị ở đây</span>
    </div>
    <?php endif; ?>
</div>
