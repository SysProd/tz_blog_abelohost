<?php

declare(strict_types=1);

namespace App\Core;

/**
 * В debug: ошибки в веб. В prod: пишем в лог, в веб - только код и общая фраза.
 */
final class ErrorHandler
{
    private static bool $registered = false;

    public static function register(array $config): void
    {
        if (self::$registered) {
            return;
        }
        self::$registered = true;

        $debug = $config['debug'] ?? false;
        $logPath = $config['log_path'] ?? null;

        if ($debug) {
            ini_set('display_errors', '1');
            ini_set('log_errors', '1');
            error_reporting(E_ALL);
            return;
        }

        ini_set('display_errors', '0');
        ini_set('log_errors', '1');
        error_reporting(E_ALL);

        if ($logPath) {
            ini_set('error_log', $logPath . '/php_errors.log');
        }

        set_exception_handler(static function (\Throwable $e) use ($logPath): void {
            self::logThrowable($e, $logPath);
            self::sendErrorPage(500, 'Произошла ошибка на стороне сервера');
        });

        set_error_handler(static function (int $severity, string $message, string $file, int $line): bool {
            if ((error_reporting() & $severity) === 0) {
                return false;
            }
            throw new \ErrorException($message, 0, $severity, $file, $line);
        });

        register_shutdown_function(static function () use ($logPath): void {
            $e = error_get_last();
            if ($e === null || !in_array($e['type'], [E_ERROR, E_PARSE, E_CORE_ERROR, E_COMPILE_ERROR], true)) {
                return;
            }
            $msg = sprintf("[%s] %s in %s on line %d", $e['type'], $e['message'], $e['file'], $e['line']);
            self::logMessage($msg, $logPath);
            self::sendErrorPage(500, 'Произошла ошибка на стороне сервера');
        });
    }

    private static function logThrowable(\Throwable $e, ?string $logPath): void
    {
        $msg = sprintf(
            "[%s] %s in %s:%d\n%s",
            get_class($e),
            $e->getMessage(),
            $e->getFile(),
            $e->getLine(),
            $e->getTraceAsString()
        );
        self::logMessage($msg, $logPath);
    }

    private static function logMessage(string $message, ?string $logPath): void
    {
        $file = $logPath ? $logPath . '/php_errors.log' : null;
        if ($file) {
            $line = '[' . date('Y-m-d H:i:s') . '] ' . $message . "\n";
            @file_put_contents($file, $line, FILE_APPEND | LOCK_EX);
        }
        error_log($message);
    }

    public static function sendErrorPage(int $code, string $title): void
    {
        if (headers_sent()) {
            return;
        }
        http_response_code($code);
        $codeLabel = (string) $code;
        $titleEscaped = htmlspecialchars($title, ENT_QUOTES, 'UTF-8');
        $html = <<<HTML
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{$codeLabel} - {$titleEscaped}</title>
    <link rel="stylesheet" href="/assets/css/main.css">
</head>
<body class="error-body">
    <div class="error-page">
        <p class="error-page-code">{$codeLabel}</p>
        <h1 class="error-page-title">{$titleEscaped}</h1>
        <p class="error-page-text">Запрошенная страница недоступна или произошла ошибка.</p>
        <a href="/" class="error-page-link">На главную</a>
    </div>
</body>
</html>
HTML;
        echo $html;
    }
}
