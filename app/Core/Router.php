<?php

declare(strict_types=1);

namespace App\Core;

/**
 * Простой маршрутизатор: разбирает URI и вызывает контроллер/действие.
 */
class Router
{
    private string $uri;
    private string $method;

    public function __construct(string $uri, string $method = 'GET')
    {
        $this->uri = $this->normalizeUri($uri);
        $this->method = $method;
    }

    private function normalizeUri(string $uri): string
    {
        $uri = parse_url($uri, PHP_URL_PATH) ?: '/';
        $uri = '/' . trim($uri, '/');
        return $uri === '' ? '/' : $uri;
    }

    /**
     * Возвращает ['controller' => string, 'method' => string, 'params' => array] или null при 404.
     */
    public function dispatch(): ?array
    {
        if ($this->uri === '/' || $this->uri === '') {
            return ['controller' => 'home', 'method' => 'index', 'params' => []];
        }
        if (preg_match('#^/category/(\d+)$#', $this->uri, $m)) {
            return ['controller' => 'category', 'method' => 'show', 'params' => ['id' => (int) $m[1]]];
        }
        if (preg_match('#^/post/(\d+)$#', $this->uri, $m)) {
            return ['controller' => 'post', 'method' => 'show', 'params' => ['id' => (int) $m[1]]];
        }
        return null;
    }
}
