<?php
include '../config/db.php';
require_once '../includes/auth.php';
require_role('patient');

$uid = $_SESSION['user_id'];

$patient = $conn->query("
    SELECT p.*, u.username, u.account_status
    FROM patient_list p
    JOIN users u ON p.user_id = u.user_id
    WHERE p.user_id = $uid
")->fetch_assoc();

$apps = $conn->query("
    SELECT *
    FROM appointments
    WHERE patient_id = ".$patient['patient_id']."
    ORDER BY appointment_date DESC
");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Patient Dashboard</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>

<body>

<div class="header">
    <div class="logo-section">
        <img src="../assets/css/images.png" alt="AIMST Logo">
        <h2>AIMST Clinic System</h2>
    </div>
    <div>
        <a href="profile.php">My Profile</a>
        <a href="appointment.php">Make Appointment</a>
        <a href="../auth/logout.php">Logout</a>
    </div>
</div>

<div class="container">
    <div>
        <h2>Make Appointment</h2>
    </div>
    <div class="grid">
        <div class="card">
            <h3>Welcome</h3>
            <h1><?= e($patient['full_name']) ?></h1>
        </div>

        <div class="card">
            <h3>Account Status</h3>
            <h1><?= e($patient['account_status']) ?></h1>
        </div>

        <div class="card">
            <h3>Patient Type</h3>
            <h1><?= e($patient['patient_type']) ?></h1>
        </div>
    </div>

    <div class="card">
        <h3>My Appointments</h3>

        <table>
            <tr>
                <th>Date</th>
                <th>Time</th>
                <th>Reason</th>
                <th>Status</th>
                <th>Action</th>
            </tr>

            <?php while($a = $apps->fetch_assoc()): ?>
            <tr>
                <td><?= e($a['appointment_date']) ?></td>
                <td><?= e($a['appointment_time']) ?></td>
                <td><?= e($a['reason']) ?></td>
                <td><?= e($a['status']) ?></td>
                <td>
                    <?php if($a['status'] == 'pending'): ?>
                        <a class="btn" href="reschedule.php?id=<?= $a['appointment_id'] ?>">Reschedule</a>
                        <a class="btn btn-danger" href="cancel.php?id=<?= $a['appointment_id'] ?>" onclick="return confirm('Cancel appointment?')">Cancel</a>
                    <?php else: ?>
                        -
                    <?php endif; ?>
                </td>
            </tr>
            <?php endwhile; ?>
        </table>
    </div>

</div>

</body>
</html>