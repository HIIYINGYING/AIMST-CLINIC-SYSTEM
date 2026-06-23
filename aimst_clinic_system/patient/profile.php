<?php
include '../config/db.php';
require_once '../includes/auth.php';
require_role('patient');

$uid = $_SESSION['user_id'];

$patient = $conn->query("
    SELECT p.*, u.username, u.account_status
    FROM patient_list p
    JOIN users u ON p.user_id = u.user_id
    WHERE p.user_id = $uid
")->fetch_assoc();
?>

<!DOCTYPE html>
<html>
<head>
    <title>My Profile</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>

<body>

<div class="header">
    <div class="logo-section">
        <img src="../assets/css/images.png" alt="AIMST Logo">
        <h2>AIMST Clinic System</h2>
    </div>
    <div>
        <a href="edit_profile.php">Update Profile</a>
        <a href="dashboard.php">Dashboard</a>
        <a href="../auth/logout.php">Logout</a>
    </div>
</div>

<div class="container card">
    <div><h2>My Profile</h2></div>

    <table>
        <tr><th>Username</th><td><?= e($patient['username']) ?></td></tr>
        <tr><th>Account Status</th><td><?= e($patient['account_status']) ?></td></tr>
        <tr><th>Full Name</th><td><?= e($patient['full_name']) ?></td></tr>
        <tr><th>Patient Type</th><td><?= e($patient['patient_type']) ?></td></tr>
        <tr><th>Student/Staff ID</th><td><?= e($patient['student_staff_id']) ?></td></tr>
        <tr><th>Gender</th><td><?= e($patient['gender']) ?></td></tr>
        <tr><th>Date of Birth</th><td><?= e($patient['date_of_birth']) ?></td></tr>
        <tr><th>Faculty</th><td><?= e($patient['faculty']) ?></td></tr>
        <tr><th>Course</th><td><?= e($patient['course']) ?></td></tr>
        <tr><th>Department</th><td><?= e($patient['department']) ?></td></tr>
        <tr><th>Position</th><td><?= e($patient['position']) ?></td></tr>
        <tr><th>Email</th><td><?= e($patient['email']) ?></td></tr>
        <tr><th>Phone</th><td><?= e($patient['phone_number']) ?></td></tr>
        <tr><th>Address</th><td><?= e($patient['address']) ?></td></tr>
        <tr><th>Blood Group</th><td><?= e($patient['blood_group']) ?></td></tr>
        <tr><th>Allergies</th><td><?= e($patient['allergies']) ?></td></tr>
        <tr><th>Chronic Disease</th><td><?= e($patient['chronic_disease']) ?></td></tr>
        <tr><th>Emergency Contact Name</th><td><?= e($patient['emergency_contact_name']) ?></td></tr>
        <tr><th>Emergency Contact Phone</th><td><?= e($patient['emergency_contact_phone']) ?></td></tr>
    </table>

</div>

</body>
</html>