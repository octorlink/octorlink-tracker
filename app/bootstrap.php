<?php
/**
 * Inicialização do sistema: configuração, autoload, erros e helpers.
 * Compatível com PHP 7.4+ (recomendado 8.1+).
 */

define('ROOT_PATH', dirname(__DIR__));
define('APP_PATH', ROOT_PATH . '/app');
define('PUBLIC_PATH', ROOT_PATH . '/public');
define('UPLOAD_PATH', PUBLIC_PATH . '/uploads');
define('STORAGE_PATH', ROOT_PATH . '/storage');
define('APP_VERSION', '2.1.1');

// Autoload simples: App\Core\DB -> app/Core/DB.php
// Só aceita nomes de classe válidos e arquivos dentro de app/ (lista branca de pastas).
spl_autoload_register(function ($class) {
    if (!preg_match('/^App\\\\(Core|Models|Controllers)(\\\\[A-Za-z][A-Za-z0-9]*){1,2}$/', $class)) {
        return;
    }
    $file = realpath(APP_PATH . '/' . str_replace('\\', '/', substr($class, 4)) . '.php');
    if ($file !== false && strpos($file, realpath(APP_PATH) . DIRECTORY_SEPARATOR) === 0) {
        require_once $file;
    }
});

require APP_PATH . '/helpers.php';

// Configuração
$configFile = ROOT_PATH . '/config/config.php';
$GLOBALS['__config'] = is_file($configFile) ? require $configFile : null;

date_default_timezone_set(config('timezone', 'America/Bahia'));
mb_internal_encoding('UTF-8');

// Tratamento de erros
$isDev = config('env', 'production') === 'development';
error_reporting(E_ALL);
ini_set('display_errors', $isDev ? '1' : '0');
ini_set('log_errors', '1');
ini_set('error_log', STORAGE_PATH . '/logs/php-error.log');

set_exception_handler(function ($e) use ($isDev) {
    error_log('[' . date('c') . '] ' . get_class($e) . ': ' . $e->getMessage() . ' em ' . $e->getFile() . ':' . $e->getLine());
    if (!headers_sent()) {
        http_response_code(500);
        header('Content-Type: text/html; charset=utf-8');
    }
    if ($isDev) {
        echo '<pre>' . e((string) $e) . '</pre>';
    } else {
        echo '<!doctype html><meta charset="utf-8"><title>Erro</title><div style="font-family:sans-serif;padding:40px;text-align:center"><h1>Ops! Algo deu errado.</h1><p>Tente novamente em instantes.</p></div>';
    }
    exit;
});
