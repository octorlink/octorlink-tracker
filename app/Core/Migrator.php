<?php
namespace App\Core;

/**
 * Atualizações do banco de dados (database/migrations/*.sql).
 * Cada arquivo roda uma única vez; o nome fica registrado na tabela migrations.
 */
class Migrator
{
    public static function files()
    {
        $files = glob(ROOT_PATH . '/database/migrations/*.sql') ?: [];
        sort($files, SORT_STRING);
        return $files;
    }

    private static function ensureTable()
    {
        DB::pdo()->exec("CREATE TABLE IF NOT EXISTS migrations (name VARCHAR(190) NOT NULL PRIMARY KEY, applied_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
    }

    /** Nomes das atualizações ainda não aplicadas. */
    public static function pending()
    {
        self::ensureTable();
        $done = array_column(DB::all('SELECT name FROM migrations'), 'name');
        $pending = [];
        foreach (self::files() as $f) {
            if (!in_array(basename($f), $done, true)) {
                $pending[] = basename($f);
            }
        }
        return $pending;
    }

    /** Aplica as atualizações pendentes. Retorna a lista do que foi aplicado. */
    public static function run()
    {
        $applied = [];
        foreach (self::pending() as $name) {
            $sql = file_get_contents(ROOT_PATH . '/database/migrations/' . $name);
            foreach (self::statements($sql) as $stmt) {
                DB::pdo()->exec($stmt);
            }
            DB::insert('migrations', ['name' => $name]);
            $applied[] = $name;
        }
        return $applied;
    }

    /** Usado na instalação nova: o schema.sql já contém todas as atualizações. */
    public static function markAllApplied()
    {
        self::ensureTable();
        foreach (self::files() as $f) {
            DB::exec('INSERT IGNORE INTO migrations (name) VALUES (?)', [basename($f)]);
        }
    }

    public static function statements($sql)
    {
        $sql = preg_replace('~^\s*--[^\n]*~m', '', $sql);
        return array_values(array_filter(array_map('trim', explode(";\n", str_replace("\r", '', $sql))), 'strlen'));
    }
}
