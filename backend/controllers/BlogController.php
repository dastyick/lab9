<?php
declare(strict_types=1);

namespace Controllers;

use Core\Controller;
use Models\BlogModel;
use PDO;

class BlogController extends Controller
{
    /**
     * GET /backend/blog/index
     */
    public function index(): void
    {
        new BlogModel();

        if (BlogModel::$pdo === null) {
            $this->json([
                'success' => false,
                'message' => 'Ошибка: Подключение к базе данных не установлено.'
            ], 500);
            return;
        }

        $perPage = 5;
        $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
        if ($page < 1) $page = 1;
        $offset = ($page - 1) * $perPage;

        try {
            $stmt = BlogModel::$pdo->query("SELECT COUNT(*) as total FROM blogs");
            $totalRows = (int)$stmt->fetch()['total'];
            $totalPages = ceil($totalRows / $perPage);

            $sql = "SELECT * FROM blogs ORDER BY created_at DESC LIMIT :limit OFFSET :offset";
            $stmt = BlogModel::$pdo->prepare($sql);
            $stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
            $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
            $stmt->execute();
            
            $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
            
            $posts = [];
            foreach ($rows as $row) {
                $post = new BlogModel();
                foreach ($row as $key => $value) {
                    $post->$key = $value;
                }
                $posts[] = $post;
            }

            $this->json([
                'success' => true,
                'posts' => $posts,
                'pagination' => [
                    'current_page' => $page,
                    'total_pages' => $totalPages,
                    'per_page' => $perPage,
                    'total_items' => $totalRows
                ]
            ], 200);

        } catch (\Exception $e) {
            $this->json([
                'success' => false,
                'message' => 'Ошибка базы данных: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * POST /backend/blog/store
     */
    public function store(): void
    {
        $this->requireMethod('POST');
        $data = $this->getJsonInput();

        if (empty($data['title']) || empty($data['message']) || empty($data['author'])) {
            $this->validationError(['message' => 'Заполните все обязательные поля']);
        }

        try {
            $blogPost = new BlogModel();
            $blogPost->title = $data['title'];
            $blogPost->message = $data['message'];
            $blogPost->author = $data['author'];
            $blogPost->created_at = date('Y-m-d H:i:s');

            if ($blogPost->save()) {
                $this->json([
                    'success' => true,
                    'message' => 'Пост успешно создан!',
                    'post' => $blogPost
                ], 201);
            } else {
                $this->json([
                    'success' => false,
                    'message' => 'Ошибка при сохранении поста'
                ], 500);
            }

        } catch (\Exception $e) {
            $this->json([
                'success' => false,
                'message' => 'Внутренняя ошибка: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * POST /backend/blog/importcsv
     * Метод для массовой загрузки из CSV файла
     */
    public function importcsv(): void
    {
        $this->requireMethod('POST');

        // Проверяем, был ли передан файл
        if (!isset($_FILES['csv_file'])) {
            $this->validationError(['message' => 'Файл не выбран']);
            return;
        }

        $file = $_FILES['csv_file'];

        // Проверяем ошибки загрузки
        if ($file['error'] !== UPLOAD_ERR_OK) {
            $this->json([
                'success' => false, 
                'message' => 'Ошибка загрузки файла: код ' . $file['error']
            ], 500);
            return;
        }

        // Открываем временный файл
        $handle = fopen($file['tmp_name'], 'r');
        
        if (!$handle) {
            $this->json(['success' => false, 'message' => 'Не удалось открыть файл'], 500);
            return;
        }

        $count = 0;
        $errors = 0;

        // Пропускаем первую строку (заголовки CSV), если они есть
        fgetcsv($handle); 

        while (($data = fgetcsv($handle, 1000, ',')) !== FALSE) {
            // Проверяем, что в строке есть данные (минимум title, message, author)
            if (count($data) >= 3) {
                try {
                    $blog = new BlogModel();
                    $blog->title = trim($data[0]);
                    $blog->message = trim($data[1]);
                    $blog->author = trim($data[2]);
                    // Если есть 4-я колонка с датой, берем её, иначе текущее время
                    $blog->created_at = !empty($data[3]) ? trim($data[3]) : date('Y-m-d H:i:s');
                    
                    $blog->save();
                    $count++;
                } catch (\Exception $e) {
                    $errors++;
                    error_log("Ошибка импорта строки: " . $e->getMessage());
                }
            }
        }
        
        fclose($handle);

        if ($count > 0) {
            $msg = "Успешно импортировано записей: $count";
            if ($errors > 0) {
                $msg .= ". Ошибок: $errors";
            }
            $this->json(['success' => true, 'message' => $msg], 200);
        } else {
            $this->json(['success' => false, 'message' => 'Не удалось импортировать ни одной записи. Проверьте формат CSV.'], 400);
        }
    }
}