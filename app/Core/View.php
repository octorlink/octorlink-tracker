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
        // Só nomes simples de template (letras, números, - _ /), sempre dentro de app/Views
        if (!preg_match('~^[a-z0-9_\-]+(/[a-z0-9_\-]+){0,3}$~i', (string) $view)) {
            throw new \RuntimeException('Nome de view inválido.');
        }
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
