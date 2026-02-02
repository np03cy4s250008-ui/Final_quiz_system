<?php
// Session Management & Access Control

// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Check if user is logged in
function is_logged_in() {
    return isset($_SESSION['user_id']);
}

// Require login (Redirect to login if not)
function require_login() {
    if (!is_logged_in()) {
        header("Location: ../public/login.php");
        exit;
    }
}

// Require specific role
function require_role($role) {
    require_login();
    if ($_SESSION['role'] !== $role) {
        // Redirect to their dashboard or show error
        if ($_SESSION['role'] === 'admin') {
            header("Location: ../public/admin_dashboard.php");
        } else {
            header("Location: ../public/student_dashboard.php");
        }
        exit;
    }
}

// Redirect with error/success message (Simple implementation)
function redirect($url, $message = "", $type = "success") {
    if ($message) {
        $_SESSION['flash_message'] = $message;
        $_SESSION['flash_type'] = $type;
    }
    header("Location: $url");
    exit;
}
