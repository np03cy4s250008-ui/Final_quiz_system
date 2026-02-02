<?php
require_once '../config/db.php';
require_once '../includes/functions.php';
require_once '../includes/auth.php';

require_role('student');

// Fetch Active Quizzes ordered by Difficulty
$stmt = $pdo->query("
    SELECT * FROM quizzes 
    WHERE is_active = 1
    ORDER BY 
    CASE difficulty 
        WHEN 'Easy' THEN 1 
        WHEN 'Medium' THEN 2 
        WHEN 'Hard' THEN 3 
        ELSE 4 
    END ASC
");
$quizzes = $stmt->fetchAll();
?>
<?php require_once '../includes/header.php'; ?>

<h1>Student Dashboard</h1>
<p>Welcome, <?php echo safe_html($_SESSION['username']); ?>! Here are the available quizzes for you.</p>

<div class="card">
    <h3>Available Quizzes</h3>
    <?php if (count($quizzes) > 0): ?>
    <table>
        <thead>
            <tr>
                <th>Quiz Title</th>
                <th>Category</th>
                <th>Difficulty</th>
                <th>Duration</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($quizzes as $quiz): ?>
            <tr>
                <td><?php echo safe_html($quiz['title']); ?></td>
                <td><?php echo safe_html($quiz['category']); ?></td>
                <td><span class="badge badge-<?php echo $quiz['difficulty']; ?>"><?php echo $quiz['difficulty']; ?></span></td>
                <td><?php echo $quiz['duration_minutes']; ?> mins</td>
                <td>
                    <a href="take_quiz.php?id=<?php echo $quiz['id']; ?>" class="btn btn-small">Start Quiz</a>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    <?php else: ?>
        <p>No active quizzes available at the moment.</p>
    <?php endif; ?>
</div>

<?php require_once '../includes/footer.php'; ?>
