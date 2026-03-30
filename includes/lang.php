<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Thiết lập ngôn ngữ mặc định là Tiếng Việt
if (!isset($_SESSION['lang'])) {
    $_SESSION['lang'] = 'vi';
}

// Chuyển đổi ngôn ngữ nếu có request (vd: ?lang=en)
if (isset($_GET['lang']) && in_array($_GET['lang'], ['vi', 'en'])) {
    $_SESSION['lang'] = $_GET['lang'];
    
    // Redirect về trang hiện tại để bỏ parameter ?lang khỏi URL cho đẹp
    $url = strtok($_SERVER["REQUEST_URI"], '?');
    header("Location: $url");
    exit();
}

$current_lang = $_SESSION['lang'];

// Require dictionary
$lang_file = $_SERVER['DOCUMENT_ROOT'] . '/lang/' . $current_lang . '.php';

if (file_exists($lang_file)) {
    $translations = require $lang_file;
} else {
    // Fallback dictionary
    $translations = [];
}

/**
 * Hàm Helper để xuất chuỗi ra giao diện
 */
function __($key) {
    global $translations;
    // Trả về chuỗi dịch nếu có, nếu không thì in lại chính cái key đó
    return isset($translations[$key]) ? $translations[$key] : $key;
}
?>
