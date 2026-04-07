<?php

declare(strict_types=1);

namespace Models;

class ContactModel
{
    public function save(array $data): array
    {
        $time = date('c'); // ISO 8601

        return [
            'name'  => (string)($data['name'] ?? ''),
            'email' => (string)($data['email'] ?? ''),
            'time'  => $time,
        ];
    }
}
