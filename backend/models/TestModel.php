<?php

declare(strict_types=1);

namespace Models;

class TestModel
{
    public function calculateScore(array $details): int
    {
        $score = 0;
        foreach ($details as $ok) {
            if ($ok === true) {
                $score++;
            }
        }
        return $score;
    }

    public function buildMessage(int $score, int $total): string
    {
        return "Вы ответили правильно на {$score} из {$total} вопросов";
    }
}
