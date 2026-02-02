<?php
// ============================================
// CLOUD DRIVE - MAIN ENTRY POINT
// ============================================

// Configuration
define('BASE_PATH', realpath(__DIR__));
define('PASSWORD', 'admin123'); // Change in production!

// Start session
session_start();

// Error reporting (disable in production)
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Autoload classes
require_once 'core/autoload.php';

// Simple router
$page = $_GET['page'] ?? 'files';
$action = $_GET['action'] ?? '';

// Check authentication
function checkAuth() {
    if (!isset($_SESSION['auth'])) {
        if (isset($_POST['password'])) {
            if ($_POST['password'] === PASSWORD) {
                $_SESSION['auth'] = true;
                $_SESSION['user'] = ['id' => 1, 'name' => 'Admin'];
                return true;
            } else {
                $GLOBALS['login_error'] = 'Invalid password!';
            }
        }
        return false;
    }
    return true;
}

// Handle logout
if ($action === 'logout') {
    session_destroy();
    header('Location: ?page=login');
    exit;
}

// Route pages
switch ($page) {
    case 'login':
        if (checkAuth()) {
            header('Location: ?page=files');
            exit;
        }
        require 'views/login.php';
        break;
        
    case 'files':
        if (!checkAuth()) {
            header('Location: ?page=login');
            exit;
        }
        require 'views/filemanager.php';
        break;
        
    case 'api':
        if (!checkAuth()) {
            http_response_code(401);
            echo json_encode(['error' => 'Unauthorized']);
            exit;
        }
        require 'modules/ApiHandler.php';
        break;
        
    default:
        require 'views/404.php';
}
?>