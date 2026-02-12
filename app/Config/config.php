<?php

declare(strict_types=1);

/**
 * Конфиг приложения. Переменные из .env (см. load_env.php).
 */
$basePath = dirname(__DIR__, 2);
$debug = filter_var(getenv('APP_DEBUG') ?: '0', FILTER_VALIDATE_BOOLEAN);

return [
    'debug' => $debug,
    'log_path' => $basePath . '/storage/logs',
    'app_name' => getenv('APP_NAME') ?: 'Блог',

    // База данных
    'db' => [
        'host'     => getenv('DB_HOST') ?: '127.0.0.1',
        'port'     => (int) (getenv('DB_PORT') ?: 3306),
        'dbname'   => getenv('DB_NAME') ?: 'tz_blog',
        'user'     => getenv('DB_USER') ?: 'tz_blog',
        'password' => getenv('DB_PASSWORD') ?: 'tz_blog',
        'charset'  => 'utf8mb4',
    ],

    // Режим подсчёта просмотров: "simple" - каждый заход; "unique" - 1 раз за окно на посетителя
    'views_mode'       => getenv('VIEWS_MODE') ?: 'simple',
    'views_unique_hours' => (int) (getenv('VIEWS_UNIQUE_HOURS') ?: 24),

    // Пагинация на странице категории
    'per_page' => (int) (getenv('PER_PAGE') ?: 10),

    // Пути
    'base_path'   => $basePath,
    'public_path' => $basePath . '/public',
    'storage_path' => $basePath . '/storage',
];
