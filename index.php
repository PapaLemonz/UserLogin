<?php
// ================================
// 1. Define ROOT and BASE_URL
// ================================
define('ROOT', __DIR__ . '/');   // Absolute path to public_html
define('BASE_URL', '/');          // Adjust if your app is in a subfolder

// ================================
// 2. Enable error reporting (for debugging)
// ================================
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// ================================
// 3. Autoloader for App classes
// ================================
spl_autoload_register(function ($class) {
    // Remove namespace prefix
    $class = str_replace("App\\", "", $class);
    // Convert namespace separators to directory separators
    $class = str_replace("\\", "/", $class);
    
    $file = ROOT . "App/" . $class . ".php";
    
    if (file_exists($file)) {
        require_once $file;
    } else {
        // Optional: display missing class error
        die("Autoload error: class file not found -> $file");
    }
});

// ================================
// 4. Parse the URL
// ================================
$url = $_GET['url'] ?? '';
$url = rtrim($url, '/');          // remove trailing slash
$url = filter_var($url, FILTER_SANITIZE_URL);

// ================================
// 5. Start Router
// ================================
use App\Core\Router;

$router = new Router();
$router->run($url);
