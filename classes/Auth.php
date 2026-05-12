<?php
require_once __DIR__ .'/Database.php';

class Auth {

    public static function attempt($email, $password) {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare('SELECT * FROM users WHERE email = ?');
        $stmt->execute([$email]);
        $user = $stmt->fetch(); //user fetched from the database
        if ($user && password_verify($password, $user['password_hash'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $user['name'];
            return true;
        }
        return false;
    }
    public static function check() {
        return isset($_SESSION['user_id']);
    }
    public static function id() {
        return $_SESSION['user_id'] ?? null;
    }
    public static function logout() {
        $_SESSION = [];
        session_destroy();
    }
    public static function require() {
        //check user in session(virtual memory)
        if (!self::check()) {
            header('Location: login.php'); //redirect to login page
            exit;
        }
    }

}