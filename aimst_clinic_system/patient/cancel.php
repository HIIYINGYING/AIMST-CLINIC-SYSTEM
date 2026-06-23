<?php
include '../config/db.php';
require_once '../includes/auth.php';
require_role('patient');

$uid = $_SESSION['user_id'];
$id = (int)$_GET['id'];

$patient = $conn->query("SELECT * FROM patient_list WHERE user_id=$uid")->fetch_assoc();

$conn->query("
    UPDATE appointments
    SET status='cancelled'
    WHERE appointment_id=$id
    AND patient_id=".$patient['patient_id']."
    AND status='pending'
");

header("Location: dashboard.php");
exit();
?>