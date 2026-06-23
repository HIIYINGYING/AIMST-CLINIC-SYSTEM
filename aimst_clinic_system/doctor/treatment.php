<?php
include '../config/db.php';
require_once '../includes/auth.php';
require_role('doctor');

date_default_timezone_set('Asia/Kuala_Lumpur');

$uid = $_SESSION['user_id'];
$msg = "";

$doc = $conn->query("
    SELECT *
    FROM doctors_list
    WHERE user_id = $uid
")->fetch_assoc();

if(!$doc){
    die("Doctor profile not found.");
}

if(!isset($_GET['appointment_id'])){
    die("No appointment selected.");
}

$appointment_id = (int)$_GET['appointment_id'];

$app = $conn->query("
    SELECT 
        a.*,
        p.*
    FROM appointments a
    JOIN patient_list p ON a.patient_id = p.patient_id
    WHERE a.appointment_id = $appointment_id
")->fetch_assoc();

if(!$app){
    die("Appointment not found.");
}

if(isset($_POST['save'])){

    $conn->begin_transaction();

    try{
        $stmt = $conn->prepare("
            INSERT INTO medical_records
            (patient_id, doctor_id, diagnosis, treatment_notes, visit_date)
            VALUES (?, ?, ?, ?, CURDATE())
        ");

        $stmt->bind_param(
            "iiss",
            $app['patient_id'],
            $doc['doctor_id'],
            $_POST['diagnosis'],
            $_POST['treatment_plan']
        );

        $stmt->execute();
        $record_id = $conn->insert_id;

        if(!empty($_POST['medicine_id'])){
            $stmt = $conn->prepare("
                INSERT INTO prescriptions
                (record_id, doctor_id, status)
                VALUES (?, ?, 'pending')
            ");

            $stmt->bind_param(
                "ii",
                $record_id,
                $doc['doctor_id']
            );

            $stmt->execute();
            $prescription_id = $conn->insert_id;

            $stmt = $conn->prepare("
                INSERT INTO prescription_details
                (prescription_id, medicine_id, dosage, quantity)
                VALUES (?, ?, ?, ?)
            ");

            $stmt->bind_param(
                "iisi",
                $prescription_id,
                $_POST['medicine_id'],
                $_POST['dosage'],
                $_POST['quantity']
            );

            $stmt->execute();
        }

        $stmt = $conn->prepare("
            UPDATE appointments
            SET status='completed',
                queue_status='completed'
            WHERE appointment_id=?
        ");

        $stmt->bind_param("i", $appointment_id);
        $stmt->execute();

        $conn->commit();

        $msg = "Treatment plan and prescription saved successfully.";

    }catch(Exception $e){
        $conn->rollback();
        $msg = "Error: " . $e->getMessage();
    }
}

$medicines = $conn->query("
    SELECT *
    FROM medicines
    ORDER BY medicine_name ASC
");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Treatment Plan</title>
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

    <h2>Treatment Plan</h2>

    <?php if($msg): ?>
        <p class="success"><?= e($msg) ?></p>
    <?php endif; ?>

    <div class="card">
        <h3>Patient Details</h3>

        <table>
            <tr><th>Queue No.</th><td>Q<?= e($app['queue_no']) ?></td></tr>
            <tr><th>Full Name</th><td><?= e($app['full_name']) ?></td></tr>
            <tr><th>Student / Staff ID</th><td><?= e($app['student_staff_id']) ?></td></tr>
            <tr><th>Patient Type</th><td><?= e($app['patient_type']) ?></td></tr>
            <tr><th>Gender</th><td><?= e($app['gender']) ?></td></tr>
            <tr><th>Phone</th><td><?= e($app['phone_number']) ?></td></tr>
            <tr><th>Email</th><td><?= e($app['email']) ?></td></tr>
            <tr><th>Blood Group</th><td><?= e($app['blood_group']) ?></td></tr>
            <tr><th>Allergies</th><td><?= e($app['allergies']) ?></td></tr>
            <tr><th>Chronic Disease</th><td><?= e($app['chronic_disease']) ?></td></tr>
            <tr><th>Appointment Reason</th><td><?= e($app['reason']) ?></td></tr>
        </table>
    </div>

    <div class="card">
        <h3>Treatment Plan & Prescription</h3>

        <form method="POST">

            <label>Diagnosis</label>
            <textarea name="diagnosis" required></textarea>

            <label>Treatment Plan</label>
            <textarea name="treatment_plan" required></textarea>

            <h3>Prescription</h3>

            <label>Medicine</label>
            <select name="medicine_id">
                <option value="">No Medicine Required</option>
                <?php while($m = $medicines->fetch_assoc()): ?>
                    <option value="<?= $m['medicine_id'] ?>">
                        <?= e($m['medicine_name']) ?> - Stock: <?= e($m['quantity']) ?>
                    </option>
                <?php endwhile; ?>
            </select>

            <label>Dosage</label>
            <input name="dosage" placeholder="Example: 1 tablet twice daily">

            <label>Quantity</label>
            <input type="number" name="quantity" min="1">

            <br>

            <button name="save">
                Save Treatment
            </button>

            <a href="dashboard.php" class="btn btn-secondary">
                Back
            </a>

        </form>
    </div>

</div>

</body>
</html>