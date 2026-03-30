<!-- Dashboard Page -->
<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-icon" style="--accent: #6c5ce7">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="7" width="20" height="14" rx="2"/><path d="M16 21V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v16"/></svg>
        </div>
        <div class="stat-info">
            <span class="stat-value"><?= $stats['projects'] ?></span>
            <span class="stat-label">Dự Án</span>
        </div>
        <span class="stat-sub"><?= $stats['projects_active'] ?> hoạt động</span>
    </div>
    <div class="stat-card">
        <div class="stat-icon" style="--accent: #00b894">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/></svg>
        </div>
        <div class="stat-info">
            <span class="stat-value"><?= $stats['articles'] ?></span>
            <span class="stat-label">Bài Viết</span>
        </div>
        <span class="stat-sub"><?= number_format($stats['articles_views']) ?> lượt xem</span>
    </div>
    <div class="stat-card">
        <div class="stat-icon" style="--accent: #e17055">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>
        </div>
        <div class="stat-info">
            <span class="stat-value"><?= $stats['contacts'] ?></span>
            <span class="stat-label">Tin Nhắn</span>
        </div>
        <span class="stat-sub"><?= $stats['contacts_unread'] ?> chưa đọc</span>
    </div>
</div>

<!-- Quick Actions -->
<div class="content-card">
    <h2 class="card-title">Thao Tác Nhanh</h2>
    <div class="quick-actions">
        <a href="/admin/?page=projects&action=add" class="quick-btn">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="16"/><line x1="8" y1="12" x2="16" y2="12"/></svg>
            Thêm Dự Án
        </a>
        <a href="/admin/?page=articles&action=add" class="quick-btn">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 20h9"/><path d="M16.5 3.5a2.121 2.121 0 0 1 3 3L7 19l-4 1 1-4L16.5 3.5z"/></svg>
            Thêm Bài Viết
        </a>
        <a href="/admin/?page=contacts" class="quick-btn">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>
            Xem Tin Nhắn
        </a>
        <a href="/" class="quick-btn" target="_blank">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="2" y1="12" x2="22" y2="12"/><path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"/></svg>
            Xem Website
        </a>
    </div>
</div>

<!-- Recent Activity -->
<div class="dashboard-grid">
    <div class="content-card">
        <h2 class="card-title">Dự Án Gần Đây</h2>
        <?php
        $recentProjects = $pdo->query("SELECT id, title, status, created_at FROM projects ORDER BY created_at DESC LIMIT 5")->fetchAll();
        if ($recentProjects): ?>
        <div class="recent-list">
            <?php foreach ($recentProjects as $p): ?>
            <div class="recent-item">
                <div class="recent-info">
                    <span class="recent-title"><?= htmlspecialchars($p['title']) ?></span>
                    <span class="recent-date"><?= date('d/m/Y', strtotime($p['created_at'])) ?></span>
                </div>
                <span class="status-badge status-<?= $p['status'] ?>"><?= $p['status'] === 'active' ? 'Hoạt động' : 'Nháp' ?></span>
            </div>
            <?php endforeach; ?>
        </div>
        <?php else: ?>
        <p class="empty-text">Chưa có dự án nào.</p>
        <?php endif; ?>
    </div>
    
    <div class="content-card">
        <h2 class="card-title">Liên Hệ Gần Đây</h2>
        <?php
        $recentContacts = $pdo->query("SELECT id, fullname, email, is_read, created_at FROM contacts ORDER BY created_at DESC LIMIT 5")->fetchAll();
        if ($recentContacts): ?>
        <div class="recent-list">
            <?php foreach ($recentContacts as $c): ?>
            <div class="recent-item <?= !$c['is_read'] ? 'unread' : '' ?>">
                <div class="recent-info">
                    <span class="recent-title"><?= htmlspecialchars($c['fullname']) ?></span>
                    <span class="recent-date"><?= htmlspecialchars($c['email']) ?> · <?= date('d/m/Y', strtotime($c['created_at'])) ?></span>
                </div>
                <?php if (!$c['is_read']): ?><span class="status-badge status-new">Mới</span><?php endif; ?>
            </div>
            <?php endforeach; ?>
        </div>
        <?php else: ?>
        <p class="empty-text">Chưa có tin nhắn nào.</p>
        <?php endif; ?>
    </div>
</div>
