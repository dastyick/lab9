<?php

declare(strict_types=1);

namespace Validators;

class CustomFormValidation extends FormValidation
{

    protected int $minWordCount = 35;

    public function isFullname($data): ?string
    {
        $error = $this->isNotEmpty($data);
        if ($error !== null) {
            return $error;
        }

        $words = preg_split('/\s+/', trim((string)$data));
        $words = array_values(array_filter($words, static fn($w) => $w !== ''));

        if (count($words) !== 3) {
            return 'ФИО должно содержать 3 слова (Фамилия Имя Отчество)';
        }

        return null;
    }

    public function isTextWithMinWords($data, int $minWords = null): ?string
    {
        $error = $this->isNotEmpty($data);
        if ($error !== null) {
            return $error;
        }

        $minWords = $minWords ?? $this->minWordCount;
        $text = trim((string)$data);
        $words = preg_split('/\s+/', $text);
        $words = array_values(array_filter($words, static fn($w) => $w !== ''));
        $wordCount = count($words);

        if ($wordCount < $minWords) {
            return "Ответ должен содержать не менее {$minWords} слов (сейчас: {$wordCount})";
        }

        return null;
    }

    public function isOneOf($data, array $allowedValues): ?string
    {
        $error = $this->isNotEmpty($data);
        if ($error !== null) {
            return $error;
        }

        if (!in_array($data, $allowedValues, true)) {
            return 'Выбрано недопустимое значение';
        }

        return null;
    }

    public function SetRule(string $field_name, string $validator_name, $params = null): void
    {
        parent::SetRule($field_name, $validator_name, $params);
    }

    public function ValidateTestForm(array $data): bool
    {
        // Добавляем правил для стандартных полей теста
        $this->SetRule('fullname', 'fullname');
        $this->SetRule('question1', 'required');
        $this->SetRule('question2', 'required');
        $this->SetRule('question3', 'text_with_min_words', $this->minWordCount);

        return $this->Validate($data);
    }

    public function Validate(array $post_array): bool
    {
        $this->Errors = [];

        foreach ($this->Rules as $field_name => $rules) {
            $value = $post_array[$field_name] ?? null;

            foreach ($rules as $rule) {
                $validator = $rule['validator'];
                $params = $rule['params'];
                $error = null;

                switch ($validator) {
                    case 'required':
                    case 'not_empty':
                        $error = $this->isNotEmpty($value);
                        break;

                    case 'integer':
                        $error = $this->isInteger($value);
                        break;

                    case 'min':
                        $error = $this->isLess($value, (int)$params);
                        break;

                    case 'max':
                        $error = $this->isGreater($value, (int)$params);
                        break;

                    case 'email':
                        $error = $this->isEmail($value);
                        break;

                    // Специализированные валидаторы для теста
                    case 'fullname':
                        $error = $this->isFullname($value);
                        break;

                    case 'text_with_min_words':
                        $error = $this->isTextWithMinWords($value, (int)$params);
                        break;

                    case 'one_of':
                        $error = $this->isOneOf($value, $params);
                        break;
                }

                if ($error !== null) {
                    if (!isset($this->Errors[$field_name])) {
                        $this->Errors[$field_name] = [];
                    }
                    $this->Errors[$field_name][] = $error;
                }
            }
        }

        return empty($this->Errors);
    }

    public function setMinWordCount(int $count): void
    {
        $this->minWordCount = $count;
    }

    public function getMinWordCount(): int
    {
        return $this->minWordCount;
    }
}
