<?php
declare(strict_types=1);

namespace Controllers;

use Core\Controller;
use PDO;

class TestResultsController extends Controller
{
    /**
     * GET /backend/test-results/index
     */
    public function index(): void
    {
        try {
            $dsn = 'mysql:host=db;dbname=lr9_db;charset=utf8mb4';
            $pdo = new PDO($dsn, 'root', 'root');
            
            // Получаем последние 50 результатов, сортируем по дате
            $sql = "SELECT * FROM test_results ORDER BY created_at DESC LIMIT 50";
            $stmt = $pdo->query($sql);
            $results = $stmt->fetchAll(PDO::FETCH_ASSOC);

            $this->json([
                'success' => true,
                'results' => $results
            ], 200);

        } catch (\PDOException $e) {
            $this->json([
                'success' => false,
                'message' => 'Ошибка БД: ' . $e->getMessage()
            ], 500);
        }
    }
}