<?php

require_once __DIR__ . "/../config/app.php";
require_once __DIR__ . "/../app/core/helpers.php";

foreach (['users', 'categories', 'items', 'requests', 'reports'] as $file) {
    require_once __DIR__ . "/../app/models/$file.php";
}
foreach (['pages', 'auth', 'requests', 'admin'] as $file) {
    require_once __DIR__ . "/../app/controllers/$file.php";
}

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}


$routes = [
    'home'             => 'page_home',
    'articol'          => 'page_articol',
    'contact'          => 'page_contact',
    'servicii'         => 'page_servicii',
    'login'            => 'page_login',
    'register'         => 'page_register',
    'logout'           => 'page_logout',
    'cont'             => 'page_cont',
    'request_new'      => 'page_request_new',
    'request_view'     => 'page_request_view',
    'admin'            => 'page_admin',
    'admin_requests'   => 'page_admin_requests',
    'admin_categories' => 'page_admin_categories',
    'admin_items'      => 'page_admin_items',
    'admin_reports'    => 'page_admin_reports',
    'admin_export'     => 'page_admin_export',
];

$adminPages = ['admin', 'admin_requests', 'admin_categories', 'admin_items', 'admin_reports', 'admin_export'];
$userPages  = ['cont', 'request_new', 'request_view'];

$page = $_GET['page'] ?? 'home';

if (in_array($page, ['login', 'register'], true) && isset($_SESSION['rol'])) {
    redirect($_SESSION['rol'] === 'admin' ? 'admin' : 'cont');
}

if (!isset($routes[$page])) {
    page_not_found();
} elseif ((in_array($page, $adminPages, true) && !is_admin())
    || (in_array($page, $userPages, true) && !isset($_SESSION['user_id']))) {
    page_forbidden();
} else {
    $routes[$page]();
}
