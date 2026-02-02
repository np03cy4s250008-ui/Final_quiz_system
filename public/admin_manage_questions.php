<?php
require_once '../config/db.php';
require_once '../includes/functions.php';
require_once '../includes/auth.php';

require_role('admin');

if (!isset($_GET['quiz_id'])) {
    redirect('admin_manage_quizzes.php');
}

$quiz_id = (int)$_GET['quiz_id'];
$stmt = $pdo->prepare("SELECT * FROM quizzes WHERE id = ?");
$stmt->execute([$quiz_id]);
$quiz = $stmt->fetch();
if (!$quiz) redirect('admin_manage_quizzes.php', "Quiz not found.", "error");

// Handle Delete
if (isset($_GET['delete'])) {
    $qid = (int)$_GET['delete'];
    $stmt = $pdo->prepare("DELETE FROM questions WHERE id = ? AND quiz_id = ?");
    $stmt->execute([$qid, $quiz_id]);
    redirect("admin_manage_questions.php?quiz_id=$quiz_id", "Question deleted.");
}

// Handle Add
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $q_text = clean_input($_POST['question_text']);
    $opt_a = clean_input($_POST['option_a']);
    $opt_b = clean_input($_POST['option_b']);
    $opt_c = clean_input($_POST['option_c']);
    $opt_d = clean_input($_POST['option_d']);
    $correct = $_POST['correct_option'];

    $stmt = $pdo->prepare("INSERT INTO questions (quiz_id, question_text, option_a, option_b, option_c, option_d, correct_option) VALUES (?, ?, ?, ?, ?, ?, ?)");
    $stmt->execute([$quiz_id, $q_text, $opt_a, $opt_b, $opt_c, $opt_d, $correct]);
    redirect("admin_manage_questions.php?quiz_id=$quiz_id", "Question added successfully.");
}

// Fetch Questions
$stmt = $pdo->prepare("SELECT * FROM questions WHERE quiz_id = ? ORDER BY id ASC");
$stmt->execute([$quiz_id]);
$questions = $stmt->fetchAll();
?>
<?php require_once '../includes/header.php'; ?>

<div style="display:flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
    <h1>Manage Questions: <?php echo safe_html($quiz['title']); ?></h1>
    <a href="admin_manage_quizzes.php" class="btn btn-secondary">Back to Quizzes</a>
</div>

<div class="card">
    <h3>Add New Question</h3>
    <form method="POST" action="">
        <div class="form-group">
            <label>Question Text</label>
            <textarea name="question_text" rows="2" required></textarea>
        </div>
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px;">
            <div class="form-group">
                <label>Option A</label>
                <input type="text" name="option_a" required>
            </div>
            <div class="form-group">
                <label>Option B</label>
                <input type="text" name="option_b" required>
            </div>
            <div class="form-group">
                <label>Option C</label>
                <input type="text" name="option_c" required>
            </div>
            <div class="form-group">
                <label>Option D</label>
                <input type="text" name="option_d" required>
            </div>
        </div>
        <div class="form-group">
            <label>Correct Option</label>
            <select name="correct_option" required>
                <option value="A">Option A</option>
                <option value="B">Option B</option>
                <option value="C">Option C</option>
                <option value="D">Option D</option>
            </select>
        </div>
        <button type="submit" class="btn">Add Question</button>
    </form>
</div>

<div class="card">
    <h3>Existing Questions</h3>
    <?php if (count($questions) > 0): ?>
    <table>
        <thead>
            <tr>
                <th style="width: 50%;">Question</th>
                <th>Options</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($questions as $q): ?>
            <tr>
                <td><?php echo safe_html($q['question_text']); ?></td>
                <td>
                    <!-- Requirement: DO NOT display correct answer column/value explicitly in listing? 
                         "In admin question listing pages, DO NOT display the correct answer column (hide it from UI)"
                         I will just show options.
                    -->
                    A: <?php echo safe_html($q['option_a']); ?><br>
                    B: <?php echo safe_html($q['option_b']); ?><br>
                    C: <?php echo safe_html($q['option_c']); ?><br>
                    D: <?php echo safe_html($q['option_d']); ?>
                </td>
                <td>
                    <a href="?quiz_id=<?php echo $quiz_id; ?>&delete=<?php echo $q['id']; ?>" class="btn btn-small btn-danger" onclick="return confirm('Delete this question?');">Delete</a>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    <?php else: ?>
        <p>No questions added yet.</p>
    <?php endif; ?>
</div>

<?php require_once '../includes/footer.php'; ?>
