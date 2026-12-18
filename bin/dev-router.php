<?php
/**
 * Somente para testes locais com o servidor embutido do PHP:
 *   php -S 127.0.0.1:8080 -t public bin/dev-router.php
 * Entrega os arquivos estáticos de public/ e manda o resto para public/index.php.
 * Não é usado na hospedagem (lá quem faz isso é o .htaccess).
 */
if (PHP_SAPI !== 'cli-server') {
    exit;
}
$uri = (string) parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);
$public = realpath(dirname(__DIR__) . '/public');
$real = realpath($public . $uri);
if ($real !== false && strpos($real, $public . DIRECTORY_SEPARATOR) === 0 && is_file($real) && substr($real, -4) !== '.php') {
    return false;
}
chdir($public);
$_SERVER['SCRIPT_NAME'] = '/index.php';
require $public . '/index.php';
