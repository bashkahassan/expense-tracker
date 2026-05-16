<?php

session_start();
require_once __DIR__ . '/../classes/Auth.php';
require_once __DIR__ . '/../classes/Expense.php';
Auth::require();
$id = Expense::create(Auth::id(), [
    'category_id' => 1,  // Food
    'title' => 'Test lunch',
    'amount' => 250.00,
    'spent_on' => date('Y-m-d'),
    'notes' => 'First expense via the class',
]);
echo 'Created expense #' . $id;
echo '<br>Total spent: KES ' . Expense::totalForUser(Auth::id());