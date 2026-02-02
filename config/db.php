<?php
// Config for Database Connection

$host = 'localhost';
$dbname = 'NP03CY4S250008'; // Ensure this matches user's created DB
$user = 'NP03CY4S250008';
$pass = 'ekKQBj5yxa'; // Default XAMPP password is empty

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $user, $pass);
    // Set Error Mode to Exception
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    // Set Default Fetch Mode to Assoc
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    // Friendly error message
    die("Database Connection Failed. Please check your config/db.php settings.");
}
