<?php

declare(strict_types=1);

/**
 * Парсит .env в корне проекта, вызывает putenv() для каждой KEY=value.
 * Подключать до config.php.
 */

$baseDir = dirname(__DIR__, 2);
$envFile = $baseDir . '/.env';

if (!is_file($envFile)) {
    return;
}

$lines = file($envFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
if ($lines === false) {
    return;
}

foreach ($lines as $line) {
    $line = trim($line);
    // Пропускаем комментарии и пустые строки
    if ($line === '' || $line[0] === '#') {
        continue;
    }
    if (strpos($line, '=') === false) {
        continue;
    }
    [$name, $value] = explode('=', $line, 2);
    $name = trim($name);
    $value = trim($value);
    // Убираем кавычки с краёв
    if ((str_starts_with($value, '"') && str_ends_with($value, '"'))
        || (str_starts_with($value, "'") && str_ends_with($value, "'"))) {
        $value = substr($value, 1, -1);
    }
    if ($name !== '') {
        putenv("$name=$value");
        $_ENV[$name] = $value;
    }
}
