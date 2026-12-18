<?php
namespace App\Core;

use PDO;

/**
 * Acesso ao banco via PDO com prepared statements (proteção contra SQL injection).
 */
class DB
{
    /** @var PDO|null */
    private static $pdo = null;

    public static function pdo()
    {
        if (self::$pdo === null) {
            $dsn = sprintf(
                'mysql:host=%s;port=%d;dbname=%s;charset=utf8mb4',
                config('db.host', 'localhost'),
                (int) config('db.port', 3306),
                config('db.name', '')
            );
            self::$pdo = new PDO($dsn, config('db.user', ''), config('db.password', ''), [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES   => false,
            ]);
            self::$pdo->exec("SET time_zone = '" . date('P') . "'");
        }
        return self::$pdo;
    }

    public static function query($sql, array $params = [])
    {
        $st = self::pdo()->prepare($sql);
        $st->execute($params);
        return $st;
    }

    public static function all($sql, array $params = [])
    {
        return self::query($sql, $params)->fetchAll();
    }

    public static function one($sql, array $params = [])
    {
        $row = self::query($sql, $params)->fetch();
        return $row === false ? null : $row;
    }

    public static function value($sql, array $params = [])
    {
        $v = self::query($sql, $params)->fetchColumn();
        return $v === false ? null : $v;
    }

    public static function exec($sql, array $params = [])
    {
        return self::query($sql, $params)->rowCount();
    }

    /** Insere e retorna o ID. Colunas vêm de código interno, nunca do usuário. */
    public static function insert($table, array $data)
    {
        $cols = array_keys($data);
        $sql = 'INSERT INTO `' . $table . '` (`' . implode('`,`', $cols) . '`) VALUES (' . rtrim(str_repeat('?,', count($cols)), ',') . ')';
        self::query($sql, array_values($data));
        return (int) self::pdo()->lastInsertId();
    }

    public static function update($table, array $data, $id, $pk = 'id')
    {
        $sets = [];
        foreach (array_keys($data) as $c) {
            $sets[] = '`' . $c . '` = ?';
        }
        $sql = 'UPDATE `' . $table . '` SET ' . implode(', ', $sets) . ' WHERE `' . $pk . '` = ?';
        $params = array_values($data);
        $params[] = $id;
        return self::exec($sql, $params);
    }

    public static function delete($table, $id, $pk = 'id')
    {
        return self::exec('DELETE FROM `' . $table . '` WHERE `' . $pk . '` = ?', [$id]);
    }

    public static function transaction(callable $fn)
    {
        $pdo = self::pdo();
        $pdo->beginTransaction();
        try {
            $r = $fn();
            $pdo->commit();
            return $r;
        } catch (\Throwable $e) {
            $pdo->rollBack();
            throw $e;
        }
    }
}
