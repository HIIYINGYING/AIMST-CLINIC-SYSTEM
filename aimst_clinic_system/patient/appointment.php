<?php
include '../config/db.php';
require_once '../includes/auth.php';
require_role('patient');

$uid = $_SESSION['user_id'];
$patient = $conn->query("SELECT * FROM patient_list WHERE user_id=$uid")->fetch_assoc();

$msg = "";

if(isset($_POST['book'])){
    $stmt = $conn->prepare("
        INSERT INTO appointments(patient_id, appointment_date, appointment_time, reason, status)
        VALUES(?,?,?,?, 'pending')
    ");
    $stmt->bind_param(
        "isss",
        $patient['patient_id'],
        $_POST['date'],
        $_POST['time'],
        $_POST['reason']
    );
    $stmt->execute();

    $msg = "Appointment booked successfully.";
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Make Appointment</title>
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

<div class="container">
    <div class="page-title">
        <h2>Make Appointment</h2>
    </div>

    <?php if($msg): ?>
        <p class="success"><?= $msg ?></p>
    <?php endif; ?>

    <div class="card">
        <h3>Book Appointment</h3>

        <form method="POST" class="grid">
            <div>
                <label>Date</label>
                <input type="date" name="date" required>
            </div>

            <div>
                <label>Time</label>
                <input type="time" name="time" required>
            </div>

            <div>
                <label>Reason</label>
                <input name="reason" placeholder="Reason for visit" required>
            </div>

            <button name="book">Book Appointment</button>
        </form>
    </div>

</div>

</body>
</html>