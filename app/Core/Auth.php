<?php
namespace App\Core;

/**
 * Autenticação do painel: sessão segura, hash de senha, bloqueio de tentativas.
 */
class Auth
{
    const MAX_ATTEMPTS_EMAIL = 5;   // por e-mail
    const MAX_ATTEMPTS_IP    = 20;  // por IP
    const LOCK_MINUTES       = 15;

    /** Inicia a sessão com cookies protegidos. */
    public static function startSession()
    {
        if (session_status() === PHP_SESSION_ACTIVE) {
            return;
        }
        ini_set('session.use_strict_mode', '1');
        ini_set('session.use_only_cookies', '1');
        session_name('octk_admin');
        session_set_cookie_params([
            'lifetime' => 0,
            'path'     => '/',
            'secure'   => is_https(),
            'httponly' => true,
            'samesite' => 'Lax',
        ]);
        session_start();

        // Expiração por inatividade
        $timeout = max(5, (int) config('session_timeout_minutes', 60)) * 60;
        if (!empty($_SESSION['uid']) && isset($_SESSION['last_activity']) && time() - $_SESSION['last_activity'] > $timeout) {
            self::logout(false);
            session_start();
            flash('warning', 'Sua sessão expirou por inatividade. Entre novamente.');
        }
        $_SESSION['last_activity'] = time();
    }

    public static function id()
    {
        return isset($_SESSION['uid']) ? (int) $_SESSION['uid'] : null;
    }

    public static function user()
    {
        static $user = false;
        if ($user === false) {
            $user = self::id() ? DB::one('SELECT id, name, email, role, active FROM users WHERE id = ? AND active = 1', [self::id()]) : null;
            // Usuário desativado/excluído perde o acesso imediatamente
            if (self::id() && !$user) {
                self::logout(false);
            }
        }
        return $user;
    }

    public static function check()
    {
        return self::user() !== null;
    }

    public static function isAdmin()
    {
        $u = self::user();
        return $u && $u['role'] === 'admin';
    }

    /** Exige login. Usado em todas as rotas /admin. */
    public static function requireLogin()
    {
        if (!self::check()) {
            if (self::wantsJson()) {
                http_response_code(401);
                header('Content-Type: application/json');
                echo json_encode(['error' => 'Não autenticado']);
                exit;
            }
            redirect('/admin/login');
        }
    }

    /** Exige perfil administrador (validação no servidor). */
    public static function requireAdmin()
    {
        self::requireLogin();
        if (!self::isAdmin()) {
            http_response_code(403);
            echo 'Acesso restrito a administradores.';
            exit;
        }
    }

    private static function wantsJson()
    {
        return str_contains($_SERVER['HTTP_ACCEPT'] ?? '', 'application/json')
            || ($_SERVER['HTTP_X_REQUESTED_WITH'] ?? '') === 'XMLHttpRequest';
    }

    private static function ipHash()
    {
        $ip = $_SERVER['REMOTE_ADDR'] ?? '0.0.0.0';
        return hash_hmac('sha256', $ip, (string) config('app_key', 'octorlink'));
    }

    public static function isLocked($email)
    {
        $since = date('Y-m-d H:i:s', time() - self::LOCK_MINUTES * 60);
        $byEmail = (int) DB::value('SELECT COUNT(*) FROM login_attempts WHERE email = ? AND success = 0 AND attempted_at > ?', [$email, $since]);
        $byIp = (int) DB::value('SELECT COUNT(*) FROM login_attempts WHERE ip_hash = ? AND success = 0 AND attempted_at > ?', [self::ipHash(), $since]);
        return $byEmail >= self::MAX_ATTEMPTS_EMAIL || $byIp >= self::MAX_ATTEMPTS_IP;
    }

    /**
     * Tenta autenticar. Retorna true/false ou 'locked'.
     */
    public static function attempt($email, $password)
    {
        $email = mb_strtolower(trim((string) $email));
        if (self::isLocked($email)) {
            return 'locked';
        }
        $user = DB::one('SELECT * FROM users WHERE email = ? AND active = 1', [$email]);
        // password_verify é executado mesmo sem usuário para não revelar e-mails válidos pelo tempo de resposta
        $hash = $user ? $user['password_hash'] : '$2y$10$abcdefghijklmnopqrstuuJ8V4v2mF3pG8b1R3x0s2rKjQ7oY0hS6';
        $ok = password_verify((string) $password, $hash) && $user;

        DB::insert('login_attempts', ['email' => $email, 'ip_hash' => self::ipHash(), 'success' => $ok ? 1 : 0]);
        // Limpeza de registros antigos
        DB::exec('DELETE FROM login_attempts WHERE attempted_at < ?', [date('Y-m-d H:i:s', time() - 86400 * 7)]);

        if (!$ok) {
            return false;
        }

        if (password_needs_rehash($user['password_hash'], self::algo())) {
            DB::update('users', ['password_hash' => self::hash($password)], $user['id']);
        }

        session_regenerate_id(true);   // evita fixação de sessão
        $_SESSION['uid'] = (int) $user['id'];
        $_SESSION['last_activity'] = time();
        unset($_SESSION['_csrf']);
        DB::update('users', ['last_login_at' => date('Y-m-d H:i:s')], $user['id']);
        return true;
    }

    public static function logout($destroy = true)
    {
        $_SESSION = [];
        if (ini_get('session.use_cookies')) {
            $p = session_get_cookie_params();
            setcookie(session_name(), '', [
                'expires' => time() - 42000, 'path' => $p['path'], 'domain' => $p['domain'],
                'secure' => $p['secure'], 'httponly' => $p['httponly'], 'samesite' => 'Lax',
            ]);
        }
        if (session_status() === PHP_SESSION_ACTIVE) {
            session_destroy();
        }
    }

    public static function algo()
    {
        return defined('PASSWORD_ARGON2ID') ? PASSWORD_ARGON2ID : PASSWORD_BCRYPT;
    }

    public static function hash($password)
    {
        return password_hash((string) $password, self::algo());
    }

    /** Regras mínimas de senha. Retorna mensagem de erro ou null. */
    public static function validatePassword($password)
    {
        if (mb_strlen((string) $password) < 10) {
            return 'A senha precisa ter pelo menos 10 caracteres.';
        }
        if (!preg_match('/[A-Za-z]/', $password) || !preg_match('/\d/', $password)) {
            return 'A senha precisa ter letras e números.';
        }
        return null;
    }
}
