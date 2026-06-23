<?php

include '../config/db.php';
require_once '../includes/auth.php';
require_role('admin');

$id = (int)$_GET['id'];

$conn->query("
    DELETE FROM users
    WHERE user_id = $id
");

header("Location: view_users.php");
exit();
?>