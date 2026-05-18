<?php
session_start();
require_once __DIR__ . '/../classes/Auth.php';
require_once __DIR__ . '/../classes/Category.php';
require_once __DIR__ . '/../classes/Expense.php';
Auth::require();

$id = (int) ($_GET['id'] ?? $_POST['id'] ?? 0);
$expense = Expense::findForUser($id, Auth::id()); //id=7
if (!$expense) {
    header('Location: index.php');
    exit;
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $amount = (float) ($_POST['amount'] ?? 0);
    $categoryId = (int) ($_POST['category_id'] ?? 0);
    $spentOn = $_POST['spent_on'] ?? '';
    if ($title && $amount > 0 && $categoryId && $spentOn) {
        Expense::updateForUser($id, Auth::id(), [
            'category_id' => $categoryId,
            'title' => $title,
            'amount' => $amount,
            'spent_on' => $spentOn,
            'notes' => trim($_POST['notes'] ?? '') ?: null,
        ]);
        header('Location: index.php');
        exit;
    }
    $error = 'Please fill all required fields with valid values.';
    $expense = array_merge($expense, [
        'title' => $title,
        'amount' => $amount,
        'category_id' => $categoryId,
        'spent_on' => $spentOn,
        'notes' => trim($_POST['notes'] ?? ''),
    ]);
}

$categories = Category::all();
$spentOn = $expense['spent_on'];
if (strlen($spentOn) > 10) {
    $spentOn = date('Y-m-d', strtotime($spentOn));
}
?>

<!DOCTYPE html>
<html>

<head>
    <title>Edit Expense</title>
    <link rel='stylesheet' href='assets/style.css'>
</head>

<body>
    <nav><a href='index.php'>Back to list</a> | <a href='logout.php'>Log out</a></nav>
    <h1>Edit expense</h1>
    <?php if ($error): ?>
        <div class='error'><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>
    <form id='expense-form' method='POST'>
        <input type='hidden' name='id' value='<?= (int) $expense['id'] ?>'>
        <input name='title' placeholder='What was it?' required
            value='<?= htmlspecialchars($expense['title']) ?>'>
        <input name='amount' type='number' step='0.01' placeholder='Amount (KES)' required
            value='<?= htmlspecialchars((string) $expense['amount']) ?>'>
        <select name='category_id' required>
            <option value=''>Choose a category</option>
            <?php foreach ($categories as $c): ?>
                <option value='<?= $c['id'] ?>'
                    <?= (int) $c['id'] === (int) $expense['category_id'] ? 'selected' : '' ?>>
                    <?= htmlspecialchars($c['name']) ?>
                </option>
            <?php endforeach; ?>
        </select>
        <input name='spent_on' type='date' required value='<?= htmlspecialchars($spentOn) ?>'>
        <textarea name='notes' placeholder='Notes (optional)'><?= htmlspecialchars($expense['notes'] ?? '') ?></textarea>
        <button type='submit'>Save changes</button>
    </form>
</body>

</html>
