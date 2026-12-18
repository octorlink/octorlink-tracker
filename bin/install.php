<?php
/**
 * Instalação pela linha de comando (alternativa ao /instalar).
 * Uso: php bin/install.php "Seu Nome" email@exemplo.com "SenhaForte123"
 */
if (PHP_SAPI !== 'cli') { exit("Somente linha de comando.\n"); }
require dirname(__DIR__) . '/app/bootstrap.php';
if ($argc < 4) { exit("Uso: php bin/install.php \"Nome\" email senha\n"); }
if ($msg = App\Core\Auth::validatePassword($argv[3])) { exit($msg . "\n"); }
App\Controllers\InstallController::install($argv[1], mb_strtolower($argv[2]), $argv[3]);
echo "Instalação concluída. Acesse /admin/login\n";
