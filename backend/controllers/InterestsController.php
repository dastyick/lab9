<?php

declare(strict_types=1);

namespace Controllers;

use Core\Controller;
use Models\InterestModel;

class InterestsController extends Controller
{

    public function categories(): void
    {
        $model = new InterestModel();
        $categories = $model->getAllCategories();

        $this->json([
            'success' => true,
            'categories' => $categories,
            'count' => count($categories),
        ], 200);
    }
}
