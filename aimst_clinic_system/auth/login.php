<?php
session_start();
include '../config/db.php';

$default_id = "admin";
$default_password = "123456";
$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $username = trim($_POST['username']);
    $password = $_POST['password'];

    $stmt = $conn->prepare("SELECT * FROM users WHERE username=? AND account_status='active'");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $user = $stmt->get_result()->fetch_assoc();

    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['user_id'] = $user['user_id'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['role'] = $user['role'];

        if ($user['role'] == 'admin') header("Location: ../admin/dashboard.php");
        elseif ($user['role'] == 'doctor') header("Location: ../doctor/dashboard.php");
        elseif ($user['role'] == 'pharmacist') header("Location: ../pharmacist/dashboard.php");
        else header("Location: ../patient/dashboard.php");
        exit();
    } else {
        $message = "Invalid username or password.";
    }
}
?>
<!DOCTYPE html>
<html>
    <head>
        <title>AIMST Clinic Login</title>
        <link rel="stylesheet" href="../assets/css/style.css">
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
        <div class="login-box card">
            <h2>AIMST Clinic System</h2>
            <?php if($message): ?>
                <p class="error"><?= $message ?></p>
                    <?php endif; ?>
                    <form method="POST">
                        <label>Username</label><input name="username" required>
                        <label>Password</label><input type="password" name="password" required>
                        <div class="btn-center">
                            <button type="submit">Login</button>
                        </div>
                    </form>
                    <p style="text-align: center;">Patient? <a href="register.php">Register account</a></p>
        </div>
    </body>
</html>
