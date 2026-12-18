<?php
namespace App\Core;

/**
 * Renderização de templates PHP (app/Views).
 * Templates sempre usam e() para escapar dados.
 */
class View
{
    public static function render($view, array $data = [], $layout = null)
    {
        $content = self::fetch($view, $data);
        if ($layout) {
            $data['content'] = $content;
            $content = self::fetch($layout, $data);
        }
        echo $content;
    }

    public static function fetch($view, array $data = [])
    {
        $file = APP_PATH . '/Views/' . $view . '.php';
        if (!is_file($file)) {
            throw new \RuntimeException('View não encontrada: ' . $view);
        }
        extract($data, EXTR_SKIP);
        ob_start();
        include $file;
        return ob_get_clean();
    }
}
