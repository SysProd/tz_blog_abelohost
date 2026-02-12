{* Страница поста: полный текст, категории, блок похожих *}
<article class="single-post">
    <header class="post-header">
        <h1 class="post-title">{$post.title|escape}</h1>
        <div class="post-meta">
            <span class="post-meta-item">
                <time datetime="{$post.published_at}">{$post.published_at|date_format:'%d.%m.%Y %H:%M'}</time>
            </span>
            {if $post.author}
                <span class="post-meta-item post-author">{$post.author|escape}</span>
            {/if}
            {if $post.categories|@count > 0}
                <span class="post-meta-item post-categories">
                    {foreach $post.categories as $cat name="cats"}
                        <a href="/category/{$cat.id}" class="post-cat-link">{$cat.name|escape}</a>{if !$smarty.foreach.cats.last} · {/if}
                    {/foreach}
                </span>
            {/if}
            <span class="post-meta-item post-views">
                <svg class="icon-eye" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M12 5c-5 0-9 4-9 7s4 7 9 7 9-4 9-7-4-7-9-7z"/><circle cx="12" cy="12" r="3"/></svg>
                {$post.views}
            </span>
        </div>
    </header>
    {if $post.safe_image}
        <figure class="post-figure">
            <img src="{$post.safe_image|escape}" alt="" class="post-image" loading="lazy">
        </figure>
    {/if}
    <div class="post-content">
        {* Сначала экранируем, потом nl2br; nofilter чтобы <br /> не превращались в текст *}
        {$post.content|escape:'html'|nl2br nofilter}
    </div>
</article>

{if $similar|@count > 0}
    <aside class="similar-posts">
        <h2 class="similar-title">Похожие статьи</h2>
        <ul class="post-list post-list-inline">
            {foreach $similar as $sp}
                <li class="post-item">
                    <a href="/post/{$sp.id}" class="similar-card">
                        {if $sp.safe_image}
                            <img src="{$sp.safe_image|escape}" alt="" class="similar-card-image" loading="lazy">
                        {/if}
                        <span class="similar-card-title">{$sp.title|escape}</span>
                        <time class="similar-card-date" datetime="{$sp.published_at}">{$sp.published_at|date_format:'%d.%m.%Y'}</time>
                    </a>
                </li>
            {/foreach}
        </ul>
    </aside>
{/if}
