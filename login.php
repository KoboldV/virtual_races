<?php
session_start();
require_once 'config.php';
require_once 'UserManager.php';

$um = new UserManager($conn);
$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';
    

    
    $users = $um->read();
    foreach ($users as $u) {
        if ($u['email'] === $email && $u['password'] === $password) {
            $_SESSION['user_id'] = $u['id'];
            $_SESSION['username'] = $u['username'];
            
            $_SESSION['is_admin'] = $u['is_admin']; 

           
            if ($u['is_admin'] == 1) {
                header("Location: admin.php"); 
            } else {
                header("Location: index.php"); 
            }
            exit;
        }
    }
    $message = "Incorrect email or password.";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-5">
    <h2 class="mb-4">Login</h2>

    <?php if ($message): ?>
        <div class="alert alert-danger"><?= $message ?></div>
    <?php endif; ?>

    <form method="POST">
        <div class="mb-3">
            <label for="email" class="form-label">Email</label>
            <input type="email" class="form-control" name="email" required>
        </div>
        <div class="mb-3">
            <label for="password" class="form-label">Password</label>
            <input type="password" class="form-control" name="password" required>
        </div>
        <button type="submit" class="btn btn-primary">Login</button>
    </form>

    <p class="mt-3">Don't have an account? <a href="register.php">Register here</a></p>
</div>
</body>
</html>