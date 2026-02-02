<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Take Your Quiz</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>

<nav class="navbar">
    <div class="container navbar-content">
        <a href="index.php" class="navbar-brand">TAKE YOUR QUIZ</a>
        <div class="navbar-links">
            <?php if (isset($_SESSION['user_id'])): ?>
                <?php if ($_SESSION['role'] === 'admin'): ?>
                    <a href="admin_dashboard.php">Dashboard</a>
                    <a href="admin_manage_quizzes.php">Quizzes</a>
                <?php else: ?>
                    <a href="student_dashboard.php">Dashboard</a>
                    <a href="results.php">My Results</a>
                <?php endif; ?>
                <a href="logout.php" class="btn-logout">Logout</a>
            <?php else: ?>
                <a href="login.php">Login</a>
                <a href="student_signup.php">Signup</a>
            <?php endif; ?>
        </div>
    </div>
</nav>

<main class="container">
    <?php 
    if (function_exists('flash_message')) {
        flash_message();
    }
    ?>
