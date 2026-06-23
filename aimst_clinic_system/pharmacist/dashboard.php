<?php
include '../config/db.php';
require_once '../includes/auth.php';
require_role('pharmacist');

$medicineCount = $conn->query("SELECT COUNT(*) c FROM medicines")->fetch_assoc()['c'];
$pendingPres = $conn->query("SELECT COUNT(*) c FROM prescriptions WHERE status='pending'")->fetch_assoc()['c'];
$lowStock = $conn->query("SELECT COUNT(*) c FROM medicines WHERE quantity <= 10")->fetch_assoc()['c'];
?>

<!DOCTYPE html>
<html>
<head>
    <title>Pharmacist Dashboard</title>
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
        <a href="add_medicine.php">Add Medicine</a>
        <a href="medicine_stock.php">Medicine Stock</a>
        <a href="view_prescription.php">Prescriptions</a>
        <a href="../auth/logout.php">Logout</a>
    </div>
</div>

<div class="container">

    <h2>Pharmacist Dashboard</h2>

    <div class="grid">
        <div class="stat">
            <h3>Total Medicines</h3>
            <h1><?= $medicineCount ?></h1>
        </div>

        <div class="stat">
            <h3>Pending Prescriptions</h3>
            <h1><?= $pendingPres ?></h1>
        </div>

        <div class="stat">
            <h3>Low Stock Medicines</h3>
            <h1><?= $lowStock ?></h1>
        </div>
    </div>

</div>

</body>
</html>