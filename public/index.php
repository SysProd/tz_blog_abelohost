<?php

declare(strict_types=1);

/**
 * Front controller: autoload, .env, config, DI, router.
 */

$baseDir = dirname(__DIR__);
require $baseDir . '/vendor/autoload.php';
require $baseDir . '/app/Config/load_env.php';

$config = require $baseDir . '/app/Config/config.php';

if (!is_dir($config['log_path'])) {
    mkdir($config['log_path'], 0755, true);
}
\App\Core\ErrorHandler::register($config);

// Smarty: compile/cache
$compileDir = $config['storage_path'] . '/smarty/compile';
$cacheDir = $config['storage_path'] . '/smarty/cache';
if (!is_dir($compileDir)) {
    mkdir($compileDir, 0755, true);
}
if (!is_dir($cacheDir)) {
    mkdir($cacheDir, 0755, true);
}

$pdo = \App\Core\Db::get($config['db']);
$categoryRepository = new \App\Repositories\CategoryRepository($pdo);
$postRepository = new \App\Repositories\PostRepository($pdo);
$viewRepository = new \App\Repositories\ViewRepository($pdo);
$viewCounter = new \App\Services\ViewCounter(
    $postRepository,
    $viewRepository,
    $config['views_mode'],
    $config['views_unique_hours']
);

$router = new \App\Core\Router($_SERVER['REQUEST_URI'] ?? '/');
$route = $router->dispatch();

if ($route === null) {
    \App\Core\ErrorHandler::sendErrorPage(404, 'Страница не найдена');
    return;
}

$controller = match ($route['controller']) {
    'home' => new \App\Controllers\HomeController($categoryRepository, $postRepository, $config),
    'category' => new \App\Controllers\CategoryController($categoryRepository, $postRepository, $config),
    'post' => new \App\Controllers\PostController($postRepository, $viewCounter, $config),
    default => null,
};

if ($controller === null) {
    \App\Core\ErrorHandler::sendErrorPage(404, 'Страница не найдена');
    return;
}

$method = $route['method'];
$params = $route['params'];

if ($method === 'show' && isset($params['id'])) {
    $controller->$method($params['id']);
} else {
    $controller->$method();
}
