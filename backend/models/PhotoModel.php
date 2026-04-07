<?php

declare(strict_types=1);

namespace Models;

class PhotoModel
{
    public const PHOTOS = [
        ['file' => 'test1.jpg', 'title' => 'Фото 1'],
        ['file' => 'test2.jpg', 'title' => 'Фото 2'],
        ['file' => 'test3.jpg', 'title' => 'Фото 3'],
        ['file' => 'test4.jpg', 'title' => 'Фото 4'],
        ['file' => 'test5.jpg', 'title' => 'Фото 5'],
        ['file' => 'test6.jpg', 'title' => 'Фото 6'],
        ['file' => 'test7.jpg', 'title' => 'Фото 7'],
        ['file' => 'test8.jpg', 'title' => 'Фото 8'],
        ['file' => 'test9.jpg', 'title' => 'Фото 9'],
        ['file' => 'test10.jpg', 'title' => 'Фото 10'],
        ['file' => 'test11.jpg', 'title' => 'Фото 11'],
        ['file' => 'test12.jpg', 'title' => 'Фото 12'],
        ['file' => 'test13.jpg', 'title' => 'Фото 13'],
        ['file' => 'test14.jpg', 'title' => 'Фото 14'],
        ['file' => 'test15.jpg', 'title' => 'Фото 15'],
    ];

    public function getAll(string $basePath = '/assets/images/Album/'): array
    {
        $photos = [];
        foreach (self::PHOTOS as $photo) {
            $photos[] = [
                'src' => $basePath . $photo['file'],
                'title' => $photo['title'],
                'file' => $photo['file'],
            ];
        }
        return $photos;
    }

    public function getByIndex(int $index, string $basePath = '/assets/images/Album/'): ?array
    {
        if (!isset(self::PHOTOS[$index])) {
            return null;
        }
        $photo = self::PHOTOS[$index];
        return [
            'src' => $basePath . $photo['file'],
            'title' => $photo['title'],
            'file' => $photo['file'],
        ];
    }

    public function getCount(): int
    {
        return count(self::PHOTOS);
    }
}
