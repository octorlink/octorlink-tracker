<?php
namespace App\Core;

/**
 * Backup e restauração do site pelo painel.
 * - Exporta o banco inteiro em SQL (estrutura + dados) e as imagens enviadas.
 * - Restaura a partir do .sql ou do .zip gerado aqui (ou de um dump do phpMyAdmin).
 * - Antes de restaurar, sempre grava um backup de segurança em storage/backups.
 */
class Backup
{
    const DIR = STORAGE_PATH . '/backups';
    const IMAGE_EXT = ['webp', 'jpg', 'jpeg', 'png', 'gif', 'avif', 'svg', 'ico'];

    /** Tabelas do site (apenas as que existem no banco). */
    public static function tables()
    {
        return array_map(function ($r) { return array_values($r)[0]; }, DB::all('SHOW TABLES'));
    }

    /** Gera o SQL completo do banco. */
    public static function sql()
    {
        $pdo = DB::pdo();
        $out = "-- Backup OctorLink Tracker - " . date('Y-m-d H:i:s') . "\n";
        $out .= "SET NAMES utf8mb4;\nSET FOREIGN_KEY_CHECKS = 0;\n\n";
        foreach (self::tables() as $table) {
            $q = '`' . str_replace('`', '``', $table) . '`';
            $create = DB::one('SHOW CREATE TABLE ' . $q);
            $out .= "DROP TABLE IF EXISTS {$q};\n" . array_values($create)[1] . ";\n\n";
            $stmt = $pdo->query('SELECT * FROM ' . $q);
            $batch = [];
            $cols = [];
            while ($row = $stmt->fetch(\PDO::FETCH_ASSOC)) {
                $cols = array_keys($row);
                $vals = array_map(function ($v) use ($pdo) {
                    return $v === null ? 'NULL' : $pdo->quote((string) $v);
                }, $row);
                $batch[] = '(' . implode(',', $vals) . ')';
                if (count($batch) >= 100) {
                    $out .= self::insertLine($q, $cols, $batch);
                    $batch = [];
                }
            }
            if ($batch) {
                $out .= self::insertLine($q, $cols, $batch);
            }
            $out .= "\n";
        }
        return $out . "SET FOREIGN_KEY_CHECKS = 1;\n";
    }

    private static function insertLine($q, array $cols, array $rows)
    {
        $c = implode(',', array_map(function ($x) { return '`' . str_replace('`', '``', $x) . '`'; }, $cols));
        return "INSERT INTO {$q} ({$c}) VALUES\n" . implode(",\n", $rows) . ";\n";
    }

    /** Cria o arquivo .zip (database.sql + uploads/) e devolve o caminho. */
    public static function createZip($dir = null, $prefix = 'backup')
    {
        $dir = $dir ?: sys_get_temp_dir();
        if (!is_dir($dir)) {
            @mkdir($dir, 0750, true);
        }
        $file = rtrim($dir, '/') . '/' . $prefix . '-octorlink-tracker-' . date('Y-m-d-His') . '.zip';
        if (!class_exists('ZipArchive')) {
            $file = substr($file, 0, -4) . '.sql';
            file_put_contents($file, self::sql());
            return $file;
        }
        $zip = new \ZipArchive();
        if ($zip->open($file, \ZipArchive::CREATE | \ZipArchive::OVERWRITE) !== true) {
            throw new \RuntimeException('Não foi possível criar o arquivo de backup.');
        }
        $zip->addFromString('database.sql', self::sql());
        if (is_dir(UPLOAD_PATH)) {
            $it = new \RecursiveIteratorIterator(new \RecursiveDirectoryIterator(UPLOAD_PATH, \FilesystemIterator::SKIP_DOTS));
            foreach ($it as $img) {
                $rel = str_replace('\\', '/', substr($img->getPathname(), strlen(UPLOAD_PATH) + 1));
                if ($img->isFile() && self::safeUploadPath($rel)) {
                    $zip->addFile($img->getPathname(), 'uploads/' . $rel);
                }
            }
        }
        $zip->addFromString('LEIA-ME.txt', "Backup do site OctorLink Tracker gerado em " . date('d/m/Y H:i') . ".\n"
            . "database.sql = banco de dados completo. uploads/ = imagens enviadas pelo painel.\n"
            . "Para restaurar: Painel > Backup e atualização > Restaurar backup.\n");
        $zip->close();
        return $file;
    }

    /** Backups de segurança guardados no servidor. */
    public static function stored()
    {
        if (!is_dir(self::DIR)) {
            return [];
        }
        $out = [];
        foreach (scandir(self::DIR, SCANDIR_SORT_DESCENDING) as $f) {
            if (preg_match('/^[a-z0-9\-]+\.(zip|sql)$/', $f)) {
                $out[] = ['name' => $f, 'size' => filesize(self::DIR . '/' . $f), 'time' => filemtime(self::DIR . '/' . $f)];
            }
        }
        return $out;
    }

