<?php
session_start();
if (!defined("BASE_URL")) {
    $baseUrl = rtrim(dirname($_SERVER["SCRIPT_NAME"]), "/\\");
    define("BASE_URL", $baseUrl === "." ? "" : $baseUrl);
}

require_once __DIR__ . "/class/Database.php";
require_once __DIR__ . "/class/Form.php";
require_once __DIR__ . "/class/Auth.php";

$path = $_SERVER["PATH_INFO"] ?? "/";
$segments = array_values(array_filter(explode("/", trim($path, "/"))));
$module = $segments[0] ?? "artikel";
$page = $segments[1] ?? "index";
$routes = [
    "artikel/index" => __DIR__ . "/module/artikel/index.php",
    "artikel/tambah" => __DIR__ . "/module/artikel/tambah.php",
    "artikel/ubah" => __DIR__ . "/module/artikel/ubah.php",
    "artikel/hapus" => __DIR__ . "/module/artikel/hapus.php",
    "auth/register" => __DIR__ . "/module/auth/register.php",
    "auth/login" => __DIR__ . "/module/auth/login.php",
    "auth/logout" => __DIR__ . "/module/auth/logout.php",
    "dashboard/index" => __DIR__ . "/module/dashboard/index.php"
];
$routeKey = $module . "/" . $page;
$protectedRoutes = [
    "artikel/tambah",
    "artikel/ubah",
    "artikel/hapus",
    "dashboard/index"
];

if (in_array($routeKey, $protectedRoutes, true)) {
    Auth::requireLogin();
}

$pageTitle = "Aplikasi Modular PHP";
if (isset($routes[$routeKey])) {
    ob_start();
    require $routes[$routeKey];
    $pageContent = ob_get_clean();
} else {
    http_response_code(404);
    $pageContent = '<section class="panel"><h2>404 - Halaman tidak ditemukan</h2><p>Route yang diminta belum tersedia.</p><a href="' . BASE_URL . '/artikel/index">Kembali ke daftar artikel</a></section>';
}
include __DIR__ . "/template/header.php";
echo $pageContent;
include __DIR__ . "/template/footer.php";
