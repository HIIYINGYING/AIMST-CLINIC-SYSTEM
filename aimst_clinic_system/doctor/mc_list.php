<?php
include '../config/db.php';
require_once '../includes/auth.php';
require_role('doctor');

$uid = $_SESSION['user_id'];
$doc = $conn->query("SELECT * FROM doctors_list WHERE user_id=$uid")->fetch_assoc();

$mcs = $conn->query("
    SELECT mc.*, p.full_name, p.student_staff_id
    FROM medical_certificates mc
    JOIN patient_list p ON mc.patient_id=p.patient_id
    WHERE mc.doctor_id=".$doc['doctor_id']."
    ORDER BY mc.mc_id DESC
");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Medical Certificate List</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<div class="header">
    <div class="logo-section">
        <img src="../assets/css/images.png">
        <h2>AIMST Clinic System</h2>
    </div>
    <div>
        <a href="dashboard.php">Dashboard</a>
        <a href="../auth/logout.php">Logout</a>
    </div>
</div>

<div class="container card">
    <table>
        <tr>
            <th>Patient</th>
            <th>Student/Staff ID</th>
            <th>Diagnosis</th>
            <th>Period</th>
            <th>Days</th>
            <th>Print</th>
        </tr>

        <?php while($m=$mcs->fetch_assoc()): ?>
        <tr>
            <td><?= e($m['full_name']) ?></td>
            <td><?= e($m['student_staff_id']) ?></td>
            <td><?= e($m['diagnosis']) ?></td>
            <td><?= e($m['start_date']) ?> to <?= e($m['end_date']) ?></td>
            <td><?= e($m['total_days']) ?></td>
            <td>
                <a class="btn" href="print_mc.php?id=<?= $m['mc_id'] ?>">Print</a>
            </td>
        </tr>
        <?php endwhile; ?>
    </table>
</div>

</body>
</html>