<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);
require_once '../config/db.php';

echo "<h1>Database Fixer</h1>";
echo "<p>Connected to: <strong>" . htmlspecialchars($dbname) . "</strong></p>";
echo "<p>This script will DROP existing tables and RE-CREATE them to fix the 'Unknown column' errors.</p>";

try {
    // 1. Disable FK checks to allow dropping parents
    $pdo->exec("SET FOREIGN_KEY_CHECKS = 0");

    // 2. Drop Tables
    $tables = ['attempts', 'questions', 'quizzes', 'users'];
    foreach ($tables as $table) {
        $pdo->exec("DROP TABLE IF EXISTS `$table`");
        echo "<li>Dropped table `$table` (if existed)</li>";
    }

    // 3. Re-enable FK checks
    $pdo->exec("SET FOREIGN_KEY_CHECKS = 1");

    // 4. Create Users
    $sql_users = "CREATE TABLE `users` (
      `id` int(11) NOT NULL AUTO_INCREMENT,
      `username` varchar(50) NOT NULL UNIQUE,
      `password_hash` varchar(255) NOT NULL,
      `role` enum('admin','student') NOT NULL DEFAULT 'student',
      `created_at` timestamp DEFAULT CURRENT_TIMESTAMP,
      PRIMARY KEY (`id`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;";
    $pdo->exec($sql_users);
    echo "<li>Created table `users`</li>";

    // 5. Create Quizzes
    $sql_quizzes = "CREATE TABLE `quizzes` (
      `id` int(11) NOT NULL AUTO_INCREMENT,
      `title` varchar(100) NOT NULL,
      `category` varchar(50) NOT NULL,
      `difficulty` enum('Easy','Medium','Hard') NOT NULL DEFAULT 'Easy',
      `duration_minutes` int(11) NOT NULL DEFAULT 10,
      `is_active` tinyint(1) NOT NULL DEFAULT 1,
      `created_at` timestamp DEFAULT CURRENT_TIMESTAMP,
      PRIMARY KEY (`id`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;";
    $pdo->exec($sql_quizzes);
    echo "<li>Created table `quizzes`</li>";

    // 6. Create Questions
    $sql_questions = "CREATE TABLE `questions` (
      `id` int(11) NOT NULL AUTO_INCREMENT,
      `quiz_id` int(11) NOT NULL,
      `question_text` text NOT NULL,
      `option_a` text NOT NULL,
      `option_b` text NOT NULL,
      `option_c` text NOT NULL,
      `option_d` text NOT NULL,
      `correct_option` enum('A','B','C','D') NOT NULL,
      `created_at` timestamp DEFAULT CURRENT_TIMESTAMP,
      PRIMARY KEY (`id`),
      FOREIGN KEY (`quiz_id`) REFERENCES `quizzes`(`id`) ON DELETE CASCADE
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;";
    $pdo->exec($sql_questions);
    echo "<li>Created table `questions`</li>";

    // 7. Create Attempts
    $sql_attempts = "CREATE TABLE `attempts` (
      `id` int(11) NOT NULL AUTO_INCREMENT,
      `user_id` int(11) NOT NULL,
      `quiz_id` int(11) NOT NULL,
      `score` int(11) NOT NULL,
      `total` int(11) NOT NULL,
      `started_at` datetime NOT NULL,
      `submitted_at` timestamp DEFAULT CURRENT_TIMESTAMP,
      PRIMARY KEY (`id`),
      FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE,
      FOREIGN KEY (`quiz_id`) REFERENCES `quizzes`(`id`) ON DELETE CASCADE
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;";
    $pdo->exec($sql_attempts);
    echo "<li>Created table `attempts`</li>";

    // 8. Insert Data
    // Admin (password: password)
    $pdo->exec("INSERT INTO `users` (`username`, `password_hash`, `role`) VALUES ('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin')");
    
    // Quizzes
    $pdo->exec("INSERT INTO `quizzes` (`id`, `title`, `category`, `difficulty`, `duration_minutes`, `is_active`) VALUES
    (1, 'General Knowledge', 'General', 'Easy', 5, 1),
    (2, 'Basic Math', 'Mathematics', 'Medium', 10, 1),
    (3, 'Computer Science', 'Technology', 'Hard', 15, 1)");

    // Questions
    // ... (Correction logic above remains) ...

    $sql_insert_q = "INSERT INTO `questions` (`quiz_id`, `question_text`, `option_a`, `option_b`, `option_c`, `option_d`, `correct_option`) VALUES
    (1, 'What is the capital of France?', 'London', 'Berlin', 'Paris', 'Madrid', 'C'),
    (1, 'Which planet is known as the Red Planet?', 'Venus', 'Mars', 'Jupiter', 'Saturn', 'B'),
    (1, 'What is 2 + 2?', '3', '4', '5', '6', 'B'),
    (2, 'What is the square root of 144?', '10', '11', '12', '13', 'C'),
    (2, 'Solve: 5 * (10 - 2)', '30', '40', '50', '25', 'B'),
    (2, 'What is 15% of 200?', '20', '30', '40', '25', 'B'),
    (3, 'What does HTML stand for?', 'Hyper Text Markup Language', 'High Tech Modern Language', 'Hyper Transfer Machine Language', 'Home Tool Markup Language', 'A'),
    (3, 'Which of these is a backend language?', 'HTML', 'CSS', 'PHP', 'React', 'C'),
    (3, 'What does SQL stand for?', 'Structured Query Language', 'Simple Question List', 'System Query Logic', 'Standard Question Language', 'A')";
    $pdo->exec($sql_insert_q);
    echo "<li>Inserted sample data</li>";

    echo "<h3>Success! The database has been reset.</h3>";
    
    // VERIFICATION STEP
    echo "<h4>Verification: Checking 'users' table columns...</h4>";
    $cols = $pdo->query("SHOW COLUMNS FROM users")->fetchAll(PDO::FETCH_COLUMN);
    echo "<p>Columns found: " . implode(", ", $cols) . "</p>";
    
    if (in_array('username', $cols)) {
        echo "<h2 style='color:green'>FIX CONFIRMED: 'username' column exists!</h2>";
        echo "<p><a href='login.php' style='color:white; background:green; padding:10px; text-decoration:none;'>CLICK HERE TO LOGIN</a></p>";
    } else {
        echo "<h2 style='color:red'>FIX FAILED: 'username' column still missing.</h2>";
    }

} catch (PDOException $e) {
    echo "<h2>Error!</h2>";
    echo "<p>Something went wrong: " . $e->getMessage() . "</p>";
    echo "<p>Stack Trace: " . $e->getTraceAsString() . "</p>";
}
