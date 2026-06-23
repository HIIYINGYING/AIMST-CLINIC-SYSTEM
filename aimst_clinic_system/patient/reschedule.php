<?php
include '../config/db.php';
require_once '../includes/auth.php';
require_role('patient');

$uid = $_SESSION['user_id'];
$id = (int)$_GET['id'];

$patient = $conn->query("SELECT * FROM patient_list WHERE user_id=$uid")->fetch_assoc();

$app = $conn->query("
    SELECT *
    FROM appointments
    WHERE appointment_id=$id
    AND patient_id=".$patient['patient_id']."
    AND status='pending'
")->fetch_assoc();

if(!$app){
    die("Appointment not found or cannot be rescheduled.");
}

if(isset($_POST['update'])){
    $stmt = $conn->prepare("
        UPDATE appointments
        SET appointment_date=?, appointment_time=?, reason=?
        WHERE appointment_id=?
    ");
    $stmt->bind_param("sssi", $_POST['date'], $_POST['time'], $_POST['reason'], $id);
    $stmt->execute();

    header("Location: dashboard.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Reschedule Appointment</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>

<body>
<div class="header">
    <div class="logo-section">
        <img src="../assets/css/images.png" alt="AIMST Logo">
        <h2>AIMST Clinic System</h2>
    </div>
    <div>
        <a href="dashboard.php">Dashboard</a>
        <a href="../auth/logout.php">Logout</a>
    </div>
</div>

<div class="container card">
    <h3>Reschedule Appointment</h3>

    <form method="POST">
        <label>Date</label>
        <input type="date" name="date" value="<?= e($app['appointment_date']) ?>" required>

        <label>Time</label>
        <input type="time" name="time" value="<?= e($app['appointment_time']) ?>" required>

        <label>Reason</label>
        <input name="reason" value="<?= e($app['reason']) ?>" required>

        <button name="update">Update</button>
        <a class="btn btn-secondary" href="dashboard.php">Back</a>
    </form>
</div>

</body>
</html>