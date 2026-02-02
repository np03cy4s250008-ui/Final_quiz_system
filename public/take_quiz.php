<?php
require_once '../config/db.php';
require_once '../includes/functions.php';
require_once '../includes/auth.php';

require_role('student');

if (!isset($_GET['id'])) {
    redirect('student_dashboard.php');
}

$quiz_id = (int)$_GET['id'];

// Fetch Quiz
$stmt = $pdo->prepare("SELECT * FROM quizzes WHERE id = ? AND is_active = 1");
$stmt->execute([$quiz_id]);
$quiz = $stmt->fetch();

if (!$quiz) {
    redirect('student_dashboard.php', "Quiz not found or inactive.", "error");
}

// Check if already taken?
// Requirement: "Prevent accidental double-submission (basic protection: check if already submitted for that attempt)"
// The requirements didn't explicitly restrict retakes ("Save each attempt in DB"), so multiple attempts are allowed, 
// but we should prevent re-submitting the *same* attempt session. 
// For simplicity, we just let them take it.

// Fetch Questions
$stmt = $pdo->prepare("SELECT * FROM questions WHERE quiz_id = ? ORDER BY id ASC");
$stmt->execute([$quiz_id]);
$questions = $stmt->fetchAll();

if (count($questions) == 0) {
    redirect('student_dashboard.php', "This quiz has no questions yet.", "error");
}
?>
<?php require_once '../includes/header.php'; ?>

<div style="display: flex; justify-content: space-between; align-items: center;">
    <h1><?php echo safe_html($quiz['title']); ?></h1>
    <div class="timer">
        Time Left: <span id="quiz-timer" data-minutes="<?php echo $quiz['duration_minutes']; ?>">--:--</span>
    </div>
</div>

<div class="quiz-meta">
    Category: <?php echo safe_html($quiz['category']); ?> | 
    Difficulty: <?php echo safe_html($quiz['difficulty']); ?> | 
    Questions: <?php echo count($questions); ?>
</div>

<form method="POST" action="submit_quiz.php" id="quiz-form">
    <input type="hidden" name="quiz_id" value="<?php echo $quiz_id; ?>">
    
    <?php foreach ($questions as $index => $q): ?>
    <div class="question-block">
        <p><strong><?php echo ($index + 1) . ". " . safe_html($q['question_text']); ?></strong></p>
        
        <div class="options-group">
            <label>
                <input type="radio" name="q_<?php echo $q['id']; ?>" value="A"> 
                <?php echo safe_html($q['option_a']); ?>
            </label>
            <label>
                <input type="radio" name="q_<?php echo $q['id']; ?>" value="B"> 
                <?php echo safe_html($q['option_b']); ?>
            </label>
            <label>
                <input type="radio" name="q_<?php echo $q['id']; ?>" value="C"> 
                <?php echo safe_html($q['option_c']); ?>
            </label>
            <label>
                <input type="radio" name="q_<?php echo $q['id']; ?>" value="D"> 
                <?php echo safe_html($q['option_d']); ?>
            </label>
        </div>
    </div>
    <?php endforeach; ?>

    <button type="submit" class="btn" onclick="return confirm('Are you sure you want to submit?');">Submit Quiz</button>
</form>

<?php require_once '../includes/footer.php'; ?>
