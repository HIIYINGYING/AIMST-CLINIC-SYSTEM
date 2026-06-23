<?php
include '../config/db.php';
require_once '../includes/auth.php';
require_role('pharmacist');

$msg = "";

if(isset($_POST['add'])){
    $stmt = $conn->prepare("
        INSERT INTO medicines
        (medicine_name, description, quantity, price, expiry_date)
        VALUES (?, ?, ?, ?, ?)
    ");

    $stmt->bind_param(
        "ssids",
        $_POST['medicine_name'],
        $_POST['description'],
        $_POST['quantity'],
        $_POST['price'],
        $_POST['expiry_date']
    );

    $stmt->execute();

    $msg = "Medicine added successfully.";
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Medicine</title>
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
        <a href="medicine_stock.php">Medicine Stock</a>
        <a href="../auth/logout.php">Logout</a>
    </div>
</div>

<div class="container">

    <h2>Add Medicine</h2>

    <?php if($msg): ?>
        <p class="success"><?= e($msg) ?></p>
    <?php endif; ?>

    <div class="card">
        <form method="POST" class="grid">

            <div>
                <label>Medicine Name</label>
                <input name="medicine_name" required>
            </div>

            <div>
                <label>Description</label>
                <input name="description">
            </div>

            <div>
                <label>Quantity</label>
                <input type="number" name="quantity" required>
            </div>

            <div>
                <label>Price RM</label>
                <input type="number" step="0.01" name="price" required>
            </div>

            <div>
                <label>Expiry Date</label>
                <input type="date" name="expiry_date">
            </div>

            <div>
                <label>&nbsp;</label>
                <button name="add">Add Medicine</button>
            </div>

        </form>
    </div>

</div>

</body>
</html>