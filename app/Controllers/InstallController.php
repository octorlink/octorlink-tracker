<?php
namespace App\Controllers;

use App\Core\DB;
use App\Core\Auth;
use App\Core\View;

/**
 * Instalador: cria as tabelas, o conteúdo inicial e o primeiro administrador.
 * Só funciona enquanto storage/installed.lock não existir.
 * Exige a "chave de instalação" (app_key do config.php) para impedir que
 * terceiros criem um administrador antes de você.
 */
class InstallController
{
    public static function lockFile()
    {
        return STORAGE_PATH . '/installed.lock';
    }

    public static function isInstalled()
    {
        return config('db.name') !== null && is_file(self::lockFile());
    }

    public function handle($path)
    {
        header('X-Robots-Tag: noindex, nofollow');
        header('Content-Type: text/html; charset=utf-8');
        if ($path !== '/instalar') {
            redirect('/instalar');
        }
        $errors = [];
        $data = ['name' => '', 'email' => ''];

        if (config('db.name') === null) {
            View::render('install', ['step' => 'config', 'errors' => [], 'data' => $data]);
            return;
        }
        try {
            DB::pdo();
        } catch (\Throwable $e) {
            View::render('install', ['step' => 'db', 'errors' => ['Não foi possível conectar ao banco: ' . $e->getMessage()], 'data' => $data]);
            return;
        }
        if (!is_writable(STORAGE_PATH) || !is_writable(UPLOAD_PATH)) {
            $errors[] = 'As pastas storage/ e public/uploads/ precisam ter permissão de escrita (755 ou 775).';
        }

        if (is_post() && !$errors) {
            $data['name'] = input('name');
            $data['email'] = mb_strtolower(input('email'));
            $pass = (string) ($_POST['password'] ?? '');
            $key = (string) ($_POST['install_key'] ?? '');
            if (!hash_equals((string) config('app_key', ''), $key) || strpos((string) config('app_key'), 'TROQUE') === 0) {
                $errors[] = 'Chave de instalação incorreta. Use o valor de "app_key" do config.php (e troque o valor padrão).';
            }
            if ($data['name'] === '') { $errors[] = 'Informe o nome.'; }
            if (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) { $errors[] = 'Informe um e-mail válido.'; }
            if ($msg = Auth::validatePassword($pass)) { $errors[] = $msg; }
            if ($pass !== (string) ($_POST['password_confirm'] ?? '')) { $errors[] = 'As senhas não conferem.'; }

            if (!$errors) {
                self::install($data['name'], $data['email'], $pass);
                View::render('install', ['step' => 'done', 'errors' => [], 'data' => $data]);
                return;
            }
        }
        View::render('install', ['step' => 'form', 'errors' => $errors, 'data' => $data]);
    }

    /** Cria tabelas + conteúdo inicial + administrador. Também usado pelo bin/install.php. */
    public static function install($name, $email, $password, $withSeed = true)
    {
        $sql = file_get_contents(ROOT_PATH . '/database/schema.sql');
        $sql = preg_replace('~--[^\n]*~', '', $sql);
        foreach (array_filter(array_map('trim', explode(';', $sql))) as $stmt) {
            DB::pdo()->exec($stmt);
        }
        $hasContent = (int) DB::value('SELECT COUNT(*) FROM pages') > 0;
        if ($withSeed && !$hasContent) {
            $seed = require ROOT_PATH . '/database/seed.php';
            $seed();
        }
        if (!DB::value('SELECT id FROM users WHERE email = ?', [$email])) {
            DB::insert('users', [
                'name' => $name, 'email' => $email, 'password_hash' => Auth::hash($password), 'role' => 'admin', 'active' => 1,
            ]);
        }
        \App\Core\Migrator::markAllApplied();
        file_put_contents(self::lockFile(), 'Instalado em ' . date('c') . PHP_EOL);
    }
}
