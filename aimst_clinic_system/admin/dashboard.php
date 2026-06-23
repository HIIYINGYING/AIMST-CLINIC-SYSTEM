<?php
include '../config/db.php';
require_once '../includes/auth.php';
require_role('admin');

$users = $conn->query("SELECT COUNT(*) c FROM users")->fetch_assoc()['c'];
$patients = $conn->query("SELECT COUNT(*) c FROM patient_list")->fetch_assoc()['c'];
$apps = $conn->query("SELECT COUNT(*) c FROM appointments")->fetch_assoc()['c'];
$revenue = $conn->query("SELECT COALESCE(SUM(amount),0) c FROM payments")->fetch_assoc()['c'];

$recentAppointments = $conn->query("
    SELECT a.*, p.full_name
    FROM appointments a
    JOIN patient_list p ON a.patient_id = p.patient_id
    ORDER BY a.appointment_id DESC
    LIMIT 5
");
?>

<!DOCTYPE html>
<html>
<head>
    <title>AIMST Clinic Admin Dashboard</title>
    <link rel="stylesheet" href="../assets/css/style.css">

    <style>

        .dashboard-header{
            margin-bottom:25px;
        }

        .dashboard-header h1{
            margin:0;
            color:#0f172a;
        }

        .dashboard-header p{
            color:#64748b;
        }

        .stats-grid{
            display:grid;
            grid-template-columns:repeat(auto-fit,minmax(240px,1fr));
            gap:20px;
            margin-bottom:30px;
        }

        .stat-card{
            background:white;
            border-radius:15px;
            padding:25px;
            box-shadow:0 5px 15px rgba(0,0,0,.08);
            border-left:5px solid #0891b2;
        }

        .stat-card h4{
            margin:0;
            color:#64748b;
            font-size:15px;
            text-align: center;
        }

        .stat-card h2{
            margin-top:10px;
            color:#0f172a;
            text-align: center;
        }

        .quick-grid{
            display:grid;
            grid-template-columns:repeat(auto-fit,minmax(220px,1fr));
            gap:15px;
            margin-bottom:30px;
        }

        .quick-card{
            background:white;
            padding:20px;
            border-radius:15px;
            text-align:center;
            box-shadow:0 5px 15px rgba(0,0,0,.08);
        }

        .quick-card h3{
            margin-top:0;
        }

        .quick-card .btn{
            width:100%;
        }

        .table-wrapper{
            overflow-x:auto;
        }

        .status{
            padding:5px 10px;
            border-radius:20px;
            font-size:12px;
            font-weight:bold;
        }

        .pending{
            background:#fef3c7;
            color:#92400e;
        }

        .approved{
            background:#dcfce7;
            color:#166534;
        }

        .completed{
            background:#dbeafe;
            color:#1e40af;
        }

    </style>

</head>

<body>

<div class="header">
    <div class="logo-section">
        <img src="../assets/css/images.png" alt="AIMST Logo">
        <h2>AIMST Clinic System</h2>
    </div>

    <div class="nav-links">
        <a href="queue.php">Queue</a>
        <a href="register_user.php">Users</a>
        <a href="patient_list.php">Patients</a>
        <a href="appointments.php">Appointments</a>
        <a href="billing.php">Billing</a>
        <a href="reports.php">Reports</a>
        <a href="../auth/logout.php">Logout</a>
    </div>
</div>

<div class="container">

    <div class="dashboard-header">
        <h1>Admin Dashboard</h1>
    </div>

    <div class="stats-grid">

        <div class="stat-card">
            <h4>Total Users</h4>
            <h2><?= $users ?></h2>
        </div>

        <div class="stat-card">
            <h4>Total Patients</h4>
            <h2><?= $patients ?></h2>
        </div>

        <div class="stat-card">
            <h4>Total Appointments</h4>
            <h2><?= $apps ?></h2>
        </div>

        <div class="stat-card">
            <h4>Total Revenue</h4>
            <h2>RM <?= number_format($revenue,2) ?></h2>
        </div>

    </div>

    <div class="card">

        <h3>Recent Appointments</h3>

        <div class="table-wrapper">

            <table>

                <tr>
                    <th>Patient</th>
                    <th>Date</th>
                    <th>Time</th>
                    <th>Status</th>
                </tr>

                <?php while($a = $recentAppointments->fetch_assoc()): ?>

                <tr>

                    <td><?= e($a['full_name']) ?></td>

                    <td><?= e($a['appointment_date']) ?></td>

                    <td><?= e($a['appointment_time']) ?></td>

                    <td>
                        <span class="status <?= strtolower($a['status']) ?>">
                            <?= e($a['status']) ?>
                        </span>
                    </td>

                </tr>

                <?php endwhile; ?>

            </table>

        </div>

    </div>

</div>

</body>
</html>