    /** Mantém só os 10 backups de segurança mais recentes. */
    public static function prune($keep = 10)
    {
        foreach (array_slice(self::stored(), $keep) as $f) {
            @unlink(self::DIR . '/' . $f['name']);
        }
    }

    /**
     * Restaura a partir de um arquivo .sql ou .zip.
     * Retorna [quantidade de comandos executados, quantidade de imagens restauradas].
     */
    public static function restore($path, $originalName)
    {
        $ext = strtolower(pathinfo($originalName, PATHINFO_EXTENSION));
        $images = [];
        if ($ext === 'zip') {
            if (!class_exists('ZipArchive')) {
                throw new \RuntimeException('O servidor não tem suporte a .zip. Envie o arquivo database.sql.');
            }
            $zip = new \ZipArchive();
            if ($zip->open($path) !== true) {
                throw new \RuntimeException('Arquivo .zip inválido.');
            }
            $sql = $zip->getFromName('database.sql');
            if ($sql === false) {
                $zip->close();
                throw new \RuntimeException('O .zip não contém o arquivo database.sql.');
            }
            for ($i = 0; $i < $zip->numFiles; $i++) {
                $name = $zip->getNameIndex($i);
                // Só imagens dentro de uploads/, sem caminhos relativos (..)
                if (strpos($name, 'uploads/') === 0 && self::safeUploadPath(substr($name, 8))) {
                    $images[substr($name, 8)] = $zip->getFromIndex($i);
                }
            }
            $zip->close();
        } elseif ($ext === 'sql') {
            $sql = file_get_contents($path);
        } else {
            throw new \RuntimeException('Envie um arquivo .sql ou .zip gerado pelo backup.');
        }
        if (!preg_match('/CREATE TABLE/i', (string) $sql) || !preg_match('/`?pages`?/i', (string) $sql)) {
            throw new \RuntimeException('Este arquivo não parece ser um backup deste site.');
        }
        $statements = self::split((string) $sql);
        $pdo = DB::pdo();
        $n = 0;
        foreach ($statements as $st) {
            $pdo->exec($st);
            $n++;
        }
        if (!is_dir(UPLOAD_PATH)) {
            @mkdir(UPLOAD_PATH, 0755, true);
        }
        foreach ($images as $name => $data) {
            $dir = dirname(UPLOAD_PATH . '/' . $name);
            if (!is_dir($dir)) {
                @mkdir($dir, 0755, true);
            }
            file_put_contents(UPLOAD_PATH . '/' . $name, $data);
        }
        return [$n, count($images)];
    }

    /** Caminho relativo seguro de imagem: pastas e nomes simples, extensão de imagem. */
    public static function safeUploadPath($rel)
    {
        return (bool) preg_match('~^([A-Za-z0-9][A-Za-z0-9_\-]{0,60}/){0,4}[A-Za-z0-9][A-Za-z0-9_\-\.]{0,180}$~', $rel)
            && strpos($rel, '..') === false
            && in_array(strtolower(pathinfo($rel, PATHINFO_EXTENSION)), self::IMAGE_EXT, true);
    }

    /** Divide um arquivo SQL em comandos, respeitando textos entre aspas e comentários. */
    public static function split($sql)
    {
        $out = [];
        $buf = '';
        $len = strlen($sql);
        $quote = null;
        for ($i = 0; $i < $len; $i++) {
            $c = $sql[$i];
            if ($quote !== null) {
                $buf .= $c;
                if ($c === '\\' && $quote !== '`' && $i + 1 < $len) {
                    $buf .= $sql[++$i];
                } elseif ($c === $quote) {
                    if ($i + 1 < $len && $sql[$i + 1] === $quote) {
                        $buf .= $sql[++$i];
                    } else {
                        $quote = null;
                    }
                }
                continue;
            }
            if ($c === "'" || $c === '"' || $c === '`') {
                $quote = $c;
                $buf .= $c;
                continue;
            }
            if ($c === '-' && substr($sql, $i, 3) === '-- ' || ($c === '#' && trim($buf) === '')) {
                $nl = strpos($sql, "\n", $i);
                $i = $nl === false ? $len : $nl;
                $buf .= "\n";
                continue;
            }
            if ($c === '/' && $i + 1 < $len && $sql[$i + 1] === '*') {
                $end = strpos($sql, '*/', $i + 2);
                $comment = substr($sql, $i, ($end === false ? $len : $end + 2) - $i);
                // Mantém os comentários condicionais do MySQL (/*!40101 ... */)
                if (isset($comment[2]) && $comment[2] === '!') {
                    $buf .= $comment;
                }
                $i = $end === false ? $len : $end + 1;
                continue;
            }
            if ($c === ';') {
                if (trim($buf) !== '') {
                    $out[] = trim($buf);
                }
                $buf = '';
                continue;
            }
            $buf .= $c;
        }
        if (trim($buf) !== '') {
            $out[] = trim($buf);
        }
        return $out;
    }
}
