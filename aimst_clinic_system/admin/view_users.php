<?php
include '../config/db.php';
require_once '../includes/auth.php';
require_role('admin');

$users = $conn->query("
    SELECT
        u.user_id,
        u.username,
        u.role,
        u.account_status,
        CASE
            WHEN u.role = 'admin' THEN a.full_name
            WHEN u.role = 'doctor' THEN d.full_name
            WHEN u.role = 'pharmacist' THEN p.full_name
        END AS full_name
    FROM users u
    LEFT JOIN admin_list a ON u.user_id = a.user_id
    LEFT JOIN doctors_list d ON u.user_id = d.user_id
    LEFT JOIN pharmacist_list p ON u.user_id = p.user_id
    WHERE u.role IN ('admin', 'doctor', 'pharmacist')
    ORDER BY u.user_id DESC
");
?>

<!DOCTYPE html>
<html>
<head>
    <title>View Staff Users</title>
    <link rel="stylesheet" href="../assets/css/style.css">

    <style>
        .table-wrapper {
            width: 100%;
            overflow-x: auto;
        }

        .role-badge,
        .status-badge {
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 13px;
            font-weight: 600;
            text-transform: capitalize;
            display: inline-block;
        }

        .role-doctor {
            background: #dcfce7;
            color: #166534;
        }

        .role-pharmacist {
            background: #fef3c7;
            color: #92400e;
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
        <a href="register_user.php">Register User</a>
        <a href="patient_list.php">Patient List</a>
        <a href="dashboard.php">Dashboard</a>
        <a href="../auth/logout.php">Logout</a>
    </div>
</div>

<div class="container">
    <h2>View Staff Users</h2>
    <div class="card">
        <h3>Doctor and Pharmacist List</h3>

        <div class="table-wrapper">
            <table>
                <tr>
                    <th>ID</th>
                    <th>Full Name</th>
                    <th>Username</th>
                    <th>Role</th>
                    <th>Status</th>
                    <th style="text-align:center;">Action</th>
                </tr>

                <?php while($u = $users->fetch_assoc()): ?>
                <tr>
                    <td><?= e($u['user_id']) ?></td>
                    <td><?= e($u['full_name']) ?></td>
                    <td><?= e($u['username']) ?></td>
                    <td>
                        <span class="role-badge role-<?= e($u['role']) ?>">
                            <?= e($u['role']) ?>
                        </span>
                    </td>
                    <td>
                        <span class="status-badge status-<?= e($u['account_status']) ?>">
                            <?= e($u['account_status']) ?>
                        </span>
                    </td>
                    <td> 
                    <a class="btn"
                    href="user_list.php?id=<?= $u['user_id'] ?>">
                    View
                    </a>

                    <a class="btn btn-secondary"
                    href="update_user.php?id=<?= $u['user_id'] ?>">
                    Update
                    </a>

                    <a class="btn btn-danger"
                    href="delete_user.php?id=<?= $u['user_id'] ?>"
                    onclick="return confirm('Delete this user account?')">
                    Delete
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