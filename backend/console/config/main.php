<?php

declare(strict_types=1);

return [
    'id' => 'buena-fe-console',
    'basePath' => dirname(__DIR__),
    'vendorPath' => dirname(__DIR__, 2) . '/vendor',
    'runtimePath' => dirname(__DIR__, 2) . '/runtime',
    'components' => [
        'db' => require dirname(__DIR__, 2) . '/api/config/db.php',
    ],
    'controllerNamespace' => 'app\\commands',
];
