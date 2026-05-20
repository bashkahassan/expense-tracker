<?php
session_start();
require_once __DIR__ . '/../classes/Auth.php';
require_once __DIR__ . '/../classes/Expense.php';
require_once __DIR__ . '/../classes/Category.php';
Auth::require();


$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Basic server-side validation (full version comes Friday)
    $title = trim($_POST['title'] ?? '');
    $amount = (float) ($_POST['amount'] ?? 0);
    $categoryId = (int) ($_POST['category_id'] ?? 0);
    $spentOn = $_POST['spent_on'] ?? '';

    $today = date('Y-m-d');
    //validations
    $errors = [];
    if (strlen($title) < 2) $errors[] = 'Title too short.';
    if ($amount <= 0)       $errors[] = 'Amount must be positive.';
    if (!$categoryId)       $errors[] = 'Pick a category.';
    if (!$spentOn)          $errors[] = 'Date required.';
    if ($spentOn > $today)  $errors[] = 'Date cannot be in the future.';
   

    if (empty($errors)) {
        Expense::create(Auth::id(), [
            'category_id' => $categoryId,
            'title' => $title,
            'amount' => $amount,
            'spent_on' => $spentOn,
            'notes' => $_POST['notes'] ?? null,
        ]);
        header('Location: index.php');
        exit;
    }
    $error = implode(' ', $errors);
    // $error = 'Please fill all required fields with valid values.';
}
$categories = Category::all();
?>


<!DOCTYPE html>
<html>

<head>
    <title>Add Expense</title>
    <link rel='stylesheet' href='assets/style.css'>
</head>

<body>
    <nav><a href='index.php'>Back to list</a> | <a href='logout.php'>Log out</a></nav>
    <h1>Add expense</h1>
    <?php if ($error): ?>
        <div class='error'><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>
    <form id='expense-form' method='POST'>
        <input name='title' placeholder='What was it?' required>
        <input name='amount' type='number' step='0.01' placeholder='Amount (KES)'
            required>
        <select name='category_id' required>
            <option value=''>Choose a category</option>
            <?php foreach ($categories as $c): ?>
                <option value='<?= $c['id'] ?>'><?= htmlspecialchars($c['name'])?></option>
            <?php endforeach; ?>
        </select>
        <input name='spent_on' type='date' value='<?= date('Y-m-d') ?>' required>
        <textarea name='notes' placeholder='Notes (optional)'></textarea>
        <button type='submit'>Save expense</button>
    </form>

    <script src="assets/app.js" defer></script>
</body>

</html>