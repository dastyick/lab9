<?php

declare(strict_types=1);

namespace Core;

abstract class Controller
{

    protected function getJsonInput(): array
    {
        $raw = file_get_contents('php://input');
        if ($raw === false || trim($raw) === '') {
            return [];
        }

        $data = json_decode($raw, true);
        return is_array($data) ? $data : [];
    }

    protected function json(array $payload, int $statusCode = 200): void
    {
        http_response_code($statusCode);
        echo json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        exit;
    }

    protected function validationError(array $errors): void
    {
        $this->json(['errors' => $errors], 422);
    }

    protected function requireMethod(string $method): void
    {
        $current = strtoupper($_SERVER['REQUEST_METHOD'] ?? 'GET');
        if ($current !== strtoupper($method)) {
            $this->json(
                [
                    'success' => false,
                    'message' => 'Метод не разрешён',
                    'allowed' => strtoupper($method),
                ],
                405
            );
        }
    }
}
