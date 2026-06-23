<?php
include '../config/db.php';
require_once '../includes/auth.php';
require_role('pharmacist');

$prescriptions = $conn->query("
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
    ORDER BY pr.prescription_id DESC
");
?>

<!DOCTYPE html>
<html>
<head>
    <title>View Prescriptions</title>
    <link rel="stylesheet" href="../assets/css/style.css">

    <style>
        .status-badge {
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 13px;
            font-weight: 600;
            text-transform: capitalize;
        }

        .status-pending {
            background: #fef3c7;
            color: #92400e;
        }

        .status-approved {
            background: #dcfce7;
            color: #166534;
        }

        .status-rejected {
            background: #fee2e2;
            color: #991b1b;
        }

        .status-dispensed {
            background: #dbeafe;
            color: #1e40af;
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
        <a href="medicine_stock.php">Medicine Stock</a>
        <a href="../auth/logout.php">Logout</a>
    </div>
</div>

<div class="container">

    <h2>View Prescriptions</h2>

    <div class="card">
        <div class="table-wrapper">
            <table>
                <tr>
                    <th>No.</th>
                    <th>Patient</th>
                    <th>Student/Staff ID</th>
                    <th>Diagnosis</th>
                    <th>Medicine</th>
                    <th>Dosage</th>
                    <th>Quantity</th>
                    <th>Status</th>
                    <th>Verify</th>
                    <th>Print Label</th>
                </tr>

                <?php $no=1; while($p = $prescriptions->fetch_assoc()): ?>
                <tr>
                    <td><?= $no++ ?></td>
                    <td><?= e($p['full_name']) ?></td>
                    <td><?= e($p['student_staff_id']) ?></td>
                    <td><?= e($p['diagnosis']) ?></td>
                    <td><?= e($p['medicine_name']) ?></td>
                    <td><?= e($p['dosage']) ?></td>
                    <td><?= e($p['quantity']) ?></td>
                    <td>
                        <span class="status-badge status-<?= e($p['status']) ?>">
                            <?= e($p['status']) ?>
                        </span>
                    </td>
                    <td>
                        <a class="btn" href="verify_prescription.php?id=<?= $p['prescription_id'] ?>">
                            Verify
                        </a>
                    </td>
                    <td>
                        <a class="btn btn-secondary" href="print_label.php?id=<?= $p['prescription_id'] ?>">
                            Print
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