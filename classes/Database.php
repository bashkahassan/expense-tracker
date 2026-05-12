<?php

class Database {

    private static $pdo = null;
    
    public static function getConnection() {
        if (self::$pdo === null) {
            $config = require __DIR__ . '/../config/database.php';
            $dsn = 
            "mysql:host={$config['host']};dbname={$config['name']};charset=utf8mb4";
            self::$pdo = new PDO($dsn, $config['user'], $config['pass'], [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            ]);
        }
        return self::$pdo;
    }

}