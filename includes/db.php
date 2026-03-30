<?php
/**
 * VUDEV Database Connection
 * Đọc cấu hình từ .env, fallback về giá trị mặc định cho dev local (XAMPP/Laragon)
 */

// Đọc .env nếu tồn tại
$envFile = $_SERVER['DOCUMENT_ROOT'] . '/.env';
if (file_exists($envFile)) {
    $lines = file($envFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    foreach ($lines as $line) {
        $line = trim($line);
        if ($line === '' || $line[0] === '#') continue;
        if (strpos($line, '=') !== false) {
            list($key, $value) = explode('=', $line, 2);
            $key = trim($key);
            $value = trim($value, " \t\n\r\0\x0B\"'");
            $_ENV[$key] = $value;
            putenv("$key=$value");
        }
    }
}

// Cấu hình kết nối - ưu tiên .env, fallback dev defaults
$host   = getenv('DB_HOST')   ?: '127.0.0.1';
$port   = getenv('DB_PORT')   ?: '3306';
$dbname = getenv('DB_NAME')   ?: 'vudev_blog';
$user   = getenv('DB_USER')   ?: 'root';
$pass   = getenv('DB_PASS')   ?: '';

try {
    // Tạo database tự động nếu chưa có
    $pdo_setup = new PDO("mysql:host=$host;port=$port", $user, $pass, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_TIMEOUT => 5
    ]);
    $pdo_setup->exec("CREATE DATABASE IF NOT EXISTS `$dbname` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
    $pdo_setup = null; // Giải phóng

    // Kết nối chính thức
    $pdo = new PDO("mysql:host=$host;port=$port;dbname=$dbname;charset=utf8mb4", $user, $pass, [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false,  // Dùng real prepared statements
        PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES utf8mb4 COLLATE utf8mb4_unicode_ci",
        PDO::ATTR_TIMEOUT            => 10
    ]);

} catch (PDOException $e) {
    // Production: không lộ chi tiết lỗi
    if (getenv('APP_ENV') === 'production') {
        error_log("VUDEV DB Error: " . $e->getMessage());
        http_response_code(500);
        die("Hệ thống đang bảo trì. Vui lòng thử lại sau.");
    }
    die("Lỗi kết nối CSDL: " . $e->getMessage());
}
?>
