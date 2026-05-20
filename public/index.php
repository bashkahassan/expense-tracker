<?php
session_start();
require_once __DIR__ . '/../classes/Auth.php';
require_once __DIR__ . '/../classes/Expense.php';
require_once __DIR__ . '/../classes/Category.php';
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

    <!-- Filters above the table -->
    <div class='filters'>
        <select id='filter-category'>
            <option value=''>All categories</option>
            <?php foreach (Category::all() as $c): ?>
                <option value='<?= htmlspecialchars($c['name']) ?>'>
                    <?= htmlspecialchars($c['name']) ?>
                </option>
            <?php endforeach; ?>
        </select>
        <input id='filter-from' type='date' title='From (optional)'>
        <input id='filter-to' type='date' title='To (optional)'>
        <span>Showing: <strong id='live-total'>KES 0.00</strong></span>
    </div>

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
                <tr  class='expense-row'
                data-category='<?= htmlspecialchars($e['category_name']) ?>'
                data-spent-on='<?= $e['spent_on'] ?>'
                data-amount='<?= $e['amount'] ?>'
                >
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