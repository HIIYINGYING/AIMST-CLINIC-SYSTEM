<?php
include '../config/db.php';
require_once '../includes/auth.php';
require_role('doctor');

date_default_timezone_set('Asia/Kuala_Lumpur');

$date = $_GET['date'] ?? date('Y-m-d');

$apps = $conn->query("
    SELECT 
        a.*,
        p.full_name,
        p.student_staff_id,
        p.patient_type,
        p.gender,
        p.phone_number,
        p.email,
        p.blood_group,
        p.allergies,
        p.chronic_disease
    FROM appointments a
    JOIN patient_list p ON a.patient_id = p.patient_id
    WHERE a.appointment_date = '$date'
    AND a.queue_no IS NOT NULL
    AND a.queue_status = 'waiting'
    ORDER BY a.queue_no ASC
");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Doctor Dashboard</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>

<body>

<div class="header">
    <div class="logo-section">
        <img src="../assets/css/images.png" alt="AIMST Logo">
        <h2>AIMST Clinic System</h2>
    </div>

    <div>
        <a href="create_mc.php">Medical Cert</a>
        <a href="mc_list.php">MC List</a>
        <a href="treatment_records.php">Treatment Records</a>
        <a href="../auth/logout.php">Logout</a>
    </div>
</div>

<div class="container">

<h2>Doctor Dashboard</h2>

<div class="card">
    <form method="GET" class="grid">
        <div>
            <label>Select Date</label>
            <input type="date" name="date" value="<?= e($date) ?>">
        </div>

        <div>
            <label>&nbsp;</label>
            <button>Search</button>
        </div>
    </form>
</div>

<div class="card">
<table>
<tr>
    <th>Queue No.</th>
    <th>Patient</th>
    <th>ID</th>
    <th>Reason</th>
    <th>Patient Details</th>
    <th>Treatment</th>
</tr>

<?php while($a = $apps->fetch_assoc()): ?>
<tr>
    <td><b>Q<?= e($a['queue_no']) ?></b></td>
    <td><?= e($a['full_name']) ?></td>
    <td><?= e($a['student_staff_id']) ?></td>
    <td><?= e($a['reason']) ?></td>
    <td>
        Type: <?= e($a['patient_type']) ?><br>
        Gender: <?= e($a['gender']) ?><br>
        Phone: <?= e($a['phone_number']) ?><br>
        Email: <?= e($a['email']) ?><br>
        Blood Group: <?= e($a['blood_group']) ?><br>
        Allergies: <?= e($a['allergies']) ?><br>
        Chronic Disease: <?= e($a['chronic_disease']) ?>
    </td>
    <td>
    <a class="btn" href="treatment.php?appointment_id=<?= $a['appointment_id'] ?>">
        Fill Treatment
    </a>
    <a class="btn btn-secondary" href="view_treatment.php?patient_id=<?= $a['patient_id'] ?>">
        View History
    </a>
</td>
</tr>
<?php endwhile; ?>

</table>
</div>

</div>

</body>
</html> 