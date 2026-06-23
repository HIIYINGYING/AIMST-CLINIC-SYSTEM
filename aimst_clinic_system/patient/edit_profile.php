<?php
include '../config/db.php';
require_once '../includes/auth.php';
require_role('patient');

$uid = $_SESSION['user_id'];
$msg = "";

$patient = $conn->query("SELECT * FROM patient_list WHERE user_id=$uid")->fetch_assoc();

if(isset($_POST['update'])){
    $stmt = $conn->prepare("
        UPDATE patient_list SET
        phone_number=?,
        email=?,
        address=?,
        faculty=?,
        course=?,
        department=?,
        position=?,
        blood_group=?,
        allergies=?,
        chronic_disease=?,
        emergency_contact_name=?,
        emergency_contact_phone=?
        WHERE user_id=?
    ");

    $stmt->bind_param(
        "ssssssssssssi",
        $_POST['phone'],
        $_POST['email'],
        $_POST['address'],
        $_POST['faculty'],
        $_POST['course'],
        $_POST['department'],
        $_POST['position'],
        $_POST['blood_group'],
        $_POST['allergies'],
        $_POST['chronic_disease'],
        $_POST['emergency_contact_name'],
        $_POST['emergency_contact_phone'],
        $uid
    );

    $stmt->execute();
    $msg = "Profile updated successfully.";

    $patient = $conn->query("SELECT * FROM patient_list WHERE user_id=$uid")->fetch_assoc();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Update Profile</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>

<body>

<div class="header">
    <div class="logo-section">
        <img src="../assets/css/images.png" alt="AIMST Logo">
        <h2>AIMST Clinic System</h2>
    </div>
    <div>
        <a href="profile.php">My Profile</a>
        <a href="dashboard.php">Dashboard</a>
        <a href="../auth/logout.php">Logout</a>
    </div>
</div>

<div class="container">
    <div><h2>Update Profile</h2></div>
<?php if($msg): ?>
    <p class="success"><?= $msg ?></p>
<?php endif; ?>

<div class="card">
<form method="POST">

    <div class="card">
        <h3>Contact Information</h3>

        <div class="grid">
            <div>
                <label>Phone Number</label>
                <input type="text" name="phone"
                       value="<?= e($patient['phone_number']) ?>">
            </div>

            <div>
                <label>Email Address</label>
                <input type="email" name="email"
                       value="<?= e($patient['email']) ?>">
            </div>

            <div style="grid-column:1/-1">
                <label>Address</label>
                <textarea name="address"><?= e($patient['address']) ?></textarea>
            </div>
        </div>
    </div>

    <div class="card">
        <h3>Academic / Staff Information</h3>

        <div class="grid">
            <div>
                <label>Faculty</label>
                <input type="text" name="faculty"
                       value="<?= e($patient['faculty']) ?>">
            </div>

            <div>
                <label>Course</label>
                <input type="text" name="course"
                       value="<?= e($patient['course']) ?>">
            </div>

            <div>
                <label>Department</label>
                <input type="text" name="department"
                       value="<?= e($patient['department']) ?>">
            </div>

            <div>
                <label>Position</label>
                <input type="text" name="position"
                       value="<?= e($patient['position']) ?>">
            </div>
        </div>
    </div>

    <div class="card">
        <h3>Medical Information</h3>

        <div class="grid">
            <div>
                <label>Blood Group</label>
                <input type="text" name="blood_group"
                       value="<?= e($patient['blood_group']) ?>">
            </div>

            <div>
                <label>Allergies</label>
                <input type="text" name="allergies"
                       value="<?= e($patient['allergies']) ?>">
            </div>

            <div style="grid-column:1/-1">
                <label>Chronic Disease</label>
                <textarea name="chronic_disease"><?= e($patient['chronic_disease']) ?></textarea>
            </div>
        </div>
    </div>

    <div class="card">
        <h3>Emergency Contact</h3>

        <div class="grid">
            <div>
                <label>Emergency Contact Name</label>
                <input type="text"
                       name="emergency_contact_name"
                       value="<?= e($patient['emergency_contact_name']) ?>">
            </div>

            <div>
                <label>Emergency Contact Phone</label>
                <input type="text"
                       name="emergency_contact_phone"
                       value="<?= e($patient['emergency_contact_phone']) ?>">
            </div>
        </div>
    </div>

    <div style="text-align:right">
        <button type="submit" name="update" class="btn">
            Update Profile
        </button>
    </div>

</form>
</div>

</div>

</body>
</html>