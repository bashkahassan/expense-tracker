<?php

session_start();
require_once __DIR__ . '/../classes/Auth.php';
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    if (Auth::attempt($email, $password)) {
        header('Location: index.php'); //redirected to the dahsboard on success
        exit;
    }
    $error = 'Invalid email or password.';
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
    <link rel='stylesheet' href='assets/style.css'>
</head>
<body>
    <div class='auth-box'>
        <h1>Log in</h1>
        <?php if ($error): ?>
            <div class='error'><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>
        <form method='POST'>
            <input name='email' type='email' placeholder='Email' required>
            <input name='password' type='password' placeholder='Password' required>
            <button type='submit'>Log in</button>
        </form>
        <p>No account? <a href='register.php'>Register</a></p>
    </div>
</body>
</html>