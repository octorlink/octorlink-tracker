<?php
namespace App\Core;

/**
 * Textos editáveis do site (tabela content_blocks).
 */
class Content
{
    private static $data = null;

    public static function get($key, $default = '')
    {
        if (self::$data === null) {
            self::$data = [];
            try {
                foreach (DB::all('SELECT block_key, value FROM content_blocks') as $r) {
                    self::$data[$r['block_key']] = $r['value'];
                }
            } catch (\Throwable $e) {
                error_log('content: ' . $e->getMessage());
            }
        }
        return (isset(self::$data[$key]) && self::$data[$key] !== '') ? self::$data[$key] : $default;
    }
}
