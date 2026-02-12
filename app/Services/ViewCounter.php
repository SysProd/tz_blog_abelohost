<?php

declare(strict_types=1);

namespace App\Services;

use App\Repositories\PostRepository;
use App\Repositories\ViewRepository;

/**
 * Сервис подсчёта просмотров: simple (каждый заход) или unique (1 раз за окно на посетителя).
 */
class ViewCounter
{
    private const COOKIE_NAME = 'vid';
    private const COOKIE_TTL = 31536000; // 1 год

    public function __construct(
        private PostRepository $postRepository,
        private ViewRepository $viewRepository,
        private string $mode,
        private int $uniqueHours
    ) {}

    /**
     * Учитывает просмотр поста: в simple - инкремент, в unique - проверка окна + запись.
     */
    public function countView(int $postId, ?string $visitorKey = null): void
    {
        if ($this->mode === 'simple') {
            $this->postRepository->incrementViews($postId);
            return;
        }

        // unique: нужен ключ посетителя
        $key = $visitorKey ?? $this->generateVisitorKey();
        $from = date('Y-m-d H:i:s', time() - $this->uniqueHours * 3600);

        if ($this->viewRepository->hasViewInWindow($postId, $key, $from)) {
            return;
        }
        $this->viewRepository->recordViewAndIncrement($postId, $key);
    }

    /**
     * Отправить cookie с ключом посетителя (вызвать до вывода контента).
     */
    public function sendVisitorCookie(): void
    {
        if ($this->mode !== 'unique') {
            return;
        }
        if (isset($_COOKIE[self::COOKIE_NAME]) && preg_match('/^[a-f0-9-]{36}$/i', $_COOKIE[self::COOKIE_NAME])) {
            return;
        }
        $value = $this->generateVisitorKey();
        setcookie(self::COOKIE_NAME, $value, [
            'expires'  => time() + self::COOKIE_TTL,
            'path'     => '/',
            'samesite' => 'Lax',
        ]);
        $_COOKIE[self::COOKIE_NAME] = $value;
    }

    /**
     * Текущий ключ посетителя из cookie (для передачи в countView).
     */
    public function getVisitorKey(): ?string
    {
        $v = $_COOKIE[self::COOKIE_NAME] ?? null;
        if ($v === null || !preg_match('/^[a-f0-9-]{36}$/i', $v)) {
            return null;
        }
        return $v;
    }

    private function generateVisitorKey(): string
    {
        $data = random_bytes(16);
        $data[6] = chr(ord($data[6]) & 0x0f | 0x40);
        $data[8] = chr(ord($data[8]) & 0x3f | 0x80);
        return vsprintf('%s%s-%s-%s-%s-%s%s%s', str_split(bin2hex($data), 4));
    }
}
