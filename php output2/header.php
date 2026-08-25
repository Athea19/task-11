<?php
if (!isset($pageTitle)) {
    $pageTitle = "My Website";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title><?= htmlspecialchars($pageTitle) ?></title>

    <link rel="stylesheet" href="style.css">
</head>

<body>

<header>
    <div class="navbar">

        <a href="index.php" class="logo">
            MyWebsite
        </a>

        <nav>
            <a href="index.php">Home</a>
            <a href="register.php">Register</a>
            <a href="login.php">Login</a>
            <a href="forgot-password.php">Forgot Password</a>
        </nav>

    </div>
</header>

<main>
