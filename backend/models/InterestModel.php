<?php

declare(strict_types=1);

namespace Models;

class InterestModel
{
    public const CATEGORIES = [
        [
            'id' => 'hobby',
            'title' => 'Мое хобби',
            'description' => 'Программирование - это не только моя будущая профессия, но и настоящее увлечение. В свободное время люблю:',
            'interests' => [
                ['name' => 'Разработка pet-проектов', 'description' => 'Разрабатывать pet-проекты на JavaScript и Python'],
                ['name' => 'Изучение нового', 'description' => 'Изучать новые фреймворки и библиотеки'],
                ['name' => 'Чтение документации', 'description' => 'Читать техническую литературу и документацию'],
            ],
        ],
        [
            'id' => 'books',
            'title' => 'Любимые книги',
            'description' => 'В литературе предпочитаю научную фантастику и техническую литературу:',
            'interests' => [
                ['name' => 'Грокаем алгоритмы', 'description' => 'Адитья Бхаргава'],
                ['name' => 'Чистый код', 'description' => 'Роберт Мартин'],
                ['name' => 'Пикник на обочине', 'description' => 'Братья Стругацкие'],
                ['name' => 'Похоже, я доигрался', 'description' => 'Николай Новиков'],
            ],
        ],
        [
            'id' => 'music',
            'title' => 'Любимая музыка',
            'description' => 'Музыкальные предпочтения довольно разнообразны:',
            'interests' => [
                ['name' => 'Рок', 'description' => 'Three Days Grace, Linkin Park, Twenty One Pilots'],
                ['name' => 'Металл', 'description' => 'Bring Me The Horizon, Five Finger Death Punch, Disturbed'],
                ['name' => 'Эпическая оркестровая', 'description' => 'Two Steps From Hell, Audiomachine, Really Slow Motion'],
            ],
        ],
        [
            'id' => 'games',
            'title' => 'Любимые игры',
            'description' => 'Из игровых вселенных особенно выделяю:',
            'interests' => [
                ['name' => 'The Witcher 3: Wild Hunt', 'description' => 'за глубину сюжета'],
                ['name' => 'Cyberpunk 2077', 'description' => 'за геймдизайн и юмор'],
                ['name' => 'Baldur\'s Gate 3', 'description' => 'за сюжет и геймплей'],
                ['name' => 'Sekiro: Shadow Die Twice', 'description' => 'для релаксации'],
                ['name' => 'Hollow Knight', 'description' => 'за визуальную составляющую'],
            ],
        ],
        [
            'id' => 'sports',
            'title' => 'Спорт и активность',
            'description' => 'Стараюсь поддерживать физическую форму:',
            'interests' => [
                ['name' => 'Занятия в зале', 'description' => '2 раза в неделю'],
                ['name' => 'Плавание', 'description' => 'в летний период'],
                ['name' => 'Пешие походы', 'description' => 'в горы Крыма'],
            ],
        ],
    ];

    public function getAllCategories(): array
    {
        return self::CATEGORIES;
    }

    public function getCategoryById(string $id): ?array
    {
        foreach (self::CATEGORIES as $category) {
            if ($category['id'] === $id) {
                return $category;
            }
        }
        return null;
    }

    public function getCategoryIds(): array
    {
        $ids = [];
        foreach (self::CATEGORIES as $category) {
            $ids[] = $category['id'];
        }
        return $ids;
    }

    public function getCategoryCount(): int
    {
        return count(self::CATEGORIES);
    }

    public function getTotalInterestsCount(): int
    {
        $count = 0;
        foreach (self::CATEGORIES as $category) {
            $count += count($category['interests']);
        }
        return $count;
    }
}
