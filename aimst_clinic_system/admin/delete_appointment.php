<?php

include '../config/db.php';
require_once '../includes/auth.php';
require_role('admin');

$id = (int)$_GET['id'];

$conn->query("
    DELETE FROM appointments
    WHERE appointment_id = $id
");

header("Location: appointments.php");
exit();
?>