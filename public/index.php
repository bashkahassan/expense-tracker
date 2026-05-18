<?php
session_start();
require_once __DIR__ . '/../classes/Auth.php';
require_once __DIR__ . '/../classes/Expense.php';
Auth::require();
$expenses = Expense::forUser(Auth::id());
$total = Expense::totalForUser(Auth::id());
?>

<!DOCTYPE html>
<html>
<head><title>My Expenses</title>
    <link rel='stylesheet' href='assets/style.css'>
</head>
<body>
    <nav>
        <span>Hi, <?= htmlspecialchars($_SESSION['user_name']) ?></span>
        <a href='add.php'>+ Add expense</a>
        <a href='logout.php'>Log out</a>
    </nav>
    <h1>My expenses</h1>
    <p class='total'>Total spent: <strong>KES <?= number_format($total, 2) ?></strong></p>

    <table>
        <thead>
            <tr>
                <th>Date</th>
                <th>Title</th>
                <th>Category</th>
                <th>Amount</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($expenses as $e): ?>
                <tr>
                    <td><?= $e['spent_on'] ?></td>
                    <td><?= htmlspecialchars($e['title']) ?></td>
                    <td><?= htmlspecialchars($e['category_name']) ?></td>
                    <td>KES <?= number_format($e['amount'], 2) ?></td>
                    <td>
                        <a href='edit.php?id=<?= $e['id'] ?>'>Edit</a>
                        <button class='btn-delete' data-id='<?= $e['id'] ?>'>Delete</button>
                    </td>
                </tr>
            <?php endforeach; ?>
            <?php if (empty($expenses)): ?>
                <tr><td colspan='4'>No expenses yet. <a href='add.php'>Add your first one</a>.</td></tr>
            <?php endif; ?>
        </tbody>
    </table>

    <script src="assets/app.js" defer></script>
</body>
</html