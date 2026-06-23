<?php
include '../config/db.php';
require_once '../includes/auth.php';
require_role('admin');

$patients = $conn->query("
    SELECT p.*, u.username, u.account_status
    FROM patient_list p
    LEFT JOIN users u ON p.user_id = u.user_id
    ORDER BY p.patient_id DESC
");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Patient List</title>
    <link rel="stylesheet" href="../assets/css/style.css">

    <style>
        .table-wrapper {
            overflow-x: auto;
        }

        .status-badge {
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 13px;
            font-weight: 600;
            text-transform: capitalize;
            display: inline-block;
        }

        .status-active {
            background: #dcfce7;
            color: #166534;
        }

        .status-inactive {
            background: #fee2e2;
            color: #991b1b;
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
        <a href="../auth/logout.php">Logout</a>
    </div>
</div>

<div class="container">
    <div class="page-title">
        <h2>Patient List</h2>
    </div>

    <div class="card">
        <h3>Registered Patients</h3>

        <div class="table-wrapper">
            <table>
                <tr>
                    <th>No.</th>
                    <th>Patient Name</th>
                    <th>Username</th>
                    <th>Type</th>
                    <th>Student/Staff ID</th>
                    <th>Faculty</th>
                    <th>Course</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>

                <?php $no = 1; while($p = $patients->fetch_assoc()): ?>
                <tr>
                    <td><?= $no++ ?></td>
                    <td><?= e($p['full_name']) ?></td>
                    <td><?= e($p['username']) ?></td>
                    <td><?= e($p['patient_type']) ?></td>
                    <td><?= e($p['student_staff_id']) ?></td>
                    <td><?= e($p['faculty']) ?></td>
                    <td><?= e($p['course']) ?></td>
                    <td>
                        <span class="status-badge status-<?= e($p['account_status']) ?>">
                            <?= e($p['account_status']) ?>
                        </span>
                    </td>
                    <td>
                        <a class="btn" href="user_list.php?id=<?= $p['user_id'] ?>">
                            View Profile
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