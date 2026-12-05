<?php

declare(strict_types=1);

$env = static function (string $name, string $default): string {
    $value = $_ENV[$name] ?? $_SERVER[$name] ?? getenv($name);

    return ($value === false || $value === null || $value === '') ? $default : (string) $value;
};

return [
    'class' => yii\\db\\Connection::class,
    'dsn' => sprintf(
        'mysql:host=%s;port=%s;dbname=%s',
        $env('DB_HOST', '127.0.0.1'),
        $env('DB_PORT', '3306'),
        $env('DB_NAME', 'buena_fe')
    ),
    'username' => $env('DB_USER', 'buena_fe'),
    'password' => $env('DB_PASSWORD', ''),
    'charset' => $env('DB_CHARSET', 'utf8mb4'),
    'attributes' => [
        PDO::ATTR_EMULATE_PREPARES => false,
        PDO::ATTR_STRINGIFY_FETCHES => false,
    ],
];
