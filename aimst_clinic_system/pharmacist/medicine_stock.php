<?php
include '../config/db.php';
require_once '../includes/auth.php';
require_role('pharmacist');

$msg = "";

if(isset($_POST['update'])){
    $stmt = $conn->prepare("
        UPDATE medicines
        SET quantity=?, price=?
        WHERE medicine_id=?
    ");

    $stmt->bind_param(
        "idi",
        $_POST['quantity'],
        $_POST['price'],
        $_POST['medicine_id']
    );

    $stmt->execute();

    $msg = "Medicine updated successfully.";
}

if(isset($_GET['delete'])){
    $id = (int)$_GET['delete'];

    $conn->query("DELETE FROM medicines WHERE medicine_id=$id");

    $msg = "Medicine removed successfully.";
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
    <title>Medicine Stock</title>
    <link rel="stylesheet" href="../assets/css/style.css">

    <style>
        .low-stock {
            color: #dc2626;
            font-weight: bold;
        }

        .stock-form {
            display: flex;
            gap: 8px;
            align-items: center;
        }

        .stock-form input {
            width: 90px;
            margin-bottom: 0;
        }

        .table-wrapper {
            overflow-x: auto;
        }
    </style>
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
        <a href="view_prescription.php">Prescriptions</a>
        <a href="../auth/logout.php">Logout</a>
    </div>
</div>

<div class="container">

    <h2>Medicine Stock</h2>

    <?php if($msg): ?>
        <p class="success"><?= e($msg) ?></p>
    <?php endif; ?>

    <div class="card">
        <div class="table-wrapper">
            <table>
                <tr>
                    <th>No.</th>
                    <th>Medicine</th>
                    <th>Description</th>
                    <th>Quantity</th>
                    <th>Price RM</th>
                    <th>Expiry Date</th>
                    <th>Update</th>
                    <th>Remove</th>
                </tr>

                <?php $no=1; while($m = $medicines->fetch_assoc()): ?>
                <tr>
                    <td><?= $no++ ?></td>
                    <td><?= e($m['medicine_name']) ?></td>
                    <td><?= e($m['description']) ?></td>
                    <td class="<?= $m['quantity'] <= 10 ? 'low-stock' : '' ?>">
                        <?= e($m['quantity']) ?>
                    </td>
                    <td>RM <?= number_format($m['price'], 2) ?></td>
                    <td><?= e($m['expiry_date']) ?></td>

                    <td>
                        <form method="POST" class="stock-form">
                            <input type="hidden" name="medicine_id" value="<?= $m['medicine_id'] ?>">
                            <input type="number" name="quantity" value="<?= e($m['quantity']) ?>" required>
                            <input type="number" step="0.01" name="price" value="<?= e($m['price']) ?>" required>
                            <button name="update">Update</button>
                        </form>
                    </td>

                    <td>
                        <a class="btn btn-danger"
                           href="?delete=<?= $m['medicine_id'] ?>"
                           onclick="return confirm('Remove this medicine?')">
                           Remove
                        </a>
                    </td>
                </tr>
                <?php endwhile; ?>
            </table>
        </div>
    </div>

</div>

</body>
</html>