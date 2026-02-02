<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);
require_once '../config/db.php';

echo "<h1>Database Debugger</h1>";
echo "<p>Connected to database: <strong>$dbname</strong></p>";

try {
    // List Tables
    $stmt = $pdo->query("SHOW TABLES");
    $tables = $stmt->fetchAll(PDO::FETCH_COLUMN);

    if (!$tables) {
        echo "<h3>No tables found in this database.</h3>";
        echo "<p>You need to import the SQL schema.</p>";
    } else {
        echo "<h3>Tables Found:</h3>";
        echo "<ul>";
        foreach ($tables as $table) {
            echo "<li>$table";
            
            // Show Columns for each table
            echo "<ul>";
            $cols = $pdo->query("DESCRIBE `$table`")->fetchAll();
            foreach ($cols as $col) {
                echo "<li>{$col['Field']} ({$col['Type']})</li>";
            }
            echo "</ul>";
            echo "</li>";
        }
        echo "</ul>";
    }

} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}
