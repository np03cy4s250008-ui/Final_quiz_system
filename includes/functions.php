<?php
// General Helper Functions

function safe_html($text) {
    return htmlspecialchars($text, ENT_QUOTES, 'UTF-8');
}

function flash_message() {
    if (isset($_SESSION['flash_message'])) {
        $msg = safe_html($_SESSION['flash_message']);
        $type = safe_html($_SESSION['flash_type']);
        echo "<div class='alert alert-$type'>$msg</div>";
        unset($_SESSION['flash_message']);
        unset($_SESSION['flash_type']);
    }
}

function clean_input($data) {
    return htmlspecialchars(stripslashes(trim($data)));
}

// Ordering for Difficulty
function difficulty_order($difficulty) {
    if ($difficulty == 'Easy') return 1;
    if ($difficulty == 'Medium') return 2;
    if ($difficulty == 'Hard') return 3;
    return 4;
}
