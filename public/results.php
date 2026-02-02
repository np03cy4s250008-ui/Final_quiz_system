<?php
require_once '../config/db.php';
require_once '../includes/functions.php';
require_once '../includes/auth.php';

require_role('student');

$user_id = $_SESSION['user_id'];

// Fetch User Attempts
$stmt = $pdo->prepare("
    SELECT a.*, q.title, q.difficulty 
    FROM attempts a 
    JOIN quizzes q ON a.quiz_id = q.id 
    WHERE a.user_id = ? 
    ORDER BY a.submitted_at DESC
");
$stmt->execute([$user_id]);
$attempts = $stmt->fetchAll();
?>
<?php require_once '../includes/header.php'; ?>

<h1>My Quiz Results</h1>

<div class="card">
    <?php if (count($attempts) > 0): ?>
    <table>
        <thead>
            <tr>
                <th>Quiz Title</th>
                <th>Difficulty</th>
                <th>Score</th>
                <th>Date Taken</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($attempts as $attempt): ?>
            <tr style="<?php echo ($attempt == $attempts[0] && isset($_GET['latest'])) ? 'background-color: #e8f8f5;' : ''; ?>">
                <td><?php echo safe_html($attempt['title']); ?></td>
                <td><span class="badge badge-<?php echo $attempt['difficulty']; ?>"><?php echo $attempt['difficulty']; ?></span></td>
                <td>
                    <b><?php echo $attempt['score']; ?></b> / <?php echo $attempt['total']; ?>
                    (<?php echo ($attempt['total'] > 0) ? round(($attempt['score']/$attempt['total'])*100) : 0; ?>%)
                </td>
                <td><?php echo date('M d, Y H:i', strtotime($attempt['submitted_at'])); ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    <?php else: ?>
        <p>You haven't taken any quizzes yet. <a href="student_dashboard.php">Go take one!</a></p>
    <?php endif; ?>
</div>

<?php require_once '../includes/footer.php'; ?>
