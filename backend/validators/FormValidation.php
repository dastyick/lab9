<?php

declare(strict_types=1);

namespace Validators;

class FormValidation
{

    protected array $Rules = [];

    protected array $Errors = [];

    public function isNotEmpty($data): ?string
    {
        if ($data === null) {
            return 'Значение не должно быть пустым';
        }

        if (is_string($data)) {
            if (trim($data) === '') {
                return 'Значение не должно быть пустым';
            }
            return null;
        }

        if (is_array($data)) {
            if (empty($data)) {
                return 'Значение не должно быть пустым';
            }
            return null;
        }

        return null;
    }

    public function isInteger($data): ?string
    {
        if ($data === null || $data === '') {
            return 'Значение должно быть целым числом';
        }

        if (is_string($data)) {
            if (!preg_match('/^-?\d+$/', $data)) {
                return 'Значение должно быть целым числом';
            }
            return null;
        }

        if (is_int($data)) {
            return null;
        }

        if (is_float($data)) {
            if ($data !== floor($data)) {
                return 'Значение должно быть целым числом';
            }
            return null;
        }

        return 'Значение должно быть целым числом';
    }

    public function isLess($data, int $value): ?string
    {
        $error = $this->isInteger($data);
        if ($error !== null) {
            return $error;
        }

        $intValue = (int)$data;
        if ($intValue < $value) {
            return "Значение должно быть не меньше {$value}";
        }

        return null;
    }

    public function isGreater($data, int $value): ?string
    {
        $error = $this->isInteger($data);
        if ($error !== null) {
            return $error;
        }

        $intValue = (int)$data;
        if ($intValue > $value) {
            return "Значение должно быть не больше {$value}";
        }

        return null;
    }

    public function isEmail($data): ?string
    {
        if ($data === null || $data === '') {
            return 'Значение должно быть корректным email-адресом';
        }

        if (!is_string($data)) {
            return 'Значение должно быть корректным email-адресом';
        }

        if (filter_var($data, FILTER_VALIDATE_EMAIL) === false) {
            return 'Значение должно быть корректным email-адресом';
        }

        return null;
    }

    public function SetRule(string $field_name, string $validator_name, $params = null): void
    {
        if (!isset($this->Rules[$field_name])) {
            $this->Rules[$field_name] = [];
        }

        $rule = [
            'validator' => $validator_name,
            'params' => $params,
        ];

        $this->Rules[$field_name][] = $rule;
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

    public function ShowErrors(): string
    {
        if (empty($this->Errors)) {
            return '';
        }

        $html = '<div class="validation-errors">';
        $html .= '<ul class="error-list">';

        foreach ($this->Errors as $field => $errors) {
            foreach ($errors as $error) {
                $html .= '<li class="error-item">';
                $html .= '<strong>' . htmlspecialchars($field, ENT_QUOTES, 'UTF-8') . ':</strong> ';
                $html .= htmlspecialchars($error, ENT_QUOTES, 'UTF-8');
                $html .= '</li>';
            }
        }

        $html .= '</ul>';
        $html .= '</div>';

        return $html;
    }

    public function getErrors(): array
    {
        return $this->Errors;
    }

    public function getRules(): array
    {
        return $this->Rules;
    }

    public function clear(): void
    {
        $this->Rules = [];
        $this->Errors = [];
    }
}
