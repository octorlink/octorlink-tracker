<?php
/**
 * OctorLink Tracker - controlador frontal.
 * Todas as URLs passam por aqui (ver .htaccess).
 */

// Servidor embutido do PHP (testes locais): entrega arquivos estáticos diretamente
if (PHP_SAPI === 'cli-server') {
    $f = __DIR__ . parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
    if (is_file($f) && !preg_match('~\.php$~', $f)) {
        return false;
    }
}

require dirname(__DIR__) . '/app/bootstrap.php';

use App\Core\Router;
use App\Controllers\Site\SiteController;
use App\Controllers\Admin\AdminController;
use App\Controllers\InstallController;

$path = '/' . ltrim((string) parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH), '/');
$path = rawurldecode($path);
$method = request_method();

// Instalação ainda não feita
if (!InstallController::isInstalled()) {
    (new InstallController())->handle($path);
    exit;
}

// Força HTTPS em produção
if (config('force_https', true) && !is_https() && PHP_SAPI !== 'cli-server') {
    redirect('https://' . ($_SERVER['HTTP_HOST'] ?? '') . ($_SERVER['REQUEST_URI'] ?? '/'), 301);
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
    exit;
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
