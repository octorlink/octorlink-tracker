<?php
namespace App\Core;

/**
 * Proteção contra CSRF: todo formulário do painel envia um token de sessão.
 */
class Csrf
{
    public static function token()
    {
        if (empty($_SESSION['_csrf'])) {
            $_SESSION['_csrf'] = bin2hex(random_bytes(32));
        }
        return $_SESSION['_csrf'];
    }

    public static function check()
    {
        $sent = $_POST['_csrf'] ?? ($_SERVER['HTTP_X_CSRF_TOKEN'] ?? '');
        return is_string($sent) && !empty($_SESSION['_csrf']) && hash_equals($_SESSION['_csrf'], $sent);
    }

    public static function verifyOrFail()
    {
        if (!self::check()) {
            http_response_code(403);
            echo 'Sessão expirada ou requisição inválida. Volte e tente novamente.';
            exit;
        }
    }
}
