<?php

declare(strict_types=1);

namespace Controllers;

use Core\Controller;
use Models\PhotoModel;

class AlbumController extends Controller
{
    public function photos(): void
    {
        $model = new PhotoModel();
        $photos = $model->getAll();

        $this->json([
            'success' => true,
            'photos' => $photos,
            'count' => count($photos),
        ], 200);
    }
}
