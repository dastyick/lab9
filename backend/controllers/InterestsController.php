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

        $this->json([
            'success' => true,
            'data' => $model->getAllData(),
        ], 200);
    }
}