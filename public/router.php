<?php

/**
 * Роутер для встроенного PHP-сервера (php -S ... public/router.php).
 * Существующие файлы в public/ отдаём как есть, остальные запросы - в index.php,
 * чтобы 404 (например /logs/php_errors.log) отдавались в едином стиле приложения.
 */

$uri = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);
if ($uri === '' || $uri === '/') {
    require __DIR__ . '/index.php';
    return;
}

$path = __DIR__ . $uri;
if (is_file($path)) {
    return false;
}

require __DIR__ . '/index.php';
