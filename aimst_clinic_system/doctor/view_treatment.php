<?php
include '../config/db.php';
require_once '../includes/auth.php';
require_role('doctor');

if(!isset($_GET['patient_id'])){
    die("Patient not selected.");
}

$patient_id = (int)$_GET['patient_id'];

$patient = $conn->query("
    SELECT *
    FROM patient_list
    WHERE patient_id = $patient_id
")->fetch_assoc();

$records = $conn->query("
    SELECT
        mr.*,
        d.full_name AS doctor_name
    FROM medical_records mr
    LEFT JOIN doctors_list d
        ON mr.doctor_id = d.doctor_id
    WHERE mr.patient_id = $patient_id
    ORDER BY mr.visit_date DESC
");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Treatment History</title>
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
    </div>
</div>

<div class="container">

<div class="card">
    <h2>Patient Treatment History</h2>

    <p><b>Name:</b> <?= e($patient['full_name']) ?></p>
    <p><b>Student/Staff ID:</b> <?= e($patient['student_staff_id']) ?></p>
</div>

<?php while($r = $records->fetch_assoc()): ?>

<div class="card">

    <h3>
        Visit Date:
        <?= e($r['visit_date']) ?>
    </h3>

    <p>
        <b>Doctor:</b>
        <?= e($r['doctor_name']) ?>
    </p>

    <p>
        <b>Diagnosis:</b><br>
        <?= nl2br(e($r['diagnosis'])) ?>
    </p>

    <p>
        <b>Treatment Plan:</b><br>
        <?= nl2br(e($r['treatment_notes'])) ?>
    </p>

</div>

<?php endwhile; ?>

</div>

</body>
</html>