<?php

declare(strict_types=1);

namespace App\Core;

/**
 * Создаёт и настраивает экземпляр Smarty (глобальный класс из пакета smarty/smarty).
 */
class SmartyFactory
{
    public static function create(array $config): \Smarty
    {
        $smarty = new \Smarty();
        $base = $config['base_path'];
        $smarty->setTemplateDir($base . '/app/Views');
        $smarty->setCompileDir($config['storage_path'] . '/smarty/compile');
        $smarty->setCacheDir($config['storage_path'] . '/smarty/cache');
        $smarty->escape_html = true;
        $smarty->assign('app_name', $config['app_name'] ?? 'Блог');
        return $smarty;
    }
}
