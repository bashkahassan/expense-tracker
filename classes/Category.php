<?php
require_once __DIR__ . '/Database.php';

class Category {

    public static function all() {
        $pdo = Database::getConnection();
        return $pdo->query('SELECT * FROM categories ORDER BY name')->fetchAll();
    }
    
}