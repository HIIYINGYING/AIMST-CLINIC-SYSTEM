<?php
if (session_status() === PHP_SESSION_NONE) session_start();

function require_role($roles) {
    if (!isset($_SESSION['user_id'])) {
        header("Location: ../auth/login.php");
        exit();
    }
    if (!in_array($_SESSION['role'], (array)$roles)) {
        header("Location: ../auth/login.php?error=unauthorized");
        exit();
    }
}

function e($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}
?>
