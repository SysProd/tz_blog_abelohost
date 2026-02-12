<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\SmartyFactory;
use App\Repositories\CategoryRepository;
use App\Repositories\PostRepository;

/**
 * Главная: категории с постами, по 3 последних в каждой.
 */
class HomeController
{
    private const LATEST_PER_CATEGORY = 3;

    public function __construct(
        private CategoryRepository $categoryRepository,
        private PostRepository $postRepository,
        private array $config
    ) {}

    public function index(): void
    {
        $categories = $this->categoryRepository->findAllWithPosts();
        $sections = [];
        foreach ($categories as $cat) {
            $posts = $this->postRepository->findLatestByCategoryId((int) $cat['id'], self::LATEST_PER_CATEGORY);
            $sections[] = [
                'category' => $cat,
                'posts'    => \App\Core\Security::withSafeImageUrls($posts),
            ];
        }

        $smarty = SmartyFactory::create($this->config);
        $smarty->assign('page_title', 'Главная');
        $smarty->assign('main_container_class', 'container--wide');
        $smarty->assign('sections', $sections);
        $smarty->assign('content_template', 'home.tpl');
        $smarty->display('layouts/base.tpl');
    }
}
