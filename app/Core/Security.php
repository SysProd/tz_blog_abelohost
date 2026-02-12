<?php

declare(strict_types=1);

namespace App\Core;

/**
 * Вспомогательные проверки для безопасного вывода (XSS, небезопасные URL).
 */
final class Security
{
    /**
     * Разрешает http(s), корне-относительные (/...) и локальные пути (assets/...).
     * Локальные без ведущего слэша приводятся к корневым для корректного запроса с любой страницы.
     */
    public static function safeImageUrl(string $url): string
    {
        $u = trim($url);
        if ($u === '') {
            return '';
        }
        if (preg_match('#^https?://#i', $u)) {
            return $u;
        }
        if ($u[0] === '/') {
            return $u;
        }
        // Путь без протокола и без ведущего / - считаем локальным (assets/img/demo/1.jpg)
        if (strpos($u, ':') === false && preg_match('#^[a-zA-Z0-9_.\-/]+$#', $u)) {
            return '/' . $u;
        }
        return '';
    }

    /**
     * Добавляет в каждый элемент массива постов ключ safe_image.
     */
    public static function withSafeImageUrls(array $posts): array
    {
        foreach ($posts as $i => $post) {
            $posts[$i]['safe_image'] = self::safeImageUrl($post['image'] ?? '');
        }
        return $posts;
    }
}
