<?php
namespace App\Core;

use App\Core\Router;
use App\Controllers\Site\SiteController;
use App\Controllers\Admin\AdminController;
use App\Controllers\InstallController;

/**
 * Ponto de entrada da aplicação: decide entre instalação, painel e site público.
 * Chamado por public/index.php.
 */
class Kernel
{
    public static function run()
    {
        $path = request_path();
        $method = request_method();

        // Instalação ainda não feita
        if (!InstallController::isInstalled()) {
            (new InstallController())->handle($path);
            return;
        }

        // Força HTTPS em produção
        if (config('force_https', true) && !is_https() && PHP_SAPI !== 'cli-server') {
            redirect('https://' . preg_replace('/[^a-z0-9\.\-:]/i', '', (string) ($_SERVER['HTTP_HOST'] ?? '')) . ($_SERVER['REQUEST_URI'] ?? '/'), 301);
        }

        // Cabeçalhos de segurança comuns
        header('X-Content-Type-Options: nosniff');
        header('Referrer-Policy: strict-origin-when-cross-origin');
        header('Permissions-Policy: geolocation=(), camera=(), microphone=()');
        if (is_https()) {
            header('Strict-Transport-Security: max-age=31536000');
        }

        // Painel administrativo
        if ($path === '/admin' || strpos($path, '/admin/') === 0) {
            (new AdminController())->handle($method, $path);
            return;
        }

        // Site público
        $site = new SiteController();
        $router = new Router();
        $router->get('/sitemap.xml', [$site, 'sitemap']);
        $router->get('/robots.txt', [$site, 'robots']);
        $router->get('/whatsapp', [$site, 'whatsapp']);
        $router->post('/contato/enviar', [$site, 'leadSubmit']);
        $router->get('/blog', [$site, 'blogIndex']);
        $router->get('/blog/{slug}', [$site, 'blogPost']);
        $router->get('/planos/{slug}', [$site, 'planPage']);
        if (!$router->dispatch($method, rtrim($path, '/') === '' ? '/' : $path)) {
            $site->page($path);
        }
    }
}
