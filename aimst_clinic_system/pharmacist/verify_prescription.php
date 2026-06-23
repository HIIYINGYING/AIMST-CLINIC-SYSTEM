<?php
include '../config/db.php';
require_once '../includes/auth.php';
require_role('pharmacist');

$msg = "";

if(!isset($_GET['id'])){
    die("No prescription selected.");
}

$id = (int)$_GET['id'];

if(isset($_POST['verify'])){
    $status = $_POST['status'];
    $note = $_POST['note'];

    if($status == 'dispensed'){
        $details = $conn->query("
            SELECT *
            FROM prescription_details
            WHERE prescription_id = $id
        ");

        while($d = $details->fetch_assoc()){
            $medicine_id = (int)$d['medicine_id'];
            $qty = (int)$d['quantity'];

            $conn->query("
                UPDATE medicines
                SET quantity = quantity - $qty
                WHERE medicine_id = $medicine_id
                AND quantity >= $qty
            ");
        }
    }

    $stmt = $conn->prepare("
        UPDATE prescriptions
        SET status=?, pharmacist_note=?
        WHERE prescription_id=?
    ");

    $stmt->bind_param("ssi", $status, $note, $id);
    $stmt->execute();

    $msg = "Prescription updated successfully.";
}

$p = $conn->query("
    SELECT 
        pr.prescription_id,
        pr.status,
        pr.pharmacist_note,
        p.full_name,
        p.student_staff_id,
        mr.diagnosis,
        m.medicine_name,
        pd.dosage,
        pd.quantity
    FROM prescriptions pr
    JOIN medical_records mr ON pr.record_id = mr.record_id
    JOIN patient_list p ON mr.patient_id = p.patient_id
    LEFT JOIN prescription_details pd ON pr.prescription_id = pd.prescription_id
    LEFT JOIN medicines m ON pd.medicine_id = m.medicine_id
    WHERE pr.prescription_id = $id
")->fetch_assoc();

if(!$p){
    die("Prescription not found.");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Verify Prescription</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>

<body>

<div class="header">
    <div class="logo-section">
        <img src="../assets/css/images.png" alt="AIMST Logo">
        <h2>AIMST Clinic System</h2>
    </div>

    <div>
        <a href="view_prescription.php">Prescriptions</a>
        <a href="dashboard.php">Dashboard</a>
        <a href="../auth/logout.php">Logout</a>
    </div>
</div>

<div class="container">

    <h2>Verify Prescription</h2>

    <?php if($msg): ?>
        <p class="success"><?= e($msg) ?></p>
    <?php endif; ?>

    <div class="card">
        <table>
            <tr><th>Patient</th><td><?= e($p['full_name']) ?></td></tr>
            <tr><th>Student/Staff ID</th><td><?= e($p['student_staff_id']) ?></td></tr>
            <tr><th>Diagnosis</th><td><?= e($p['diagnosis']) ?></td></tr>
            <tr><th>Medicine</th><td><?= e($p['medicine_name']) ?></td></tr>
            <tr><th>Dosage</th><td><?= e($p['dosage']) ?></td></tr>
            <tr><th>Quantity</th><td><?= e($p['quantity']) ?></td></tr>
            <tr><th>Current Status</th><td><?= e($p['status']) ?></td></tr>
        </table>
    </div>

    <div class="card">
        <form method="POST">

            <label>Status</label>
            <select name="status" required>
                <option value="pending" <?= $p['status']=='pending'?'selected':'' ?>>Pending</option>
                <option value="approved" <?= $p['status']=='approved'?'selected':'' ?>>Approved</option>
                <option value="rejected" <?= $p['status']=='rejected'?'selected':'' ?>>Rejected</option>
                <option value="dispensed" <?= $p['status']=='dispensed'?'selected':'' ?>>Dispensed</option>
            </select>

            <label>Pharmacist Note</label>
            <textarea name="note"><?= e($p['pharmacist_note']) ?></textarea>

            <button name="verify">Save Verification</button>
            <a href="view_prescription.php" class="btn btn-secondary">Back</a>

        </form>
    </div>

</div>

</body>
</html>