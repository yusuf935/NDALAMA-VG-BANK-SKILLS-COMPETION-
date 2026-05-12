<?php
session_start();
require "config/db.php";

$error = "";
$success = "";

if (isset($_SESSION['user_id'])) {
    header("Location: " . $base . "treasure/dashboard.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $phone = trim($_POST['phone']);
    $password = trim($_POST['password']);

    $check = $conn->prepare("SELECT id, phone, password FROM users WHERE phone = ?");
    $check->bind_param('s', $phone);
    $check->execute();
    $check->store_result();
    $check->bind_result($id, $db_phone, $hashed_pass);

    if ($check->num_rows > 0) {
        $check->fetch();

        if (password_verify($password, $hashed_pass)) {
            $_SESSION['user_id'] = $id;
            header("Location: " . $base . "treasure/dashboard.php");
            exit();
        } else {
            $error = "Invalid Phone or password.";
        }
    } else {
        $error = "Wrong Credentials provided";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link rel="stylesheet" href="<?= base ?>/assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="<?= base ?>/assets/css/style.css">
    <style>
        .logo{ width: 10rem; }
        .login-page{
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .login{
            max-width: 500px;
            width: 460px;
            background: blue;
            padding: 50px;
            border-radius: 6px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-direction: column;
            gap: 10px;
        }
        .login form{
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
        }
        .login form .btn{
            border: 1px solid #fff;
            width: 6rem;
            color: #fff;
        }
        .login form .btn:hover{
            background: #fff;
            color: #000;
        }
        .login input{ width: 20rem; }
    </style>
</head>
<body class="login-page">
    <div class="login">
        <img src="<?= base ?>/assets/img/ndalama_vbank_logo.png" class="logo rounded" alt="Logo">
        <form action="login.php" method="post">
            <input type="text" name="phone" class="form-control mt-3" placeholder="Phone" required>
            <input type="password" name="password" class="form-control mt-3" placeholder="Password" required>
            <button type="submit" class="btn mt-3">Login</button>
        </form>
        <a href="<?= base ?>" class="text-light">Go Back Home</a>
                <?php if (!empty($error)): ?>
            <div class="alert alert-danger mt-3"><?= $error ?></div>
        <?php endif; ?>

        <?php if (!empty($success)): ?>
            <div class="alert alert-success mt-3"><?= $success ?></div>
        <?php endif; ?>
