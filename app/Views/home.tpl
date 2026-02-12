{* Главная: секции категорий, по 3 карточки в ряд, заголовок + «Все статьи» в одной строке *}
<h1 class="page-title visually-hidden">Главная</h1>

{foreach $sections as $section}
    <section class="category-section">
        <header class="category-section-header">
            <h2 class="section-title">{$section.category.name|escape}</h2>
            <a href="/category/{$section.category.id}" class="link-view-all">Все статьи</a>
        </header>
        {if $section.category.description}
            <p class="section-desc">{$section.category.description|escape}</p>
        {/if}
        <ul class="post-list post-list-grid">
            {foreach $section.posts as $post}
                <li class="post-item">
                    <article class="post-card">
                        {if $post.safe_image}
                            <a href="/post/{$post.id}" class="post-card-image-wrap">
                                <img src="{$post.safe_image|escape}" alt="" class="post-card-image" loading="lazy">
                            </a>
                        {/if}
                        <div class="post-card-body">
                            <h3 class="post-card-title">
                                <a href="/post/{$post.id}">{$post.title|escape}</a>
                            </h3>
                            <div class="post-card-meta">
                                <time datetime="{$post.published_at}">{$post.published_at|date_format:'%d.%m.%Y'}</time>
                                <span class="post-card-views">
                                    <svg class="icon-eye" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M12 5c-5 0-9 4-9 7s4 7 9 7 9-4 9-7-4-7-9-7z"/><circle cx="12" cy="12" r="3"/></svg>
                                    {$post.views}
                                </span>
                            </div>
                            <p class="post-card-desc">{$post.description|escape}</p>
                            <a href="/post/{$post.id}" class="post-card-read-more">Читать далее</a>
                        </div>
                    </article>
                </li>
            {/foreach}
        </ul>
    </section>
{foreachelse}
    <p class="empty-state">Пока нет ни одной категории с постами.</p>
{/foreach}
