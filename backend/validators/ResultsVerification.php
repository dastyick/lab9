<?php

declare(strict_types=1);

namespace Validators;

class ResultsVerification extends CustomFormValidation
{

    protected array $correctAnswers = [];

    protected array $results = [];

    public function __construct(?array $correctAnswers = null)
    {
        parent::__construct();
        if (is_array($correctAnswers) && !empty($correctAnswers)) {
            $this->correctAnswers = $correctAnswers;
        }
    }

    public function setCorrectAnswers(array $answers): void
    {
        $this->correctAnswers = $answers;
    }

    public function getCorrectAnswers(): array
    {
        return $this->correctAnswers;
    }

    public function checkAnswer(string $field, $userAnswer): bool
    {
        if (!isset($this->correctAnswers[$field])) {
            return false;
        }

        $correctAnswer = $this->correctAnswers[$field];

        // Для текстовых ответов с проверкой по количеству слов
        if ($field === 'question3' && is_string($userAnswer)) {
            $text = trim($userAnswer);
            $words = preg_split('/\s+/', $text);
            $words = array_values(array_filter($words, static fn($w) => $w !== ''));
            $wordCount = count($words);
            return $wordCount >= $this->minWordCount;
        }

        // Для RadioButton и ComboBox (сравнение значений)
        return ((string)$userAnswer === (string)$correctAnswer);
    }

    public function checkAllAnswers(array $userAnswers): array
    {
        $this->results = [];

        foreach ($this->correctAnswers as $field => $correctAnswer) {
            $userAnswer = $userAnswers[$field] ?? null;
            $this->results[$field] = $this->checkAnswer($field, $userAnswer);
        }

        return $this->results;
    }

    public function getCorrectCount(): int
    {
        $count = 0;
        foreach ($this->results as $isCorrect) {
            if ($isCorrect === true) {
                $count++;
            }
        }
        return $count;
    }

    public function getTotalCount(): int
    {
        return count($this->correctAnswers);
    }

    public function getPercentage(): int
    {
        $total = $this->getTotalCount();
        if ($total === 0) {
            return 0;
        }
        return (int)round(($this->getCorrectCount() / $total) * 100);
    }

    public function showResults(array $userAnswers): string
    {
        // Сначала проверяем все ответы
        $this->checkAllAnswers($userAnswers);

        $correctCount = $this->getCorrectCount();
        $totalCount = $this->getTotalCount();
        $percentage = $this->getPercentage();

        $html = '<div class="test-results">';
        $html .= '<h3>Результаты теста</h3>';
        $html .= '<div class="results-summary">';
        $html .= '<p>Правильных ответов: <strong>' . $correctCount . ' из ' . $totalCount . '</strong></p>';
        $html .= '<p>Процент правильных ответов: <strong>' . $percentage . '%</strong></p>';
        $html .= '</div>';

        $html .= '<div class="results-details">';
        $html .= '<h4>Детализация по вопросам:</h4>';
        $html .= '<ul class="results-list">';

        foreach ($this->results as $field => $isCorrect) {
            $statusClass = $isCorrect ? 'correct' : 'incorrect';
            $statusText = $isCorrect ? 'Верно' : 'Неверно';
            $userAnswer = htmlspecialchars((string)($userAnswers[$field] ?? 'Нет ответа'), ENT_QUOTES, 'UTF-8');
            $correctAnswer = htmlspecialchars((string)$this->correctAnswers[$field], ENT_QUOTES, 'UTF-8');

            $html .= '<li class="result-item ' . $statusClass . '">';
            $html .= '<span class="result-status">' . $statusText . '</span>';
            $html .= '<span class="result-field">' . htmlspecialchars($field, ENT_QUOTES, 'UTF-8') . '</span>';
            $html .= '<span class="result-user-answer">Ваш ответ: ' . $userAnswer . '</span>';

            if (!$isCorrect) {
                $html .= '<span class="result-correct-answer">Правильный ответ: ' . $correctAnswer . '</span>';
            }

            $html .= '</li>';
        }

        $html .= '</ul>';
        $html .= '</div>';
        $html .= '</div>';

        return $html;
    }

    public function getResultsArray(array $userAnswers): array
    {
        $this->checkAllAnswers($userAnswers);

        return [
            'correct_count' => $this->getCorrectCount(),
            'total_count' => $this->getTotalCount(),
            'percentage' => $this->getPercentage(),
            'details' => $this->results,
            'message' => $this->buildMessage(),
        ];
    }

    protected function buildMessage(): string
    {
        $correctCount = $this->getCorrectCount();
        $totalCount = $this->getTotalCount();
        return "Вы ответили правильно на {$correctCount} из {$totalCount} вопросов";
    }

    public function getResults(): array
    {
        return $this->results;
    }

    public function Validate(array $post_array): bool
    {
        $isValid = parent::Validate($post_array);

        // Если валидация прошла успешно, проверяем ответы
        if ($isValid) {
            $this->checkAllAnswers($post_array);
        }

        return $isValid;
    }
}
