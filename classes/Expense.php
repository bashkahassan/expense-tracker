<?php
require_once __DIR__ . '/Database.php';

class Expense {
    // public static function allForUser($userId) {
    //     $pdo = Database::getConnection();
    //     $stmt = $pdo->prepare(
    //         'SELECT * FROM expenses WHERE user_id = ? ORDER BY expense_date DESC, id DESC'
    //     );
    //     $stmt->execute([$userId]);
    //     return $stmt->fetchAll();
    // }

       // Get all expenses for ONE user (with category name joined in)
    public static function forUser($userId) {
        $pdo = Database::getConnection();
        $sql = 'SELECT e.*, c.name AS category_name
                FROM expenses e
                JOIN categories c ON c.id = e.category_id
                WHERE e.user_id = ?
                ORDER BY e.spent_on DESC, e.id DESC';
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$userId]);
        return $stmt->fetchAll();
    }

    public static function findForUser($id, $userId) {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare(
            'SELECT * FROM expenses WHERE id = ? AND user_id = ?'
        );
        $stmt->execute([$id, $userId]);
        return $stmt->fetch();
    }

    public static function updateForUser($id, $userId, $data) {
        $pdo = Database::getConnection();
        $sql = 'UPDATE expenses
                SET category_id = ?, title = ?, amount = ?, spent_on = ?, notes = ?
                WHERE id = ? AND user_id = ?';
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            $data['category_id'],
            $data['title'],
            $data['amount'],
            $data['spent_on'],
            $data['notes'] ?? null,
            $id,
            $userId,
        ]);
        return $stmt->rowCount() > 0;
    }

    public static function deleteForUser($id, $userId) {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare(
            'DELETE FROM expenses WHERE id = ? AND user_id = ?'
        );
        $stmt->execute([$id, $userId]);
        return $stmt->rowCount() > 0;
    }

    public static function create($userId, $data) {
        $pdo = Database::getConnection();
        $sql = 'INSERT INTO expenses
                (user_id, category_id, title, amount, spent_on, notes)
                VALUES (?, ?, ?, ?, ?, ?)';
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            $userId,
            $data['category_id'],
            $data['title'],
            $data['amount'],
            $data['spent_on'],
            $data['notes'] ?? null,
        ]);
        return $pdo->lastInsertId();
    }
    // total liftime expenditure 
    public static function totalForUser($userId) {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare(
            'SELECT COALESCE(SUM(amount), 0) FROM expenses WHERE user_id = ?'
        );
        $stmt->execute([$userId]);
        return (float) $stmt->fetchColumn();
    }

}   