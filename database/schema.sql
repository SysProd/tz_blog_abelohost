-- Схема БД блога. utf8mb4.
-- Если таблица posts уже есть без author: ALTER TABLE posts ADD COLUMN author VARCHAR(255) NOT NULL DEFAULT '' AFTER content;

SET NAMES utf8mb4;
SET CHARACTER SET utf8mb4;

-- Категории
CREATE TABLE IF NOT EXISTS categories (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    description TEXT,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Статьи
CREATE TABLE IF NOT EXISTS posts (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    image VARCHAR(512) NOT NULL DEFAULT '',
    title VARCHAR(255) NOT NULL,
    description VARCHAR(512) NOT NULL DEFAULT '',
    content LONGTEXT NOT NULL,
    author VARCHAR(255) NOT NULL DEFAULT '',
    views INT UNSIGNED NOT NULL DEFAULT 0,
    published_at DATETIME NOT NULL,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_published_at (published_at),
    INDEX idx_views (views)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Связь статей и категорий (many-to-many)
CREATE TABLE IF NOT EXISTS post_category (
    post_id INT UNSIGNED NOT NULL,
    category_id INT UNSIGNED NOT NULL,
    PRIMARY KEY (post_id, category_id),
    INDEX idx_category_post (category_id, post_id),
    FOREIGN KEY (post_id) REFERENCES posts(id) ON DELETE CASCADE,
    FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Уникальные просмотры (для режима unique): пост, ключ посетителя, время
CREATE TABLE IF NOT EXISTS post_views (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    post_id INT UNSIGNED NOT NULL,
    visitor_key VARCHAR(64) NOT NULL,
    viewed_at DATETIME NOT NULL,
    INDEX idx_post_visitor_time (post_id, visitor_key, viewed_at),
    FOREIGN KEY (post_id) REFERENCES posts(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
