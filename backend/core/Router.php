<?php

declare(strict_types=1);

namespace Core;

class Router
{

    public function dispatch(): void
    {
        $path = $this->getPath();

        // Если путь пустой — покажем краткую справку (JSON).
        if ($path === '') {
            http_response_code(200);
            echo json_encode(
                [
                    'success' => true,
                    'message' => 'PHP API для ЛР №8 работает',
                    'endpoints' => [
                        'GET  /album/photos      — получить список фотографий',
                        'GET /table/content      — получить таблицу',
                        'GET  /interests/categories — получить список категорий интересов',
                        'POST /contact/send      — отправить контактную форму',
                        'POST /test/check        — проверить ответы на тест',
                        'GET /guestbook/index   — получение списка',
                        'POST /guestbook/store  — сохранение списка',
                        'POST /guestbook/upload — аплоудит файл message.inc',
                        'GET /testresults/index — получить содержимое таблицы результатов теста ',
                        'GET /blog/importcsv — загрузиться из файла .csv формата'
                    ],
                ],
                JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES
            );
            return;
        }

        $parts = array_values(array_filter(explode('/', $path), static fn($v) => $v !== ''));

        $controllerSegment = strtolower($parts[0] ?? '');
        $actionSegment = strtolower($parts[1] ?? '');

        if ($controllerSegment === '' || $actionSegment === '') {
            $this->notFound('Неверный формат URL. Ожидается /controller/action');
        }

        $controllerClass = 'Controllers\\' . ucfirst($controllerSegment) . 'Controller';
        $actionMethod = $actionSegment;

        if (!class_exists($controllerClass)) {
            $this->notFound('Контроллер не найден: ' . $controllerClass);
        }

        $controller = new $controllerClass();

        if (!method_exists($controller, $actionMethod)) {
            $this->notFound('Метод не найден: ' . $controllerClass . '::' . $actionMethod . '()');
        }

        // Вызов действия контроллера
        $controller->{$actionMethod}();
    }

    private function getPath(): string
    {
        $uriPath = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);
        $uriPath = is_string($uriPath) ? $uriPath : '/';

        $scriptName = str_replace('\\', '/', $_SERVER['SCRIPT_NAME'] ?? '');
        $scriptDir = rtrim(str_replace('\\', '/', dirname($scriptName)), '/');

        // Если backend лежит в подпапке (/backend), убираем этот префикс из URI.
        if ($scriptDir !== '' && $scriptDir !== '/' && strpos($uriPath, $scriptDir) === 0) {
            $uriPath = substr($uriPath, strlen($scriptDir));
        }

        return trim($uriPath, '/');
    }

    private function notFound(string $details): void
    {
        http_response_code(404);
        echo json_encode(
            [
                'success' => false,
                'message' => 'Маршрут не найден',
                'details' => $details,
            ],
            JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES
        );
        exit;
    }
}
