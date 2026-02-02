<?php
// ============================================
// CONFIGURATION FILE
// ============================================

// Application
define('APP_NAME', 'Cloud Drive');
define('APP_VERSION', '1.0');
define('APP_DEBUG', true);

// Security
define('PASSWORD_HASH_ALGO', PASSWORD_DEFAULT);
define('SESSION_TIMEOUT', 3600); // 1 hour

// File handling
define('MAX_UPLOAD_SIZE', 500 * 1024 * 1024); // 500MB
define('ALLOWED_EXTENSIONS', [
    // Images
    'jpg', 'jpeg', 'png', 'gif', 'bmp', 'webp', 'svg',
    // Documents
    'pdf', 'doc', 'docx', 'xls', 'xlsx', 'ppt', 'pptx',
    'txt', 'rtf', 'csv', 'md',
    // Archives
    'zip', 'rar', '7z', 'tar', 'gz',
    // Media
    'mp3', 'mp4', 'avi', 'mkv', 'mov', 'wmv',
    // Code
    'php', 'html', 'css', 'js', 'json', 'xml',
    'py', 'java', 'cpp', 'c', 'go', 'rb'
]);

// Thumbnails
define('THUMBNAIL_WIDTH', 64);
define('THUMBNAIL_HEIGHT', 64);
define('THUMBNAIL_QUALITY', 85);
define('THUMBNAIL_CACHE_DIR', BASE_PATH . '/.thumb_cache');
define('MAX_THUMBNAIL_SIZE', 10 * 1024 * 1024); // 10MB max for thumbnails

// Paths
define('CSS_PATH', 'css/style.css');
define('JS_PATH', 'js/main.js');
define('VIEWS_PATH', BASE_PATH . '/views/');
define('MODULES_PATH', BASE_PATH . '/modules/');
define('CORE_PATH', BASE_PATH . '/core/');

// Check GD availability
define('GD_AVAILABLE', extension_loaded('gd'));
if (GD_AVAILABLE) {
    $gd_info = gd_info();
    define('GD_VERSION', $gd_info['GD Version'] ?? 'Unknown');
    define('GD_SUPPORTS_WEBP', $gd_info['WebP Support'] ?? false);
    define('GD_SUPPORTS_PNG', $gd_info['PNG Support'] ?? false);
    define('GD_SUPPORTS_JPEG', $gd_info['JPEG Support'] ?? false);
} else {
    define('GD_VERSION', 'Not installed');
    define('GD_SUPPORTS_WEBP', false);
    define('GD_SUPPORTS_PNG', false);
    define('GD_SUPPORTS_JPEG', false);
}

// Create thumbnail cache directory if needed
if (!is_dir(THUMBNAIL_CACHE_DIR) && GD_AVAILABLE) {
    @mkdir(THUMBNAIL_CACHE_DIR, 0755, true);
}
?>