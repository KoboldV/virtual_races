<?php
require_once 'config.php';
require_once 'UserManager.php';
$um = new UserManager($conn);

$message = "";
if(isset($_POST['register'])) {
    $data = [
        'username' => $_POST['username'],
        'email' => $_POST['email'],
        'password' => $_POST['password']
    ];

    if($um->create($data)){
        $message = "Registration successful!";
    } else {
        $message = "Error registering user.";
    }
}
?>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<div class="container mt-5">
    <h3>Register User</h3>
    <?php if($message) echo "<div class='alert alert-info'>$message</div>"; ?>
    <form method="post" class="row g-3">
        <div class="col-md-4">
            <input type="text" class="form-control" name="username" placeholder="Username" required>
        </div>
        <div class="col-md-4">
            <input type="email" class="form-control" name="email" placeholder="Email" required>
        </div>
        <div class="col-md-4">
            <input type="password" class="form-control" name="password" placeholder="Password" required>
        </div>
        <div class="col-12">
            <button type="submit" name="register" class="btn btn-primary">Register</button>
        </div>
    </form>
</div>

<div class="mt-3 text-center">
    <p>Already have an account? 
        <a href="login.php">Log in</a>
    </p>
</div>