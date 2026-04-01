<?php
declare(strict_types=1);

use App\Core\App;

define('BASE_PATH', __DIR__);

header_remove('Content-Type');
header('Content-Type: text/html; charset=utf-8');

require BASE_PATH . '/app/core/Autoloader.php';
\App\Core\Autoloader::register(BASE_PATH . '/app');

require BASE_PATH . '/app/core/helpers.php';

// Carregar autoload do Composer (para mPDF)
if (file_exists(BASE_PATH . '/vendor/autoload.php')) {
    require BASE_PATH . '/vendor/autoload.php';
}

App::run();

