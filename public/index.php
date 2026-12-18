<?php
/**
 * OctorLink Tracker - controlador frontal.
 * Todas as URLs passam por aqui (ver .htaccess). A lógica fica em app/Core/Kernel.php.
 */
require dirname(__DIR__) . '/app/bootstrap.php';

\App\Core\Kernel::run();
