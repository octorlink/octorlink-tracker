<?php
/**
 * Aplica as atualizações pendentes do banco de dados.
 * Uso: php bin/migrate.php
 */
if (PHP_SAPI !== 'cli') { http_response_code(403); exit; }
require dirname(__DIR__) . '/app/bootstrap.php';
$done = App\Core\Migrator::run();
echo $done ? "Aplicadas: " . implode(', ', $done) . "\n" : "Banco já está atualizado.\n";
