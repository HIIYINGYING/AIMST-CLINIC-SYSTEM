<?php 
include '../config/db.php'; 
require_once '../includes/auth.php'; 
require_role('admin');

$msg = "";

if(isset($_POST['update'])){
    $stmt = $conn->prepare("
        UPDATE appointments
        SET status=?
        WHERE appointment_id=?
    ");

    $stmt->bind_param(
        "si",
        $_POST['status'],
        $_POST['appointment_id']
    );

    $stmt->execute();

    $msg = "Appointment updated successfully.";
}

$apps = $conn->query("
    SELECT 
        a.*, 
        p.full_name,
        p.student_staff_id
    FROM appointments a 
    JOIN patient_list p ON a.patient_id = p.patient_id 
    ORDER BY a.appointment_date ASC, a.appointment_time ASC
");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Appointment Management</title>
    <link rel="stylesheet" href="../assets/css/style.css">

    <style>
        .page-title {
            margin-bottom: 24px;
        }

        .table-wrapper {
            width: 100%;
            overflow-x: auto;
        }

        .appointment-table select {
            margin: 0;
            min-width: 140px;
        }

        .status-badge {
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 13px;
            font-weight: 600;
            text-transform: capitalize;
            display: inline-block;
        }

        .status-pending {
            background: #fef3c7;
            color: #92400e;
        }

        .status-approved {
            background: #dcfce7;
            color: #166534;
        }

        .status-completed {
            background: #dbeafe;
            color: #1e40af;
        }

        .status-cancelled {
            background: #fee2e2;
            color: #991b1b;
        }

        .action-form {
            display: flex;
            gap: 10px;
            align-items: center;
        }

        @media(max-width: 900px) {
            .action-form {
                flex-direction: column;
                align-items: stretch;
            }

            .appointment-table select,
            .appointment-table button,
            .appointment-table .btn {
                width: 100%;
                text-align: center;
            }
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
        <a href="queue.php">Patient Queue</a>
        <a href="dashboard.php">Dashboard</a>
        <a href="../auth/logout.php">Logout</a>
    </div>
</div>

<div class="container">

    <div class="page-title">
        <h2>Manage Appointments</h2>
    </div>

    <?php if($msg): ?>
        <p class="success"><?= e($msg) ?></p>
    <?php endif; ?>

    <div class="card">
        <h3>Appointment List</h3>

        <div class="table-wrapper">
            <table class="appointment-table">
                <tr>
                    <th>No.</th>
                    <th>Patient</th>
                    <th>Student / Staff ID</th>
                    <th>Date</th>
                    <th>Time</th>
                    <th>Reason</th>
                    <th>Current Status</th>
                    <th style="text-align:center;">Action</th>
                </tr>

                <?php $no = 1; while($a = $apps->fetch_assoc()): ?>
                <tr>
                    <td><?= $no++ ?></td>

                    <td><?= e($a['full_name']) ?></td>

                    <td><?= e($a['student_staff_id']) ?></td>

                    <td><?= e($a['appointment_date']) ?></td>

                    <td><?= e($a['appointment_time']) ?></td>

                    <td><?= e($a['reason']) ?></td>

                    <td>
                        <span class="status-badge status-<?= e($a['status']) ?>">
                            <?= e($a['status']) ?>
                        </span>
                    </td>

                    <td>
                        <form method="POST" class="action-form">
                            <input type="hidden" name="appointment_id" value="<?= $a['appointment_id'] ?>">

                            <select name="status" required>
                                <?php foreach(['pending','approved','completed','cancelled'] as $s): ?>
                                    <option value="<?= $s ?>" <?= $a['status'] == $s ? 'selected' : '' ?>>
                                        <?= ucfirst($s) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>

                            <button name="update">Save</button>

                            <a class="btn btn-danger"
                               href="delete_appointment.php?id=<?= $a['appointment_id'] ?>"
                               onclick="return confirm('Delete appointment?')">
                               Delete
                            </a>
                        </form>
                    </td>
                </tr>
                <?php endwhile; ?>

            </table>
        </div>
    </div>

</div>

</body>
</html>