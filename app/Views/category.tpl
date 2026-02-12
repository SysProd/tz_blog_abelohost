{* Страница категории: описание, сортировка, список постов, пагинация *}
<header class="category-header">
    <h1 class="page-title">{$category.name|escape}</h1>
    {if $category.description}
        <p class="category-desc">{$category.description|escape}</p>
    {/if}
    <div class="category-toolbar">
        <span class="sort-label">Сортировка:</span>
        <a href="/category/{$category.id}?sort=date&order={if $current_sort == 'date'}{if $current_order == 'desc'}asc{else}desc{/if}{else}desc{/if}{if $current_page > 1}&page={$current_page}{/if}" class="sort-link{if $current_sort == 'date'} is-active{/if}">
            по дате
            {if $current_sort == 'date'}
                {if $current_order == 'desc'}
                    <svg class="sort-arrow" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M18 15l-6-6-6 6"/></svg>
                {else}
                    <svg class="sort-arrow" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M6 9l6 6 6-6"/></svg>
                {/if}
            {/if}
        </a>
        <a href="/category/{$category.id}?sort=views&order={if $current_sort == 'views'}{if $current_order == 'desc'}asc{else}desc{/if}{else}desc{/if}{if $current_page > 1}&page={$current_page}{/if}" class="sort-link{if $current_sort == 'views'} is-active{/if}">
            по просмотрам
            {if $current_sort == 'views'}
                {if $current_order == 'desc'}
                    <svg class="sort-arrow" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M18 15l-6-6-6 6"/></svg>
                {else}
                    <svg class="sort-arrow" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M6 9l6 6 6-6"/></svg>
                {/if}
            {/if}
        </a>
    </div>
</header>

<ul class="post-list post-list-grid">
    {foreach $posts as $post}
        <li class="post-item">
            <article class="post-card">
                {if $post.safe_image}
                    <a href="/post/{$post.id}" class="post-card-image-wrap">
                        <img src="{$post.safe_image|escape}" alt="" class="post-card-image" loading="lazy">
                    </a>
                {/if}
                <div class="post-card-body">
                    <h2 class="post-card-title">
                        <a href="/post/{$post.id}">{$post.title|escape}</a>
                    </h2>
                    <p class="post-card-desc">{$post.description|escape}</p>
                    <div class="post-card-meta">
                        <time datetime="{$post.published_at}">{$post.published_at|date_format:'%d.%m.%Y'}</time>
                        <span class="post-card-views">
                            <svg class="icon-eye" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M12 5c-5 0-9 4-9 7s4 7 9 7 9-4 9-7-4-7-9-7z"/><circle cx="12" cy="12" r="3"/></svg>
                            {$post.views}
                        </span>
                    </div>
                </div>
            </article>
        </li>
    {/foreach}
</ul>

{if $total_pages > 1}
    <nav class="pagination" aria-label="Пагинация">
        {if $has_prev}
            <a href="/category/{$category.id}?page={$prev_page}&sort={$current_sort}&order={$current_order}" class="pagination-link pagination-prev">Назад</a>
        {/if}
        <span class="pagination-info">Страница {$current_page} из {$total_pages}</span>
        {if $has_next}
            <a href="/category/{$category.id}?page={$next_page}&sort={$current_sort}&order={$current_order}" class="pagination-link pagination-next">Вперёд</a>
        {/if}
    </nav>
{/if}

{if $posts|@count == 0}
    <p class="empty-state">В этой категории пока нет статей.</p>
{/if}
