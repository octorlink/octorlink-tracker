<?php
namespace App\Core;

/**
 * Configurações gerais (tabela settings), carregadas uma vez por requisição.
 */
class Settings
{
    private static $data = null;

    public static function all()
    {
        if (self::$data === null) {
            self::$data = [];
            try {
                foreach (DB::all('SELECT setting_key, setting_value FROM settings') as $r) {
                    self::$data[$r['setting_key']] = $r['setting_value'];
                }
            } catch (\Throwable $e) {
                error_log('settings: ' . $e->getMessage());
            }
        }
        return self::$data;
    }

    public static function get($key, $default = '')
    {
        $all = self::all();
        return (isset($all[$key]) && $all[$key] !== '') ? $all[$key] : $default;
    }

    /** Substitui valores só nesta requisição (pré-visualização de rascunhos). */
    public static function override(array $values)
    {
        self::all();
        foreach ($values as $k => $v) {
            self::$data[$k] = (string) $v;
        }
    }

    public static function set($key, $value)
    {
        DB::exec(
            'INSERT INTO settings (setting_key, setting_value, updated_at) VALUES (?, ?, NOW())
             ON DUPLICATE KEY UPDATE setting_value = VALUES(setting_value), updated_at = NOW()',
            [$key, (string) $value]
        );
        if (self::$data !== null) {
            self::$data[$key] = (string) $value;
        }
    }
}
