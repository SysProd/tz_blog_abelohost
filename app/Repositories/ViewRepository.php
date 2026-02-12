<?php

declare(strict_types=1);

namespace App\Repositories;

use PDO;

/**
 * Репозиторий уникальных просмотров (post_views).
 */
class ViewRepository
{
    public function __construct(private PDO $pdo) {}

    /**
     * Есть ли запись просмотра этого поста данным посетителем после указанного времени.
     */
    public function hasViewInWindow(int $postId, string $visitorKey, string $fromDatetime): bool
    {
        $key = substr($visitorKey, 0, 64);
        $stmt = $this->pdo->prepare(
            'SELECT 1 FROM post_views WHERE post_id = ? AND visitor_key = ? AND viewed_at > ? LIMIT 1'
        );
        $stmt->execute([$postId, $key, $fromDatetime]);
        return (bool) $stmt->fetch();
    }

    /**
     * Записать просмотр и увеличить счётчик поста.
     */
    public function recordViewAndIncrement(int $postId, string $visitorKey): void
    {
        $key = substr($visitorKey, 0, 64);
        $this->pdo->beginTransaction();
        try {
            $stmt = $this->pdo->prepare('INSERT INTO post_views (post_id, visitor_key, viewed_at) VALUES (?, ?, NOW())');
            $stmt->execute([$postId, $key]);
            $this->pdo->prepare('UPDATE posts SET views = views + 1 WHERE id = ?')->execute([$postId]);
            $this->pdo->commit();
        } catch (\Throwable $e) {
            $this->pdo->rollBack();
            throw $e;
        }
    }
}
