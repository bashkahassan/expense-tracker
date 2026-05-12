<?php
session_start();
require_once __DIR__ . '/../classes/Auth.php';
Auth::require();
?>

<!DOCTYPE html>
<html><head><title>Dashboard</title></head>
<body>
    <h1>Welcome, <?= htmlspecialchars($_SESSION['user_name']) ?></h1>
    <p>You are logged in as user ID <?= Auth::id() ?>.</p>
    <a href='logout.php'>Log out</a>
</body>
</html