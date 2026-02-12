<?php

declare(strict_types=1);

namespace App\Repositories;

use PDO;

/**
 * Репозиторий постов. Работа с БД, без логики подсчёта просмотров.
 */
class PostRepository
{
    public function __construct(private PDO $pdo) {}

    /**
     * Три последних поста по дате публикации в указанной категории.
     */
    public function findLatestByCategoryId(int $categoryId, int $limit = 3): array
    {
        $limit = max(1, $limit);
        $sql = "SELECT p.id, p.image, p.title, p.description, p.author, p.views, p.published_at
            FROM posts p
            INNER JOIN post_category pc ON pc.post_id = p.id AND pc.category_id = ?
            ORDER BY p.published_at DESC
            LIMIT " . (int) $limit;
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([$categoryId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Посты категории с сортировкой (поле + направление) и пагинацией.
     */
    public function findByCategoryId(int $categoryId, string $sort, string $order, int $limit, int $offset): array
    {
        $dir = $order === 'asc' ? 'ASC' : 'DESC';
        $orderBy = $sort === 'views'
            ? "p.views {$dir}, p.published_at DESC"
            : "p.published_at {$dir}";
        $limit = max(1, $limit);
        $offset = max(0, $offset);
        $sql = "SELECT p.id, p.image, p.title, p.description, p.author, p.views, p.published_at
            FROM posts p
            INNER JOIN post_category pc ON pc.post_id = p.id AND pc.category_id = ?
            ORDER BY {$orderBy}
            LIMIT " . (int) $limit . " OFFSET " . (int) $offset;
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([$categoryId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Общее количество постов в категории.
     */
    public function countByCategoryId(int $categoryId): int
    {
        $stmt = $this->pdo->prepare(
            'SELECT COUNT(*) FROM post_category WHERE category_id = ?'
        );
        $stmt->execute([$categoryId]);
        return (int) $stmt->fetchColumn();
    }

    /**
     * Один пост по ID с категориями.
     */
    public function findByIdWithCategories(int $id): ?array
    {
        $stmt = $this->pdo->prepare(
            'SELECT id, image, title, description, content, author, views, published_at FROM posts WHERE id = ?'
        );
        $stmt->execute([$id]);
        $post = $stmt->fetch(PDO::FETCH_ASSOC);
        if (!$post) {
            return null;
        }
        $post['categories'] = $this->getCategoriesByPostId((int) $post['id']);
        return $post;
    }

    /**
     * Список категорий поста (id, name).
     */
    public function getCategoriesByPostId(int $postId): array
    {
        $sql = 'SELECT c.id, c.name FROM categories c INNER JOIN post_category pc ON pc.category_id = c.id WHERE pc.post_id = ?';
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([$postId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Похожие посты: те же категории, кроме текущего, по дате, лимит 3.
     */
    public function findSimilarByPostId(int $postId, int $limit = 3): array
    {
        $limit = max(1, $limit);
        $sql = "SELECT DISTINCT p.id, p.image, p.title, p.published_at
            FROM posts p
            INNER JOIN post_category pc ON pc.post_id = p.id
            WHERE p.id != ?
              AND pc.category_id IN (SELECT category_id FROM post_category WHERE post_id = ?)
            ORDER BY p.published_at DESC
            LIMIT " . (int) $limit;
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([$postId, $postId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Увеличить счётчик просмотров поста на 1.
     */
    public function incrementViews(int $postId): void
    {
        $this->pdo->prepare('UPDATE posts SET views = views + 1 WHERE id = ?')->execute([$postId]);
    }
}
