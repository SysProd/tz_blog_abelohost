<?php

declare(strict_types=1);

namespace App\Repositories;

use PDO;

/**
 * Репозиторий категорий. Только чтение, без бизнес-логики.
 */
class CategoryRepository
{
    public function __construct(private PDO $pdo) {}

    /**
     * Все категории, у которых есть хотя бы один пост (для главной).
     */
    public function findAllWithPosts(): array
    {
        $sql = <<<'SQL'
            SELECT c.id, c.name, c.description
            FROM categories c
            INNER JOIN post_category pc ON pc.category_id = c.id
            GROUP BY c.id, c.name, c.description
            ORDER BY c.name
        SQL;
        $stmt = $this->pdo->query($sql);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Категория по ID или null.
     */
    public function findById(int $id): ?array
    {
        $stmt = $this->pdo->prepare('SELECT id, name, description FROM categories WHERE id = ?');
        $stmt->execute([$id]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row ?: null;
    }
}
