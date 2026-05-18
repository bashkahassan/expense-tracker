<?php
session_start();
header('Content-Type: application/json');

try {
    require_once __DIR__ . '/../classes/Auth.php';
    require_once __DIR__ . '/../classes/Expense.php';

    if (!Auth::check()) {
        http_response_code(401);
        echo json_encode(['success' => false, 'error' => 'Not logged in']);
        exit;
    }

    $id = (int) ($_GET['id'] ?? $_POST['id'] ?? 0);
    if ($id <= 0) {
        http_response_code(400);
        echo json_encode(['success' => false, 'error' => 'Invalid expense id']);
        exit;
    }

    $ok = Expense::deleteForUser($id, Auth::id());
    echo json_encode(['success' => $ok]);
} catch (Throwable $e) {
    http_response_code(500);
    echo json_encode(['success' => false, 'error' => 'Server error']);
}
