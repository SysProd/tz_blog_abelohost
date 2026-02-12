<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\SmartyFactory;
use App\Repositories\CategoryRepository;
use App\Repositories\PostRepository;
use App\Services\Paginator;

/**
 * Страница категории: описание, список постов, сортировка и пагинация.
 */
class CategoryController
{
    private const VALID_SORT = ['date', 'views'];
    private const VALID_ORDER = ['asc', 'desc'];

    public function __construct(
        private CategoryRepository $categoryRepository,
        private PostRepository $postRepository,
        private array $config
    ) {}

    public function show(int $id): void
    {
        $category = $this->categoryRepository->findById($id);
        if ($category === null) {
            \App\Core\ErrorHandler::sendErrorPage(404, 'Категория не найдена');
            return;
        }

        $sort = $this->parseSort($_GET['sort'] ?? 'date');
        $order = $this->parseOrder($_GET['order'] ?? 'desc');
        $perPage = $this->config['per_page'];
        $page = $this->parsePage($_GET['page'] ?? 1);

        $total = $this->postRepository->countByCategoryId($id);
        $paginator = new Paginator($total, $page, $perPage);

        $posts = [];
        if ($paginator->totalPages() > 0 && $page <= $paginator->totalPages()) {
            $posts = \App\Core\Security::withSafeImageUrls($this->postRepository->findByCategoryId(
                $id,
                $sort,
                $order,
                $perPage,
                $paginator->offset()
            ));
        }

        $smarty = SmartyFactory::create($this->config);
        $smarty->assign('page_title', $category['name']);
        $smarty->assign('category', $category);
        $smarty->assign('posts', $posts);
        $smarty->assign('current_sort', $sort);
        $smarty->assign('current_order', $order);
        $smarty->assign('total_pages', $paginator->totalPages());
        $smarty->assign('current_page', $paginator->currentPage());
        $smarty->assign('has_prev', $paginator->hasPrev());
        $smarty->assign('has_next', $paginator->hasNext());
        $smarty->assign('prev_page', $paginator->prevPage());
        $smarty->assign('next_page', $paginator->nextPage());
        $smarty->assign('content_template', 'category.tpl');
        $smarty->display('layouts/base.tpl');
    }

    private function parseSort(string $value): string
    {
        return in_array($value, self::VALID_SORT, true) ? $value : 'date';
    }

    private function parseOrder(string $value): string
    {
        return in_array($value, self::VALID_ORDER, true) ? $value : 'desc';
    }

    private function parsePage(mixed $value): int
    {
        $p = filter_var($value, FILTER_VALIDATE_INT);
        return ($p !== false && $p >= 1) ? $p : 1;
    }
}
