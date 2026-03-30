<?php
if (!defined('M_DIR')) {
    $baseDir = $_SERVER['DOCUMENT_ROOT'] . '/uploads';
    if (!is_dir($baseDir)) @mkdir($baseDir, 0755, true);
}

// Xử lý xoá file trực tiếp từ Media Manager
// Mặc dù action này gửi về admin/index.php, nhưng nếu muốn tách riêng cũng có thể để đây, 
// Tuy nhiên vì kiến trúc cũ bắt các action POST ở index.php, ta tạo 1 action delete_media trong index.php
?>
<div class="content-card">
    <div class="card-header" style="justify-content: space-between; display: flex;">
        <h2 class="card-title">Quản Lý Thư Viện Tệp (Media)</h2>
        <span class="badge" style="background:#3b82f6;color:#fff;padding:4px 8px;border-radius:4px;">Thư mục: /uploads</span>
    </div>
    
    <div style="padding: 24px;">
        <div class="grid" style="display: grid; grid-template-columns: repeat(auto-fill, minmax(180px, 1fr)); gap: 20px;">
            <?php
            $baseDir = rtrim($_SERVER['DOCUMENT_ROOT'], '/') . '/uploads';
            
            // Lặp đệ quy qua các thư mục con trong uploads/
            if (is_dir($baseDir)) {
                $objects = new RecursiveIteratorIterator(
                    new RecursiveDirectoryIterator($baseDir, RecursiveDirectoryIterator::SKIP_DOTS), 
                    RecursiveIteratorIterator::SELF_FIRST
                );
                
                $hasFiles = false;
                foreach($objects as $name => $object){
                    if (!$object->isDir()) {
                        $hasFiles = true;
                        $ext = strtolower(pathinfo($object->getFilename(), PATHINFO_EXTENSION));
                        $isImage = in_array($ext, ['jpg','jpeg','png','gif','webp']);
                        
                        // Lấy relative path
                        $relativePath = str_replace(rtrim($_SERVER['DOCUMENT_ROOT'], '/'), '', $object->getPathname());
                        $relativePath = str_replace('\\', '/', $relativePath); // Chuẩn hoá dấu gạch chéo cho Windows
                        
                        $size = round($object->getSize() / 1024); // KB
                        ?>
                        <div class="media-item" style="border: 1px solid var(--border); border-radius: 8px; overflow: hidden; position: relative;">
                            <div class="media-thumb" style="height: 140px; background: #0f0f13; display: flex; align-items: center; justify-content: center;">
                                <?php if ($isImage): ?>
                                    <img src="<?= $relativePath ?>" style="max-width: 100%; max-height: 100%; object-fit: contain;" loading="lazy">
                                <?php else: ?>
                                    <div style="color: #64748b; font-size: 24px; font-weight: bold;">.<?= strtoupper($ext) ?></div>
                                <?php endif; ?>
                            </div>
                            <div class="media-info" style="padding: 10px; background: var(--bg-card); font-size: 13px;">
                                <div style="white-space: nowrap; overflow: hidden; text-overflow: ellipsis; margin-bottom: 4px;" title="<?= $object->getFilename() ?>">
                                    <?= htmlspecialchars($object->getFilename()) ?>
                                </div>
                                <div style="color: var(--text-muted); display:flex; justify-content: space-between;">
                                    <span><?= $size ?> KB</span>
                                    <form method="POST" action="/admin/index.php" style="display:inline; margin:0;" onsubmit="return confirm('Bạn có chắc chắn muốn xoá vĩnh viễn tệp này chứ? Hành động không thể hoàn tác!')">
                                        <?php csrf_field(); ?>
                                        <input type="hidden" name="action" value="delete_media">
                                        <input type="hidden" name="file_path" value="<?= htmlspecialchars($relativePath) ?>">
                                        <button type="submit" style="background:none; border:none; color:#ef4444; cursor:pointer; padding:0; font-size:13px;">Xoá</button>
                                    </form>
                                </div>
                            </div>
                        </div>
                        <?php
                    }
                }
                
                if (!$hasFiles) {
                    echo "<p style='color:var(--text-muted);'>Chưa có tệp nào được tải lên hệ thống.</p>";
                }
            } else {
                echo "<p style='color:var(--text-muted);'>Thư mục uploads không tồn tại.</p>";
            }
            ?>
        </div>
    </div>
</div>
