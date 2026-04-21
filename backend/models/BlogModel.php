<?php
declare(strict_types=1);

namespace Models;

use Core\BaseActiveRecord;

class BlogModel extends BaseActiveRecord
{
    // Указываем имя таблицы в БД
    protected static string $tablename = 'blogs';

    // Описываем свойства (они должны совпадать с колонками в таблице)
    public int $id = 0;
    public string $title = '';
    public string $message = '';
    public string $author = '';
    public ?string $img_path = null;
    public string $created_at = '';
}