<?php

declare(strict_types=1);

require_once __DIR__ . '/../bootstrap/app.php';

$router = new Router();

$registerWebRoutes = require BASE_PATH . '/app/routes/web.php';
$registerAdminRoutes = require BASE_PATH . '/app/routes/admin.php';

$registerWebRoutes($router);
$registerAdminRoutes($router);

$requestMethod = $_SERVER['REQUEST_METHOD'] ?? 'GET';
$requestUri = $_SERVER['REQUEST_URI'] ?? '/';
$requestPath = parse_url($requestUri, PHP_URL_PATH);
$requestPath = is_string($requestPath) ? $requestPath : '/';

$appConfig = require BASE_PATH . '/config/app.php';
$baseUrl = (string) ($appConfig['base_url'] ?? '');
$baseUrl = rtrim($baseUrl, '/');

if ($baseUrl !== '' && strpos($requestPath, $baseUrl) === 0) {
    $requestPath = substr($requestPath, strlen($baseUrl));
}

if ($requestPath === '' || $requestPath === false) {
    $requestPath = '/';
}

$router->dispatch($requestMethod, $requestPath);

