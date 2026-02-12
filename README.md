# Блог на PHP + MySQL + Smarty

Обычный блог без фреймворков: PHP 8.1, PDO, Smarty для шаблонов. Роутинг свой, разметка в .tpl.

## Что нужно

PHP 8.1+, MySQL (5.7 или 8), Composer.

## Как поднять

Клонируй репо, ставим зависимости:

```bash
composer install
```

Создание БД и юзера (логин/пароль пишем в .env):

```sql
CREATE DATABASE tz_blog CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
CREATE USER 'tz_blog'@'localhost' IDENTIFIED BY 'пароль';
GRANT ALL ON tz_blog.* TO 'tz_blog'@'localhost';
FLUSH PRIVILEGES;
```

Структуру накатываем так:

```bash
mysql -u tz_blog -p tz_blog < database/schema.sql
```

Настройки через .env. копируем из .env.example в .env и правишь под себя. Важно: DB_*, APP_NAME, APP_DEBUG (true - ошибки в браузере, false - в storage/logs), VIEWS_MODE, VIEWS_UNIQUE_HOURS, PER_PAGE. Полный список переменных в .env.example.

Демо-данные для записи в базу:

```bash
php database/seed.php
```

Скрипт создаёт категории и 50-150 постов. Картинки лежат в public/assets/img/demo/ (1.jpg, 2.jpg и т.д.).

Запуск через встроенный сервер:

```bash
php -S localhost:8000 -t public public/router.php
```

Для открытия проекта переходим по локальному пути: http://localhost:8000. 


## Что где лежит

- public/index.php - точка входа, роутер дергает контроллеры
- app/Config - конфиг, подгрузка .env
- app/Core - db, Router, SmartyFactory, ErrorHandler
- app/Controllers - Home, Category, Post
- app/Repositories - работа с БД
- app/Services - Paginator, ViewCounter
- app/Views - шаблоны Smarty (layouts/base, home, category, post)
- database/schema.sql, seed.php
- storage/smarty - компил и кэш шаблонов

## Маршруты

- `/` - главная: блоки по категориям, в каждом по 3 последних поста, ссылка «Все статьи» ведёт на страницу категории
- `/category/{id}` - список постов категории. Есть сортировка (по дате / по просмотрам) и направление (asc/desc), в URL: sort=date|views, order=asc|desc. Пагинация: page=N, размер страницы из PER_PAGE
- `/post/{id}` - одна статья, категории, блок «похожие» (до 3), счётчик просмотров

## Просмотры

В .env: VIEWS_MODE="simple"||"unique". 

simple - каждый заход поста увеличивает счётчик. 

unique - один просмотр на посетителя за окно (VIEWS_UNIQUE_HOURS). 

Посетитель по cookie vid (UUID), факты в post_views.

## Стили

Исходники в public/assets/scss/main.scss. Сборка:

```bash
sass public/assets/scss/main.scss public/assets/css/main.css
```

Готовый main.css уже в репо, перезапускать sass не обязательно.

## Лицензия

MIT.
