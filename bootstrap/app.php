<?php

if (!defined('BASE_PATH')) {
    define('BASE_PATH', realpath(__DIR__ . '/..'));
}

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$appConfig = require BASE_PATH . '/config/app.php';
date_default_timezone_set((string) ($appConfig['timezone'] ?? 'Asia/Ho_Chi_Minh'));

ini_set('default_charset', 'UTF-8');
if (!headers_sent()) { header('Content-Type: text/html; charset=UTF-8'); }

require_once BASE_PATH . '/core/Database.php';
require_once BASE_PATH . '/core/ConnectDB.php';
require_once BASE_PATH . '/core/Controller.php';
require_once BASE_PATH . '/core/Router.php';
require_once BASE_PATH . '/app/Support/helpers.php';
