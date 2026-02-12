<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\SmartyFactory;
use App\Repositories\PostRepository;
use App\Services\ViewCounter;

/**
 * Страница поста: данные, категории, похожие посты, учёт просмотра.
 */
class PostController
{
    private const SIMILAR_LIMIT = 3;

    public function __construct(
        private PostRepository $postRepository,
        private ViewCounter $viewCounter,
        private array $config
    ) {}

    public function show(int $id): void
    {
        $post = $this->postRepository->findByIdWithCategories($id);
        if ($post === null) {
            \App\Core\ErrorHandler::sendErrorPage(404, 'Статья не найдена');
            return;
        }

        $this->viewCounter->sendVisitorCookie();
        $this->viewCounter->countView($id, $this->viewCounter->getVisitorKey());

        $post = $this->postRepository->findByIdWithCategories($id);
        $post['safe_image'] = \App\Core\Security::safeImageUrl($post['image'] ?? '');
        $similar = \App\Core\Security::withSafeImageUrls(
            $this->postRepository->findSimilarByPostId($id, self::SIMILAR_LIMIT)
        );

        $smarty = SmartyFactory::create($this->config);
        $smarty->assign('page_title', $post['title']);
        $smarty->assign('post', $post);
        $smarty->assign('similar', $similar);
        $smarty->assign('content_template', 'post.tpl');
        $smarty->display('layouts/base.tpl');
    }
}
