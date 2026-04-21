<?php
declare(strict_types=1);

namespace Controllers;

use Core\Controller;
use Models\TableModel;

class TableController extends Controller
{
    public function content(): void
    {
        $model = new TableModel();
        
        $this->json([
            'success' => true,
            'headers' => $model->getHeaders(),
            'rows' => $model->getRows(),
        ], 200);
    }
}