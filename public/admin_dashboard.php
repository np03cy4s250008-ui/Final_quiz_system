<?php
require_once '../config/db.php';
require_once '../includes/functions.php';
require_once '../includes/auth.php';

require_role('admin');

// Fetch Stats
$stmt = $pdo->query("SELECT COUNT(*) FROM quizzes");
$total_quizzes = $stmt->fetchColumn();

$stmt = $pdo->query("SELECT COUNT(*) FROM questions");
$total_questions = $stmt->fetchColumn();

$stmt = $pdo->query("SELECT COUNT(*) FROM users WHERE role = 'student'");
$total_students = $stmt->fetchColumn();

// Fetch Recent Attempts
$stmt = $pdo->query("
    SELECT a.*, u.username, q.title as quiz_title 
    FROM attempts a 
    JOIN users u ON a.user_id = u.id 
    JOIN quizzes q ON a.quiz_id = q.id 
    ORDER BY a.submitted_at DESC 
    LIMIT 10
");
$recent_attempts = $stmt->fetchAll();
?>
<?php require_once '../includes/header.php'; ?>

<h1>Admin Dashboard</h1>

<div style="display: flex; gap: 20px; flex-wrap: wrap;">
    <div class="card" style="flex: 1;">
        <h3>Total Quizzes</h3>
        <p style="font-size: 2rem; font-weight: bold;"><?php echo $total_quizzes; ?></p>
        <a href="admin_manage_quizzes.php" class="btn btn-small">Manage Quizzes</a>
    </div>
    <div class="card" style="flex: 1;">
        <h3>Total Questions</h3>
        <p style="font-size: 2rem; font-weight: bold;"><?php echo $total_questions; ?></p>
    </div>
    <div class="card" style="flex: 1;">
        <h3>Total Students</h3>
        <p style="font-size: 2rem; font-weight: bold;"><?php echo $total_students; ?></p>
    </div>
</div>

<div class="card">
    <h2>Recent Student Attempts</h2>
    <?php if (count($recent_attempts) > 0): ?>
    <table>
        <thead>
            <tr>
                <th>Student</th>
                <th>Quiz</th>
                <th>Score</th>
                <th>Date</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($recent_attempts as $attempt): ?>
            <tr>
                <td><?php echo safe_html($attempt['username']); ?></td>
                <td><?php echo safe_html($attempt['quiz_title']); ?></td>
                <td>
                    <span class="badge <?php echo ($attempt['score'] == $attempt['total']) ? 'badge-Easy' : 'badge-Hard'; ?>">
                        <?php echo $attempt['score'] . ' / ' . $attempt['total']; ?>
                    </span>
                </td>
                <td><?php echo date('M d, Y H:i', strtotime($attempt['submitted_at'])); ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    <?php else: ?>
        <p>No attempts yet.</p>
    <?php endif; ?>
</div>

<?php require_once '../includes/footer.php'; ?>
