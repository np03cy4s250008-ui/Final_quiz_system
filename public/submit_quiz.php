<?php
require_once '../config/db.php';
require_once '../includes/functions.php';
require_once '../includes/auth.php';

require_role('student');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('student_dashboard.php');
}

$quiz_id = (int)$_POST['quiz_id'];
$user_id = $_SESSION['user_id'];

// Check if quiz exists
$stmt = $pdo->prepare("SELECT * FROM quizzes WHERE id = ?");
$stmt->execute([$quiz_id]);
$quiz = $stmt->fetch();

if (!$quiz) {
    redirect('student_dashboard.php', "Invalid Quiz.", "error");
}

/* 
   Protection against double submission isn't trivially easy without a "started_at" token session, 
   but since we are creating a new attempt record NOW, we are fine. 
   We will just calculator the score and insert.
*/

// Fetch Correct Answers
$stmt = $pdo->prepare("SELECT id, correct_option FROM questions WHERE quiz_id = ?");
$stmt->execute([$quiz_id]);
$questions = $stmt->fetchAll(PDO::FETCH_KEY_PAIR); // [id => correct_option]

$score = 0;
$total = count($questions);

foreach ($questions as $q_id => $correct_opt) {
    if (isset($_POST["q_$q_id"]) && $_POST["q_$q_id"] === $correct_opt) {
        $score++;
    }
}

// Insert Attempt
$stmt = $pdo->prepare("INSERT INTO attempts (user_id, quiz_id, score, total, started_at, submitted_at) VALUES (?, ?, ?, ?, NOW(), NOW())");
$stmt->execute([$user_id, $quiz_id, $score, $total]);

// Set flash message for result
$percent = ($total > 0) ? round(($score / $total) * 100) : 0;
$msg = "Quiz Submitted! You scored $score / $total ($percent%)";

redirect('results.php', $msg);
