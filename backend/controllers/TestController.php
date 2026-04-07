<?php

declare(strict_types=1);

namespace Controllers;

use Core\Controller;
use Models\TestModel;
use Validators\CustomFormValidation;

class TestController extends Controller
{
    /**
     * POST /backend/test/check
     */
    public function check(): void
    {
        $this->requireMethod('POST');

        $data = $this->getJsonInput();

        // Определяем режим: lab (q1,q2,q3) или front (question1,question2,question3)
        $labMode = isset($data['q1']) || isset($data['q2']) || isset($data['q3']);
        $frontMode = isset($data['question1']) || isset($data['question2']) || isset($data['question3']);

        // Маппинг полей фронта на поля лабы
        if (!$labMode && $frontMode) {
            $data['q1'] = $data['question1'] ?? '';
            $data['q2'] = $data['question2'] ?? '';
            $data['q3'] = $data['question3'] ?? '';
        }

        // Правильные ответы для labMode (по ТЗ)
        $correctAnswers = [
            'q1' => '4',
            'q2' => 'PHP',
            'q3' => 'MVC',
        ];

        // Для frontMode используем другие правильные ответы
        if (!$labMode && $frontMode) {
            $correctAnswers = [
                'q1' => 'a',  // Что измеряется в Омах - Электрическое сопротивление
                'q2' => 'transistor',  // Усиление сигнала - Транзистор
                'q3' => '__text__',  // Текстовый ответ - проверяем по количеству слов
            ];
        }

        // Валидация через CustomFormValidation
        $validator = new CustomFormValidation();
        $validator->SetRule('q1', 'required');
        $validator->SetRule('q2', 'required');
        $validator->SetRule('q3', 'required');

        $isValid = $validator->Validate($data);
        $errors = $validator->getErrors();

        // Дополнительная проверка для текстового ответа (вопрос 3)
        if (!$labMode && $frontMode && empty($errors)) {
            $text = trim((string)($data['q3'] ?? ''));
            $words = preg_split('/\s+/', $text);
            $words = array_values(array_filter($words, static fn($w) => $w !== ''));
            $wordCount = count($words);

            if ($wordCount < 35) {
                $errors['q3'] = "Ответ должен содержать не менее 35 слов (сейчас: {$wordCount})";
                $isValid = false;
            }
        }

        if (!$isValid) {
            $this->validationError($errors);
        }

        // Проверка ответов
        $results = $this->checkAnswers($data, $correctAnswers);
        $score = count(array_filter($results, fn($r) => $r === true));
        $total = count($correctAnswers);

        $this->json(
            [
                'success' => true,
                'score' => $score,
                'total' => $total,
                'message' => "Вы ответили правильно на {$score} из {$total} вопросов",
                'details' => $results,
                'percentage' => (int)round(($score / $total) * 100),
            ],
            200
        );
    }

    /**
     * Проверить ответы пользователя.
     */
    private function checkAnswers(array $data, array $correctAnswers): array
    {
        $results = [];

        foreach ($correctAnswers as $field => $correctAnswer) {
            $userAnswer = $data[$field] ?? null;

            // Для текстовых ответов с проверкой по количеству слов
            if ($correctAnswer === '__text__') {
                $text = trim((string)$userAnswer);
                $words = preg_split('/\s+/', $text);
                $words = array_values(array_filter($words, static fn($w) => $w !== ''));
                $results[$field] = count($words) >= 35;
            } else {
                // Для RadioButton и ComboBox
                $results[$field] = ((string)$userAnswer === (string)$correctAnswer);
            }
        }

        return $results;
    }
}
