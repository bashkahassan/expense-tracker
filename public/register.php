<?php

session_start();

require_once __DIR__ . '/../classes/Database.php';
$error ='';

if($_SERVER['REQUEST_METHOD'] === 'POST'){

    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    if (!$name || !$email || strlen($password) < 6) {
        $error = 'Name, email, and 6+ char password required.';
    } else {
        try {
            //code...
            $pdo = Database::getConnection();
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare(
                'INSERT INTO users (name, email, password_hash) VALUES (?, ?, ?)'
            );
            $stmt->execute([$name, $email, $hash]);
            header('Location: login.php');
            exit;
        } catch (\PDOException $e) {
            // SQLSTATE 23000 = integrity constraint (e.g. duplicate email)
            if ($e->getCode() === '23000') {
                $error = 'That email is already registered. Try signing in or use a different email.';
            } else {
                $error = 'Registration could not be completed. Please try again in a moment. If the problem persists please contact the administrator';
            }
        }
        
    }
}

?>

<!DOCTYPE html>
<html>
<head>
    <title>Register</title>
    <link rel='stylesheet' href='assets/style.css'>
</head>
<body>
    <div class='auth-box'>
        <h1>Register</h1>
        <?php if ($error): ?>
            <div class='error'><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>
        <form method='POST'>
            <input name='name' type='text' placeholder='Full Name' required>
            <input name='email' type='email' placeholder='Email' required>
            <input name='password' type='password' placeholder='Password' required>
            <button type='submit'>Register </button>
        </form>
        <p>No account? <a href='register.php'>Register</a></p>
    </div>
</body>
</html>
