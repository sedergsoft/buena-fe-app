<?php

declare(strict_types=1);

return [
    'id' => 'buena-fe-api',
    'basePath' => dirname(__DIR__),
    'vendorPath' => dirname(__DIR__, 2) . '/vendor',
    'runtimePath' => dirname(__DIR__, 2) . '/runtime',
    'components' => [
        'request' => [
            'cookieValidationKey' => $_ENV['COOKIE_VALIDATION_KEY']
                ?? $_SERVER['COOKIE_VALIDATION_KEY']
                ?? getenv('COOKIE_VALIDATION_KEY')
                ?: 'local-only-change-this-key',
            'parsers' => [
                'application/json' => yii\\web\\JsonParser::class,
            ],
        ],
        'response' => [
            'format' => yii\\web\\Response::FORMAT_JSON,
            'charset' => 'UTF-8',
        ],
        'user' => [
            'identityClass' => yii\\web\\User::class,
            'enableSession' => false,
            'loginUrl' => null,
        ],
        'errorHandler' => [
            'errorAction' => null,
        ],
        'urlManager' => [
            'enablePrettyUrl' => true,
            'showScriptName' => false,
            'enableStrictParsing' => true,
            'rules' => [
                'GET v1/health' => 'v1/health/index',
                [
                    'class' => yii\\rest\\UrlRule::class,
                    'controller' => [
                        'v1/artists',
                        'v1/albums',
                        'v1/tracks',
                        'v1/news',
                        'v1/events',
                    ],
                    'pluralize' => false,
                ],
            ],
        ],
        'db' => require __DIR__ . '/db.php',
    ],
    'params' => [],
];
