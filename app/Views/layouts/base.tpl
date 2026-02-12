{* Базовый layout: типографика, нейтральные цвета, минимум декора *}
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{$app_name|escape}{if $page_title}: {$page_title|escape}{/if}</title>
    <link rel="icon" href="/favicon.ico" sizes="32x32">
    <link rel="icon" href="/favicon.svg" type="image/svg+xml">
    <link rel="stylesheet" href="/assets/css/main.css">
</head>
<body>
    <header class="site-header">
        <div class="container">
            <a href="/" class="site-logo">{$app_name|escape}</a>
            <nav class="site-nav"></nav>
        </div>
    </header>
    <main class="site-main">
        <div class="container {$main_container_class|default:''}">
            {include file=$content_template}
        </div>
    </main>
    <footer class="site-footer">
        <div class="container">
            <span class="footer-copy">Copyright © {$smarty.now|date_format:'%Y'} {$app_name|escape}. Все права защищены.</span>
        </div>
    </footer>
</body>
</html>
