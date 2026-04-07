<?php

declare(strict_types=1);

namespace Controllers;

use Core\Controller;
use Models\ContactModel;
use Validators\FormValidation;

class ContactController extends Controller
{
    public function send(): void
    {
        $this->requireMethod('POST');

        $data = $this->getJsonInput();

        if (!isset($data['name']) && isset($data['fullname'])) {
            $data['name'] = $data['fullname'];
        }

        $validator = new FormValidation();
        $validator->SetRule('name', 'required');
        $validator->SetRule('email', 'required');
        $validator->SetRule('email', 'email');
        $validator->SetRule('message', 'required');

        $ok = $validator->Validate($data);
        $errors = $validator->getErrors();

        if (isset($data['fullname'])) {
            $words = preg_split('/\s+/', trim((string)$data['fullname']));
            $words = array_values(array_filter($words, static fn($w) => $w !== ''));
            if (count($words) !== 3) {
                $errors['fullname'] = 'ФИО должно содержать 3 слова';
                $ok = false;
            }
        }

        if (isset($data['phone'])) {
            $phone = (string)$data['phone'];
            if ($phone !== '' && !preg_match('/^\+[37]\d{9,11}$/', $phone)) {
                $errors['phone'] = 'Неверный формат телефона';
                $ok = false;
            }
        }

        if (!$ok) {
            $this->validationError($errors);
        }

        $model = new ContactModel();
        $saved = $model->save($data);

        $this->json(
            [
                'success' => true,
                'message' => 'Сообщение отправлено',
                'data' => $saved,
            ],
            200
        );
    }
}
