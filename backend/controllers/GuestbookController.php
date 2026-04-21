<?php
declare(strict_types=1);

namespace Controllers;

use Core\Controller;

class GuestbookController extends Controller
{
    // Имя файла, где храним сообщения
    private string $filename = 'messages.inc';

    /**
     * GET /backend/guestbook
     * Читает файл и отдает список сообщений
     */
    public function index(): void
    {
        $messages = [];

        // Проверяем, существует ли файл
        if (file_exists($this->filename)) {
            // Читаем файл в массив строк
            // file() возвращает массив, где каждый элемент — это строка из файла
            $lines = file($this->filename, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);

            foreach ($lines as $line) {
                // Разбиваем строку по разделителю ';'
                // Ожидаемый формат: Дата;ФИО;Email;Текст
                $parts = explode(';', $line);

                // Если частей ровно 4, значит строка корректна
                if (count($parts) === 4) {
                    $messages[] = [
                        'date' => $parts[0],
                        'fio'  => $parts[1],
                        'email'=> $parts[2],
                        'text' => $parts[3]
                    ];
                }
            }
        }

        // Отдаем JSON. array_reverse, чтобы новые были сверху (так как пишем в конец файла)
        $this->json(array_reverse($messages), 200);
    }

    /**
     * POST /backend/guestbook
     * Сохраняет новое сообщение в файл
     */
    public function store(): void
    {
        $this->requireMethod('POST');
        $data = $this->getJsonInput();

        // Простая валидация
        if (empty($data['fio']) || empty($data['email']) || empty($data['text'])) {
            $this->validationError(['message' => 'Заполните все поля']);
        }

        // Формируем строку для записи
        $date = date('d.m.Y H:i:s');
        // Важно: экранируем точку с запятой в тексте, если она там вдруг есть, 
        // чтобы не сломать структуру файла при чтении. 
        // Но для простой лабы можно оставить как есть.
        $line = "{$date};{$data['fio']};{$data['email']};{$data['text']}\n";

        // Открываем файл на дозапись ('a')
        // @ подавляет предупреждения, если файл нельзя открыть (права доступа и т.д.)
        $handle = @fopen($this->filename, 'a');

        if ($handle) {
            // Записываем строку
            fwrite($handle, $line);
            
            // Обязательно закрываем файл
            fclose($handle);
            
            $this->json(['success' => true, 'message' => 'Сообщение сохранено'], 201);
        } else {
            $this->json(['success' => false, 'message' => 'Ошибка при открытии файла для записи'], 500);
        }
    }

     public function upload(): void
    {
        $this->requireMethod('POST');

        // Проверяем, был ли передан файл в поле 'messages' (как в HTML форме)
        if (!isset($_FILES['messages'])) {
            $this->validationError(['message' => 'Файл не выбран']);
        }

        $file = $_FILES['messages'];

        // Проверяем, нет ли ошибок загрузки
        if ($file['error'] !== UPLOAD_ERR_OK) {
            $this->json([
                'success' => false, 
                'message' => 'Ошибка загрузки файла: ' . $file['error']
            ], 500);
            return;
        }

        // Путь, куда сохранить файл (в ту же папку, где лежит контроллер или backend)
        // $this->filename у нас уже определен как 'messages.inc'
        $destination = $this->filename;

        // Перемещаем файл из временной папки PHP в нашу папку
        if (move_uploaded_file($file['tmp_name'], $destination)) {
            $this->json([
                'success' => true, 
                'message' => 'Файл успешно загружен и заменен!'
            ], 200);
        } else {
            $this->json([
                'success' => false, 
                'message' => 'Не удалось переместить файл. Проверьте права доступа.'
            ], 500);
        }
    }
}