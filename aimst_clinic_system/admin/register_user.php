<?php 
include '../config/db.php'; 
require_once '../includes/auth.php'; 
require_role('admin');

$msg = "";

if(isset($_POST['create'])){

    $username = trim($_POST['username']);
    $password = $_POST['password'];
    $role = $_POST['role'];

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
        $msg = "Username already exists. Please choose another username.";
        $msgClass = "error";
    }
    else{
        $conn->begin_transaction();

        try{
            $hash = password_hash($password, PASSWORD_DEFAULT);

            $stmt = $conn->prepare("
                INSERT INTO users(username,password,role,account_status)
                VALUES(?,?,?,'active')
            ");
            $stmt->bind_param("sss", $username, $hash, $role);
            $stmt->execute();

            $uid = $conn->insert_id;

            if($role == 'admin'){
                $stmt = $conn->prepare("
                    INSERT INTO admin_list
                    (user_id, full_name, email, phone_number, gender)
                    VALUES (?, ?, ?, ?, ?)
                ");
                $stmt->bind_param(
                    "issss",
                    $uid,
                    $_POST['full_name'],
                    $_POST['email'],
                    $_POST['phone'],
                    $_POST['gender']
                );
                $stmt->execute();
            }

            if($role == 'doctor'){
                $stmt = $conn->prepare("
                    INSERT INTO doctors_list
                    (user_id, specialization, phone_number, full_name, qualification, email, gender)
                    VALUES (?, ?, ?, ?, ?, ?, ?)
                ");
                $stmt->bind_param(
                    "issssss",
                    $uid,
                    $_POST['specialization'],
                    $_POST['phone'],
                    $_POST['full_name'],
                    $_POST['qualification'],
                    $_POST['email'],
                    $_POST['gender']
                );
                $stmt->execute();
            }

            if($role == 'pharmacist'){
                $stmt = $conn->prepare("
                    INSERT INTO pharmacist_list
                    (user_id, full_name, qualification, email, phone_number, gender)
                    VALUES (?, ?, ?, ?, ?, ?)
                ");
                $stmt->bind_param(
                    "isssss",
                    $uid,
                    $_POST['full_name'],
                    $_POST['qualification'],
                    $_POST['email'],
                    $_POST['phone'],
                    $_POST['gender']
                );
                $stmt->execute();
            }

            if($role == 'patient'){
                $stmt = $conn->prepare("
                    INSERT INTO patient_list
                    (
                        user_id,
                        patient_type,
                        student_staff_id,
                        full_name,
                        gender,
                        date_of_birth,
                        faculty,
                        course,
                        department,
                        position,
                        email,
                        phone_number,
                        address,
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
                    $_POST['patient_type'],
                    $_POST['student_staff_id'],
                    $_POST['full_name'],
                    $_POST['gender'],
                    $_POST['dob'],
                    $_POST['faculty'],
                    $_POST['course'],
                    $_POST['department'],
                    $_POST['position'],
                    $_POST['email'],
                    $_POST['phone'],
                    $_POST['address'],
                    $_POST['blood_group'],
                    $_POST['allergies'],
                    $_POST['chronic_disease'],
                    $_POST['emergency_name'],
                    $_POST['emergency_phone']
                );

                $stmt->execute();
            }

            $conn->commit();
            $msg = "User registered successfully.";
            $msgClass = "success";

        }catch(Exception $e){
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
<title>Register User</title>
<link rel="stylesheet" href="../assets/css/style.css">

<style>
.user-form{
    display:grid;
    grid-template-columns:repeat(3,1fr);
    gap:18px;
}

.form-group{
    display:flex;
    flex-direction:column;
}

.form-group.full{
    grid-column:1/-1;
}

.form-group label{
    font-weight:600;
    font-size:14px;
    margin-bottom:6px;
    color:#334155;
}

.form-group input,
.form-group select,
.form-group textarea{
    margin-bottom:0;
}

.role-section{
    display:none;
    grid-column:1/-1;
    background:#f8fafc;
    padding:20px;
    border-radius:14px;
    border:1px solid #e5e7eb;
}

.section-grid{
    display:grid;
    grid-template-columns:repeat(3,1fr);
    gap:16px;
}

.section-title{
    grid-column:1/-1;
    color:#0891b2;
    border-bottom:2px solid #e2e8f0;
    padding-bottom:8px;
    margin:10px 0 5px;
}

.button-area{
    grid-column:1/-1;
    display:flex;
    justify-content:flex-end;
    gap:12px;
    margin-top:10px;
}

@media(max-width:900px){
    .user-form,
    .section-grid{
        grid-template-columns:1fr;
    }
}
</style>

<script>
function showFields(){
    let role = document.getElementById("role").value;
    let patientType = document.getElementById("patient_type")?.value;

    document.querySelectorAll(".role-section").forEach(section => {
        section.style.display = "none";
    });

    if(role === "doctor"){
        document.getElementById("doctorFields").style.display = "block";
    }

    if(role === "pharmacist"){
        document.getElementById("pharmacistFields").style.display = "block";
    }

    if(role === "patient"){
        document.getElementById("patientFields").style.display = "block";

        document.getElementById("studentFields").style.display =
            patientType === "student" ? "block" : "none";

        document.getElementById("staffFields").style.display =
            patientType === "staff" ? "block" : "none";
    }
}
</script>
</head>

<body onload="showFields()">

<div class="header">
    <div class="logo-section">
        <img src="../assets/css/images.png" alt="AIMST Logo">
        <h2>AIMST Clinic System</h2>
    </div>
    <div>
        <a href="view_users.php">View Users</a>
        <a href="dashboard.php">Dashboard</a>
        <a href="../auth/logout.php">Logout</a>
    </div>
</div>

<div class="container">
    <div class="page-title">
        <h2>Patient List</h2>
    </div>


<?php if($msg): ?>
    <p class="<?= $msgClass ?>"><?= $msg ?></p>
<?php endif; ?>

<div class="card">
<h3>Register New User</h3>

<form method="POST" class="user-form">

    <h3 class="section-title">Account Information</h3>

    <div class="form-group">
        <label>Username</label>
        <input name="username" required>
    </div>

    <div class="form-group">
        <label>Password</label>
        <input type="password" name="password" required>
    </div>

    <div class="form-group">
        <label>User Role</label>
        <select name="role" id="role" onchange="showFields()" required>
            <option value="admin">Admin</option>
            <option value="doctor">Doctor</option>
            <option value="pharmacist">Pharmacist</option>
            <option value="patient">Patient</option>
        </select>
    </div>

    <h3 class="section-title">Personal Information</h3>

    <div class="form-group">
        <label>Full Name</label>
        <input name="full_name">
    </div>

    <div class="form-group">
        <label>Gender</label>
        <select name="gender">
            <option value="">Select Gender</option>
            <option>Male</option>
            <option>Female</option>
        </select>
    </div>

    <div class="form-group">
        <label>Email</label>
        <input type="email" name="email">
    </div>

    <div class="form-group">
        <label>Phone Number</label>
        <input name="phone">
    </div>

    <div id="doctorFields" class="role-section">
        <h3 class="section-title">Doctor Information</h3>

        <div class="section-grid">
            <div class="form-group">
                <label>Specialization</label>
                <input name="specialization">
            </div>

            <div class="form-group">
                <label>Qualification</label>
                <input name="qualification">
            </div>
        </div>
    </div>

    <div id="pharmacistFields" class="role-section">
        <h3 class="section-title">Pharmacist Information</h3>

        <div class="section-grid">
            <div class="form-group">
                <label>Qualification</label>
                <input name="qualification">
            </div>
        </div>
    </div>

    <div id="patientFields" class="role-section">
        <h3 class="section-title">Patient Information</h3>

        <div class="section-grid">
            <div class="form-group">
                <label>Patient Type</label>
                <select name="patient_type" id="patient_type" onchange="showFields()">
                    <option value="student">Student</option>
                    <option value="staff">Staff</option>
                </select>
            </div>

            <div class="form-group">
                <label>Student / Staff ID</label>
                <input name="student_staff_id">
            </div>

            <div class="form-group">
                <label>Date of Birth</label>
                <input type="date" name="dob">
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
        </div>

        <div id="studentFields">
            <h3 class="section-title">Student Information</h3>

            <div class="section-grid">
                <div class="form-group">
                    <label>Faculty</label>
                    <input name="faculty">
                </div>

                <div class="form-group">
                    <label>Course</label>
                    <input name="course">
                </div>
            </div>
        </div>

        <div id="staffFields">
            <h3 class="section-title">Staff Information</h3>

            <div class="section-grid">
                <div class="form-group">
                    <label>Department</label>
                    <input name="department">
                </div>

                <div class="form-group">
                    <label>Position</label>
                    <input name="position">
                </div>
            </div>
        </div>

        <h3 class="section-title">Emergency Contact</h3>

        <div class="section-grid">
            <div class="form-group">
                <label>Emergency Contact Name</label>
                <input name="emergency_name">
            </div>

            <div class="form-group">
                <label>Emergency Contact Phone</label>
                <input name="emergency_phone">
            </div>

            <div class="form-group full">
                <label>Address</label>
                <textarea name="address"></textarea>
            </div>
        </div>
    </div>

    <div class="button-area">
        <a href="view_users.php" class="btn btn-secondary">View Users</a>
        <button name="create">Register User</button>
    </div>

</form>
</div>

</div>

</body>
</html>