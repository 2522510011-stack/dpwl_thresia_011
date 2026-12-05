<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once 'config/autoload.php';
require_once 'config/routes.php';
require_once 'helper/url_helper.php';

// 1. Ambil parameter URL dari query string
$url = $_GET['url'] ?? '';
$url = trim($url, '/');

// 2. Pecah URL menjadi segment
$segment = !empty($url) ? explode('/', $url) : [];

// 3. Tentukan Controller, Method, dan Parameter dengan nilai default (fallback)
$defaultController = $route['default_controller'] ?? 'Home';
$defaultMethod     = $route['default_method'] ?? 'index';

$controllerName = !empty($segment[0]) ? ucfirst($segment[0]) : $defaultController;
$method         = $segment[1] ?? $defaultMethod;
$parameter      = $segment[2] ?? null;

// 4. Cek keberadaan file controller (di folder controller/ atau controller/c_master/)
if (file_exists('controller/' . $controllerName . '.php')) {
    require_once 'controller/' . $controllerName . '.php';
} elseif (file_exists('controller/c_master/' . $controllerName . '.php')) {
    require_once 'controller/c_master/' . $controllerName . '.php';
} else {
    die("Controller '$controllerName' tidak ditemukan.");
}

// 5. Instansiasi class dan jalankan method
if (class_exists($controllerName)) {
    $objController = new $controllerName();

    if (method_exists($objController, $method)) {
        if ($parameter !== null) {
            $objController->$method($parameter);
        } else {
            $objController->$method();
        }
    } else {
        echo "Method '{$method}' tidak ditemukan pada Controller '{$controllerName}'.";
    }
} else {
    echo "Class '{$controllerName}' tidak ditemukan.";
}