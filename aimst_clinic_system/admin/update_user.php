<?php
include '../config/db.php';
require_once '../includes/auth.php';
require_role('admin');

if(!isset($_GET['id'])){
    header("Location: view_users.php");
    exit();
}

$id = (int)$_GET['id'];
$msg = "";

$user = $conn->query("SELECT * FROM users WHERE user_id=$id")->fetch_assoc();

if(!$user){
    die("User not found.");
}

$profile = null;

if($user['role'] == 'admin'){
    $profile = $conn->query("SELECT * FROM admin_list WHERE user_id=$id")->fetch_assoc();
}
elseif($user['role'] == 'doctor'){
    $profile = $conn->query("SELECT * FROM doctors_list WHERE user_id=$id")->fetch_assoc();
}
elseif($user['role'] == 'pharmacist'){
    $profile = $conn->query("SELECT * FROM pharmacist_list WHERE user_id=$id")->fetch_assoc();
}

if(isset($_POST['update'])){

    $stmt = $conn->prepare("
        UPDATE users 
        SET username=?, account_status=?
        WHERE user_id=?
    ");
    $stmt->bind_param(
        "ssi",
        $_POST['username'],
        $_POST['account_status'],
        $id
    );
    $stmt->execute();

    if(!empty($_POST['password'])){
        $hash = password_hash($_POST['password'], PASSWORD_DEFAULT);

        $stmt = $conn->prepare("
            UPDATE users 
            SET password=?
            WHERE user_id=?
        ");
        $stmt->bind_param("si", $hash, $id);
        $stmt->execute();
    }

    if($user['role'] == 'admin'){
        $stmt = $conn->prepare("
            UPDATE admin_list SET
            full_name=?,
            email=?,
            phone_number=?,
            gender=?,
            position=?
            WHERE user_id=?
        ");
        $stmt->bind_param(
            "sssssi",
            $_POST['full_name'],
            $_POST['email'],
            $_POST['phone'],
            $_POST['gender'],
            $_POST['position'],
            $id
        );
        $stmt->execute();
    }

    if($user['role'] == 'doctor'){
        $stmt = $conn->prepare("
            UPDATE doctors_list SET
            full_name=?,
            specialization=?,
            qualification=?,
            email=?,
            phone_number=?,
            gender=?,
            room_number=?
            WHERE user_id=?
        ");
        $stmt->bind_param(
            "sssssssi",
            $_POST['full_name'],
            $_POST['specialization'],
            $_POST['qualification'],
            $_POST['email'],
            $_POST['phone'],
            $_POST['gender'],
            $_POST['room_number'],
            $id
        );
        $stmt->execute();
    }

    if($user['role'] == 'pharmacist'){
        $stmt = $conn->prepare("
            UPDATE pharmacist_list SET
            full_name=?,
            qualification=?,
            email=?,
            phone_number=?,
            gender=?
            WHERE user_id=?
        ");
        $stmt->bind_param(
            "sssssi",
            $_POST['full_name'],
            $_POST['qualification'],
            $_POST['email'],
            $_POST['phone'],
            $_POST['gender'],
            $id
        );
        $stmt->execute();
    }

    $msg = "User account updated successfully.";

    $user = $conn->query("SELECT * FROM users WHERE user_id=$id")->fetch_assoc();

    if($user['role'] == 'admin'){
        $profile = $conn->query("SELECT * FROM admin_list WHERE user_id=$id")->fetch_assoc();
    }
    elseif($user['role'] == 'doctor'){
        $profile = $conn->query("SELECT * FROM doctors_list WHERE user_id=$id")->fetch_assoc();
    }
    elseif($user['role'] == 'pharmacist'){
        $profile = $conn->query("SELECT * FROM pharmacist_list WHERE user_id=$id")->fetch_assoc();
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Update User Account</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>

<body>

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

    <h2>Update User Account</h2>

    <?php if($msg): ?>
        <p class="success"><?= $msg ?></p>
    <?php endif; ?>

    <form method="POST">

        <div class="card">
            <h3>Account Information</h3>

            <div class="grid">
                <div>
                    <label>Username</label>
                    <input type="text" name="username" value="<?= e($user['username']) ?>" required>
                </div>

                <div>
                    <label>Role</label>
                    <input type="text" value="<?= e(ucfirst($user['role'])) ?>" readonly>
                </div>

                <div>
                    <label>New Password</label>
                    <input type="password" name="password" placeholder="Leave blank to keep current password">
                </div>

                <div>
                    <label>Account Status</label>
                    <select name="account_status">
                        <option value="active" <?= $user['account_status']=='active'?'selected':'' ?>>Active</option>
                        <option value="inactive" <?= $user['account_status']=='inactive'?'selected':'' ?>>Inactive</option>
                    </select>
                </div>
            </div>
        </div>

        <?php if($profile): ?>

        <div class="card">
            <h3>Personal Information</h3>

            <div class="grid">
                <div>
                    <label>Full Name</label>
                    <input type="text" name="full_name" value="<?= e($profile['full_name'] ?? '') ?>">
                </div>

                <div>
                    <label>Gender</label>
                    <select name="gender">
                        <option value="">Select Gender</option>
                        <option value="Male" <?= ($profile['gender'] ?? '')=='Male'?'selected':'' ?>>Male</option>
                        <option value="Female" <?= ($profile['gender'] ?? '')=='Female'?'selected':'' ?>>Female</option>
                    </select>
                </div>

                <div>
                    <label>Email</label>
                    <input type="email" name="email" value="<?= e($profile['email'] ?? '') ?>">
                </div>

                <div>
                    <label>Phone Number</label>
                    <input type="text" name="phone" value="<?= e($profile['phone_number'] ?? '') ?>">
                </div>

                <?php if($user['role'] == 'admin'): ?>
                <div>
                    <label>Position</label>
                    <input type="text" name="position" value="<?= e($profile['position'] ?? '') ?>">
                </div>
                <?php endif; ?>
            </div>
        </div>

        <?php if($user['role'] == 'doctor'): ?>
        <div class="card">
            <h3>Doctor Information</h3>

            <div class="grid">
                <div>
                    <label>Specialization</label>
                    <input type="text" name="specialization" value="<?= e($profile['specialization']) ?>">
                </div>

                <div>
                    <label>Qualification</label>
                    <input type="text" name="qualification" value="<?= e($profile['qualification']) ?>">
                </div>
            </div>
        </div>
        <?php endif; ?>

        <?php if($user['role'] == 'pharmacist'): ?>
        <div class="card">
            <h3>Pharmacist Information</h3>

            <div class="grid">
                <div>
                    <label>Qualification</label>
                    <input type="text" name="qualification" value="<?= e($profile['qualification']) ?>">
                </div>
            </div>
        </div>
        <?php endif; ?>

        <?php endif; ?>

        <div style="text-align:right">
            <a href="view_users.php" class="btn btn-secondary">Back</a>
            <button type="submit" name="update" class="btn">Update User</button>
        </div>

    </form>

</div>

</body>
</html>