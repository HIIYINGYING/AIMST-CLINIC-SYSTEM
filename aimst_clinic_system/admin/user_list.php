<?php

include '../config/db.php';
require_once '../includes/auth.php';
require_role('admin');

if(!isset($_GET['id']) || empty($_GET['id'])){
    header("Location: view_user.php");
    exit();
}

$id = (int)$_GET['id'];

$user = $conn->query("
    SELECT *
    FROM users
    WHERE user_id = $id
")->fetch_assoc();

if(!$user){
    die("User not found.");
}

$profile = null;

if($user['role'] == 'doctor'){

    $profile = $conn->query("
        SELECT *
        FROM doctors_list
        WHERE user_id = $id
    ")->fetch_assoc();
}

elseif($user['role'] == 'pharmacist'){

    $profile = $conn->query("
        SELECT *
        FROM pharmacist_list
        WHERE user_id = $id
    ")->fetch_assoc();
}

elseif($user['role'] == 'patient'){

    $profile = $conn->query("
        SELECT *
        FROM patient_list
        WHERE user_id = $id
    ")->fetch_assoc();
}
    
elseif($user['role'] == 'admin'){

    $profile = $conn->query("
        SELECT *
        FROM admin_list
        WHERE user_id = $id
    ")->fetch_assoc();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>User Profile</title>
    <link rel="stylesheet" href="../assets/css/style.css">

    <style>

        .profile-card{
            background:#fff;
            padding:25px;
            border-radius:15px;
            box-shadow:0 4px 15px rgba(0,0,0,.08);
            margin-bottom:20px;
        }

        .profile-title{
            color:#087c7c;
            margin-bottom:20px;
        }

        .profile-table{
            width:100%;
            border-collapse:collapse;
        }

        .profile-table th{
            width:250px;
            background:#f8fafc;
            text-align:left;
            padding:12px;
        }

        .profile-table td{
            padding:12px;
        }

        .profile-table th,
        .profile-table td{
            border:1px solid #e5e7eb;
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
        <a href="view_users.php">Back</a>
        <a href="dashboard.php">Dashboard</a>
        <a href="../auth/logout.php">Logout</a>
    </div>
</div>

<div class="container">
    <h2>User Profile</h2>

    <div class="profile-card">

        <h2 class="profile-title">
            Account Information
        </h2>

        <table class="profile-table">

            <tr>
                <th>User ID</th>
                <td><?= e($user['user_id']) ?></td>
            </tr>

            <tr>
                <th>Username</th>
                <td><?= e($user['username']) ?></td>
            </tr>

            <tr>
                <th>Role</th>
                <td><?= ucfirst(e($user['role'])) ?></td>
            </tr>

            <tr>
                <th>Account Status</th>
                <td><?= ucfirst(e($user['account_status'])) ?></td>
            </tr>

        </table>

    </div>

    <?php if($user['role'] == 'admin' && $profile): ?>

    <div class="profile-card">

        <h2 class="profile-title">
            Admin Information
        </h2>

        <table class="profile-table">

            <tr>
                <th>Full Name</th>
                <td><?= e($profile['full_name']) ?></td>
            </tr>

            <tr>
                <th>Email</th>
                <td><?= e($profile['email']) ?></td>
            </tr>

            <tr>
                <th>Phone Number</th>
                <td><?= e($profile['phone_number']) ?></td>
            </tr>

            <tr>
                <th>Gender</th>
                <td><?= e($profile['gender']) ?></td>
            </tr>

        </table>

    </div>

    <?php endif; ?>

    <?php if($user['role'] == 'doctor' && $profile): ?>

    <div class="profile-card">

        <h2 class="profile-title">
            Doctor Information
        </h2>

        <table class="profile-table">

            <tr>
                <th>Full Name</th>
                <td><?= e($profile['full_name']) ?></td>
            </tr>

            <tr>
                <th>Specialization</th>
                <td><?= e($profile['specialization']) ?></td>
            </tr>

            <tr>
                <th>Qualification</th>
                <td><?= e($profile['qualification']) ?></td>
            </tr>

            <tr>
                <th>Email</th>
                <td><?= e($profile['email']) ?></td>
            </tr>

            <tr>
                <th>Phone Number</th>
                <td><?= e($profile['phone_number']) ?></td>
            </tr>

            <tr>
                <th>Gender</th>
                <td><?= e($profile['gender']) ?></td>
            </tr>

        </table>

    </div>

    <?php endif; ?>

    <?php if($user['role'] == 'pharmacist' && $profile): ?>

    <div class="profile-card">

        <h2 class="profile-title">
            Pharmacist Information
        </h2>

        <table class="profile-table">

            <tr>
                <th>Full Name</th>
                <td><?= e($profile['full_name']) ?></td>
            </tr>

            <tr>
                <th>Qualification</th>
                <td><?= e($profile['qualification']) ?></td>
            </tr>

            <tr>
                <th>Email</th>
                <td><?= e($profile['email']) ?></td>
            </tr>

            <tr>
                <th>Phone Number</th>
                <td><?= e($profile['phone_number']) ?></td>
            </tr>

            <tr>
                <th>Gender</th>
                <td><?= e($profile['gender']) ?></td>
            </tr>

        </table>

    </div>

    <?php endif; ?>

    <?php if($user['role'] == 'patient' && $profile): ?>

    <div class="profile-card">

        <h2 class="profile-title">
            Patient Information
        </h2>

        <table class="profile-table">

            <tr><th>Full Name</th><td><?= e($profile['full_name']) ?></td></tr>
            <tr><th>Patient Type</th><td><?= e($profile['patient_type']) ?></td></tr>
            <tr><th>Student / Staff ID</th><td><?= e($profile['student_staff_id']) ?></td></tr>
            <tr><th>Gender</th><td><?= e($profile['gender']) ?></td></tr>
            <tr><th>Date of Birth</th><td><?= e($profile['date_of_birth']) ?></td></tr>

            <tr><th>Faculty</th><td><?= e($profile['faculty']) ?></td></tr>
            <tr><th>Course</th><td><?= e($profile['course']) ?></td></tr>
            <tr><th>Department</th><td><?= e($profile['department']) ?></td></tr>
            <tr><th>Position</th><td><?= e($profile['position']) ?></td></tr>

            <tr><th>Email</th><td><?= e($profile['email']) ?></td></tr>
            <tr><th>Phone Number</th><td><?= e($profile['phone_number']) ?></td></tr>
            <tr><th>Address</th><td><?= e($profile['address']) ?></td></tr>

            <tr><th>Blood Group</th><td><?= e($profile['blood_group']) ?></td></tr>
            <tr><th>Allergies</th><td><?= e($profile['allergies']) ?></td></tr>
            <tr><th>Chronic Disease</th><td><?= e($profile['chronic_disease']) ?></td></tr>

            <tr><th>Emergency Contact Name</th><td><?= e($profile['emergency_contact_name']) ?></td></tr>
            <tr><th>Emergency Contact Phone</th><td><?= e($profile['emergency_contact_phone']) ?></td></tr>

        </table>

    </div>

    <?php endif; ?>

</div>

</body>
</html>