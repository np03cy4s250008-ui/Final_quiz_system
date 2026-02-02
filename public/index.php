<?php require_once '../includes/functions.php'; ?>
<?php require_once '../includes/header.php'; ?>

<div class="card" style="text-align: center; padding: 50px;">
    <h1>Welcome to TAKE YOUR QUIZ</h1>
    <p style="margin: 20px 0; font-size: 1.2rem;">
        The best platform to test your knowledge. <br>
        Join as a student to take quizzes or login as admin to manage them.
    </p>

    <div style="margin-top: 30px;">
        <?php if (isset($_SESSION['user_id'])): ?>
            <?php if ($_SESSION['role'] === 'admin'): ?>
                <a href="admin_dashboard.php" class="btn">Go to Admin Dashboard</a>
            <?php else: ?>
                <a href="student_dashboard.php" class="btn">Go to Student Dashboard</a>
            <?php endif; ?>
        <?php else: ?>
            <a href="login.php" class="btn">Login</a>
            <a href="student_signup.php" class="btn btn-secondary">Student Signup</a>
        <?php endif; ?>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>
