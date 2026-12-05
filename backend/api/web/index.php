<?php

declare(strict_types=1);

use Dotenv\Dotenv;
use yii\web\Application;

$root = dirname(__DIR__, 2);

if (is_file($root . '/.env')) {
    require $root . '/vendor/autoload.php';
    Dotenv::createImmutable($root)->safeLoad();
} else {
    require $root . '/vendor/autoload.php';
}

defined('YII_DEBUG') or define('YII_DEBUG', filter_var(getenv('APP_DEBUG') ?: 'false', FILTER_VALIDATE_BOOLEAN));
defined('YII_ENV') or define('YII_ENV', getenv('APP_ENV') ?: 'prod');

require $root . '/vendor/yiisoft/yii2/Yii.php';

$config = require dirname(__DIR__) . '/config/web.php';
(new Application($config))->run();
