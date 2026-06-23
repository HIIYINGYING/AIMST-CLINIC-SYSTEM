<?php
include '../config/db.php';

$msg = "";
$msgClass = "";

if($_SERVER['REQUEST_METHOD'] === 'POST'){

    $username = trim($_POST['username']);
    $password = $_POST['password'];
    $role = 'patient';

    $patient_type = $_POST['patient_type'];

    $faculty = null;
    $course = null;
    $department = null;
    $position = null;

    if($patient_type == 'student'){
        $faculty = $_POST['faculty'];
        $course = $_POST['course'];
    }

    if($patient_type == 'staff'){
        $department = $_POST['department'];
        $position = $_POST['position'];
    }

    $check = $conn->prepare("SELECT user_id FROM users WHERE username=?");
    $check->bind_param("s", $username);
    $check->execute();

    if(empty($username)){
        $msg = "Username is required.";
        $msgClass = "error";
    }
    elseif(strlen($password) < 6){
        $msg = "Password must be at least 6 characters.";
        $msgClass = "error";
    }
    elseif($check->get_result()->num_rows > 0){
        $msg = "Username already exists.";
        $msgClass = "error";
    }
    else{
        $hash = password_hash($password, PASSWORD_DEFAULT);

        $conn->begin_transaction();

        try{
            $stmt = $conn->prepare("
                INSERT INTO users(username, password, role, account_status)
                VALUES(?,?,?, 'active')
            ");

            $stmt->bind_param("sss", $username, $hash, $role);
            $stmt->execute();

            $uid = $conn->insert_id;

            $stmt = $conn->prepare("
                INSERT INTO patient_list
                (
                    user_id,
                    full_name,
                    gender,
                    date_of_birth,
                    phone_number,
                    email,
                    address,
                    student_staff_id,
                    faculty,
                    course,
                    patient_type,
                    department,
                    position,
                    blood_group,
                    allergies,
                    chronic_disease,
                    emergency_contact_name,
                    emergency_contact_phone
                )
                VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)
            ");

            $stmt->bind_param(
                "isssssssssssssssss",
                $uid,
                $_POST['full_name'],
                $_POST['gender'],
                $_POST['dob'],
                $_POST['phone'],
                $_POST['email'],
                $_POST['address'],
                $_POST['student_staff_id'],
                $faculty,
                $course,
                $patient_type,
                $department,
                $position,
                $_POST['blood_group'],
                $_POST['allergies'],
                $_POST['chronic_disease'],
                $_POST['emergency_contact_name'],
                $_POST['emergency_contact_phone']
            );

            $stmt->execute();
            $conn->commit();

            $msg = "Registration successful. You can login now.";
            $msgClass = "success";

        } catch(Exception $e){
            $conn->rollback();
            $msg = "Registration failed: " . $e->getMessage();
            $msgClass = "error";
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Patient Registration</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="register.css">
</head>

<body>

<div class="header">
    <div class="logo-section">
        <img src="../assets/css/images.png" alt="AIMST Logo">
        <div>
            <h2>AIMST Clinic System</h2>
        </div>
    </div>
</div>

<div class="register-wrapper">
    <div class="register-card">

        <div class="register-header">
            <h2>Patient Registration</h2>
            <p>Create your AIMST Clinic patient account</p>
        </div>

        <?php if($msg): ?>
            <p class="<?= $msgClass ?>"><?= $msg ?></p>
        <?php endif; ?>

        <form method="POST" class="register-form">

            <div class="form-group">
                <label>Username</label>
                <input name="username" required>
            </div>

            <div class="form-group">
                <label>Password</label>
                <input type="password" name="password" required>
            </div>

            <div class="form-group full">
                <label>Full Name</label>
                <input name="full_name" required>
            </div>

            <div class="form-group">
                <label>Patient Type</label>
                <select name="patient_type" id="patientType" required>
                    <option value="">Select Type</option>
                    <option value="student">Student</option>
                    <option value="staff">Staff</option>
                </select>
            </div>

            <div class="form-group">
                <label>Student / Staff ID</label>
                <input name="student_staff_id" required>
            </div>

            <div class="form-group">
                <label>Gender</label>
                <select name="gender" required>
                    <option value="">Select Gender</option>
                    <option>Male</option>
                    <option>Female</option>
                </select>
            </div>

            <div class="form-group">
                <label>Date of Birth</label>
                <input type="date" name="dob">
            </div>

            <div class="form-group">
                <label>Phone Number</label>
                <input name="phone">
            </div>

            <div class="form-group">
                <label>Email</label>
                <input type="email" name="email">
            </div>

            <div class="form-group" id="facultyGroup">
                <label>Faculty</label>
                <input name="faculty">
            </div>

            <div class="form-group" id="courseGroup">
                <label>Course</label>
                <input name="course">
            </div>

            <div class="form-group" id="departmentGroup">
                <label>Department</label>
                <input name="department">
            </div>

            <div class="form-group" id="positionGroup">
                <label>Position</label>
                <input name="position">
            </div>

            <div class="form-group">
                <label>Blood Group</label>
                <input name="blood_group" placeholder="A+, B+, AB+, O+">
            </div>

            <div class="form-group">
                <label>Allergies</label>
                <input name="allergies">
            </div>

            <div class="form-group">
                <label>Chronic Disease</label>
                <input name="chronic_disease">
            </div>

            <div class="form-group">
                <label>Emergency Contact Name</label>
                <input name="emergency_contact_name">
            </div>

            <div class="form-group">
                <label>Emergency Contact Phone</label>
                <input name="emergency_contact_phone">
            </div>

            <div class="form-group full">
                <label>Address</label>
                <textarea name="address"></textarea>
            </div>

            <div class="button-row">
                <a class="btn btn-secondary" href="login.php">Back to Login</a>
                <button type="submit">Register</button>
            </div>

        </form>

    </div>
</div>

<script>
const patientType = document.getElementById('patientType');

const facultyGroup = document.getElementById('facultyGroup');
const courseGroup = document.getElementById('courseGroup');
const departmentGroup = document.getElementById('departmentGroup');
const positionGroup = document.getElementById('positionGroup');

patientType.addEventListener('change', function(){

    if(this.value === 'student'){

        facultyGroup.style.display = 'block';
        courseGroup.style.display = 'block';

        departmentGroup.style.display = 'none';
        positionGroup.style.display = 'none';

    }
    else if(this.value === 'staff'){

        facultyGroup.style.display = 'none';
        courseGroup.style.display = 'none';

        departmentGroup.style.display = 'block';
        positionGroup.style.display = 'block';

    }
    else{

        facultyGroup.style.display = 'none';
        courseGroup.style.display = 'none';

        departmentGroup.style.display = 'none';
        positionGroup.style.display = 'none';

    }

});

patientType.dispatchEvent(new Event('change'));
</script>

</body>
</html>