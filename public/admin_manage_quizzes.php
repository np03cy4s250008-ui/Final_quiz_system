<?php
require_once '../config/db.php';
require_once '../includes/functions.php';
require_once '../includes/auth.php';

require_role('admin');

// Handle Deletion
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $stmt = $pdo->prepare("DELETE FROM quizzes WHERE id = ?");
    $stmt->execute([$id]);
    redirect('admin_manage_quizzes.php', "Quiz deleted successfully.");
}

// Handle Add/Edit
$edit_mode = false;
$quiz_data = ['title' => '', 'category' => '', 'difficulty' => 'Easy', 'duration_minutes' => 10, 'is_active' => 1];

if (isset($_GET['edit'])) {
    $edit_mode = true;
    $id = (int)$_GET['edit'];
    $stmt = $pdo->prepare("SELECT * FROM quizzes WHERE id = ?");
    $stmt->execute([$id]);
    $quiz_data = $stmt->fetch();
    if (!$quiz_data) redirect('admin_manage_quizzes.php', "Quiz not found.", "error");
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = clean_input($_POST['title']);
    $category = clean_input($_POST['category']);
    $difficulty = clean_input($_POST['difficulty']);
    $duration = (int)$_POST['duration_minutes'];
    $is_active = isset($_POST['is_active']) ? 1 : 0;

    if ($edit_mode) {
        $stmt = $pdo->prepare("UPDATE quizzes SET title=?, category=?, difficulty=?, duration_minutes=?, is_active=? WHERE id=?");
        $stmt->execute([$title, $category, $difficulty, $duration, $is_active, $_GET['edit']]);
        redirect('admin_manage_quizzes.php', "Quiz updated successfully.");
    } else {
        $stmt = $pdo->prepare("INSERT INTO quizzes (title, category, difficulty, duration_minutes, is_active) VALUES (?, ?, ?, ?, ?)");
        $stmt->execute([$title, $category, $difficulty, $duration, $is_active]);
        redirect('admin_manage_quizzes.php', "Quiz created successfully.");
    }
}

// Fetch All Quizzes with Difficulty Order logic in SQL? 
// ENUM sorting can be tricky, let's just sort by ID or simple field. 
// Requirement: "Quiz list ordering must always show: Easy → Medium → Hard"
// MySQL ENUMs are sorted by index (1-Easy, 2-Medium, 3-Hard) because of how we defined them? 
// No, explicit CASE is safer.
$stmt = $pdo->query("
    SELECT * FROM quizzes 
    ORDER BY 
    CASE difficulty 
        WHEN 'Easy' THEN 1 
        WHEN 'Medium' THEN 2 
        WHEN 'Hard' THEN 3 
        ELSE 4 
    END
");
$quizzes = $stmt->fetchAll();
?>
<?php require_once '../includes/header.php'; ?>

<h1>Manage Quizzes</h1>

<div class="card">
    <h3><?php echo $edit_mode ? 'Edit Quiz' : 'Create New Quiz'; ?></h3>
    <form method="POST" action="">
        <div class="form-group">
            <label>Title</label>
            <input type="text" name="title" value="<?php echo safe_html($quiz_data['title']); ?>" required>
        </div>
        <div style="display:flex; gap: 15px;">
            <div class="form-group" style="flex:1;">
                <label>Category</label>
                <input type="text" name="category" value="<?php echo safe_html($quiz_data['category']); ?>" required>
            </div>
            <div class="form-group" style="flex:1;">
                <label>Difficulty</label>
                <select name="difficulty">
                    <option value="Easy" <?php if($quiz_data['difficulty'] == 'Easy') echo 'selected'; ?>>Easy</option>
                    <option value="Medium" <?php if($quiz_data['difficulty'] == 'Medium') echo 'selected'; ?>>Medium</option>
                    <option value="Hard" <?php if($quiz_data['difficulty'] == 'Hard') echo 'selected'; ?>>Hard</option>
                </select>
            </div>
            <div class="form-group" style="flex:1;">
                <label>Duration (Minutes)</label>
                <input type="number" name="duration_minutes" value="<?php echo $quiz_data['duration_minutes']; ?>" required min="1">
            </div>
        </div>
        <div class="form-group">
            <label><input type="checkbox" name="is_active" <?php if($quiz_data['is_active']) echo 'checked'; ?>> Active?</label>
        </div>
        <button type="submit" class="btn"><?php echo $edit_mode ? 'Update Quiz' : 'Create Quiz'; ?></button>
        <?php if ($edit_mode): ?>
            <a href="admin_manage_quizzes.php" class="btn btn-secondary">Cancel</a>
        <?php endif; ?>
    </form>
</div>

<div class="card">
    <h3>All Quizzes</h3>
    <table>
        <thead>
            <tr>
                <th>Title</th>
                <th>Category</th>
                <th>Difficulty</th>
                <th>Duration</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($quizzes as $quiz): ?>
            <tr>
                <td><?php echo safe_html($quiz['title']); ?></td>
                <td><?php echo safe_html($quiz['category']); ?></td>
                <td><span class="badge badge-<?php echo $quiz['difficulty']; ?>"><?php echo $quiz['difficulty']; ?></span></td>
                <td><?php echo $quiz['duration_minutes']; ?>m</td>
                <td>
                    <?php echo $quiz['is_active'] ? '<span style="color:green;">Active</span>' : '<span style="color:red;">Inactive</span>'; ?>
                </td>
                <td>
                    <a href="admin_manage_questions.php?quiz_id=<?php echo $quiz['id']; ?>" class="btn btn-small" style="background:#8e44ad;">Questions</a>
                    <a href="?edit=<?php echo $quiz['id']; ?>" class="btn btn-small btn-secondary">Edit</a>
                    <a href="?delete=<?php echo $quiz['id']; ?>" class="btn btn-small btn-danger" onclick="return confirm('Are you sure? This deletes all questions and attempts too.');">Delete</a>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php require_once '../includes/footer.php'; ?>
