<?php

declare(strict_types=1);

$allowedOrigin = '*';

header('Access-Control-Allow-Origin: ' . $allowedOrigin);
header('Access-Control-Allow-Methods: GET, POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, Authorization');
header('Access-Control-Max-Age: 86400');
header('Content-Type: application/json; charset=utf-8');


if (($_SERVER['REQUEST_METHOD'] ?? '') === 'OPTIONS') {
    // 204 = No Content — типичный ответ на preflight.
    http_response_code(204);
    exit;
}

spl_autoload_register(function (string $class): void {
    // Карта пространств имён -> папок
    $map = [
        'Core\\'        => __DIR__ . DIRECTORY_SEPARATOR . 'core' . DIRECTORY_SEPARATOR,
        'Controllers\\' => __DIR__ . DIRECTORY_SEPARATOR . 'controllers' . DIRECTORY_SEPARATOR,
        'Models\\'      => __DIR__ . DIRECTORY_SEPARATOR . 'models' . DIRECTORY_SEPARATOR,
        'Validators\\'  => __DIR__ . DIRECTORY_SEPARATOR . 'validators' . DIRECTORY_SEPARATOR,
    ];

    foreach ($map as $prefix => $baseDir) {
        if (strncmp($class, $prefix, strlen($prefix)) !== 0) {
            continue;
        }

        $relative = substr($class, strlen($prefix));
        $file = $baseDir . str_replace('\\', DIRECTORY_SEPARATOR, $relative) . '.php';

        if (is_file($file)) {
            require_once $file;
        }

        return;
    }
});


try {
    $router = new Core\Router();
    $router->dispatch();
} catch (Throwable $e) {
    // Любая непредвиденная ошибка — 500 и JSON.
    http_response_code(500);
    echo json_encode(
        [
            'success' => false,
            'message' => 'Внутренняя ошибка сервера',

            'debug' => [
                'error' => $e->getMessage(),
            ],
        ],
        JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES
    );
}
