<?php
declare(strict_types=1);

namespace Core;

use PDO;
use PDOException;

abstract class BaseActiveRecord {

public static ?PDO $pdo = null;

protected static string $tablename = '';

protected static array $dbfields = [];


public function __construct(){

    if (static::$tablename === ''){
        \RuntimeException("Таблица не указана в классе " . static::class);
    }

    self::setupConnection();

    if(empty(static::$dbfields)){
        self::getFields();
    }
}

protected static function setupConnection(): void{

    if(self::$pdo != null){
        return;
    }
    try{
        $dsn = 'mysql:host=db;dbname=lr9_db;chrset=utf8mb4';
        $user = 'root';
        $pass = 'root';
        
        self::$pdo = new PDO($dsn, $user, $pass);
        self::$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        self::$pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
    }catch (PDOException $e){
        die("Ошибка подклчения к БД: " . $e->getMessage());
    }
}

protected static function getFields(): void
    {
        try {
            $stmt = self::$pdo->query("SHOW FIELDS FROM " . static::$tablename);
            
            // Используем FETCH_NUM, чтобы гарантированно получить индексы 0, 1, 2...
            // А затем берем имя поля из первого столбца результата SHOW FIELDS
            while ($row = $stmt->fetch(PDO::FETCH_NUM)) {
                // В результате SHOW FIELDS первый столбец всегда содержит имя поля
                $fieldName = $row[0]; 
                // Второй столбец содержит тип (например, int(11), varchar(255))
                $fieldType = $row[1];
                
                static::$dbfields[$fieldName] = $fieldType;
            }
        } catch (PDOException $e) {
            die("Ошибка получения полей таблицы " . static::$tablename . ": " . $e->getMessage());
        }
    }

public static function find(int $id): ?static{

    $sql = "SELECT * FROM " . static::$tablename . "WHERE id = :id LIMIT 1";
    $stmt = self::$pdo->prepare($sql);
    $stmt = execute([':id' => $id]);
    $row = stmt->fetch();

    if(!row){
        return null;
    }

    $obj = new static();

    foreach($row as $key => $value){
        $obj->$key = $value;
    }

    return $obj;
}

public static function findAll(): array
    {
        $sql = "SELECT * FROM " . static::$tablename . " ORDER BY id DESC"; // Обычно сортируем по убыванию ID
        $stmt = self::$pdo->query($sql);
        $rows = $stmt->fetchAll();

        $objects = [];
        foreach ($rows as $row) {
            $obj = new static();
            foreach ($row as $key => $value) {
                $obj->$key = $value;
            }
            $objects[] = $obj;
        }

        return $objects;
    }

    public function save(): bool
    {
        if (isset($this->id) && !empty($this->id)) {
            return $this->update();
        } else {
            return $this->insert();
        }
    }

    protected function insert(): bool
    {
        $fields = [];
        $values = [];
        $placeholders = [];

        // Формируем списки полей и значений, исключая 'id', так как он AUTO_INCREMENT
        foreach (static::$dbfields as $field => $type) {
            if ($field === 'id') continue;

            $fields[] = $field;
            $placeholders[] = ":$field";
            
            // Привязываем значение. Если поле есть в объекте, берем его, иначе null
            $values[":$field"] = $this->$field ?? null;
        }

        $fieldsStr = implode(', ', $fields);
        $placeholdersStr = implode(', ', $placeholders);

        $sql = "INSERT INTO " . static::$tablename . " ($fieldsStr) VALUES ($placeholdersStr)";
        
        try {
            $stmt = self::$pdo->prepare($sql);
            $stmt->execute($values);
            
            // После вставки получаем последний inserted ID и присваиваем его объекту
            $this->id = (int)self::$pdo->lastInsertId();
            return true;
        } catch (PDOException $e) {
            error_log("Ошибка INSERT: " . $e->getMessage());
            return false;
        }
    }

    protected function update(): bool
    {
        $setParts = [];
        $values = [];

        foreach (static::$dbfields as $field => $type) {
            if ($field === 'id') continue;

            $setParts[] = "$field = :$field";
            $values[":$field"] = $this->$field ?? null;
        }

        $setStr = implode(', ', $setParts);
        $sql = "UPDATE " . static::$tablename . " SET $setStr WHERE id = :id";
        $values[':id'] = $this->id;

        try {
            $stmt = self::$pdo->prepare($sql);
            return $stmt->execute($values);
        } catch (PDOException $e) {
            error_log("Ошибка UPDATE: " . $e->getMessage());
            return false;
        }
    }

    public function delete(): bool
    {
        if (!isset($this->id)) {
            return false;
        }

        $sql = "DELETE FROM " . static::$tablename . " WHERE id = :id";
        try {
            $stmt = self::$pdo->prepare($sql);
            return $stmt->execute([':id' => $this->id]);
        } catch (PDOException $e) {
            error_log("Ошибка DELETE: " . $e->getMessage());
            return false;
        }
    }

}