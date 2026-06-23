    <?php
    include '../config/db.php';
    require_once '../includes/auth.php';
    require_role('doctor');

    $uid = $_SESSION['user_id'];
    $doc = $conn->query("SELECT * FROM doctors_list WHERE user_id=$uid")->fetch_assoc();
    $msg = "";

    if(isset($_POST['create_mc'])){
        $start = new DateTime($_POST['start_date']);
        $end = new DateTime($_POST['end_date']);
        $days = $start->diff($end)->days + 1;

        $stmt = $conn->prepare("INSERT INTO medical_certificates
        (patient_id, doctor_id, diagnosis, start_date, end_date, total_days, remarks)
        VALUES (?,?,?,?,?,?,?)");

        $stmt->bind_param(
            "iisssis",
            $_POST['patient_id'],
            $doc['doctor_id'],
            $_POST['diagnosis'],
            $_POST['start_date'],
            $_POST['end_date'],
            $days,
            $_POST['remarks']
        );

        $stmt->execute();
        $mc_id = $conn->insert_id;

    header("Location: print_mc.php?id=".$mc_id);
    exit;
    }

    $patients = $conn->query("SELECT patient_id, full_name, student_staff_id FROM patient_list ORDER BY full_name");
    ?>

    <!DOCTYPE html>
    <html>
    <head>
        <title>Create Medical Certificate</title>
        <link rel="stylesheet" href="../assets/css/style.css">
    </head>
    <body>


    <div class="header">
        <div class="logo-section">
            <img src="../assets/css/images.png">
            <h2>AIMST Clinic System</h2>
        </div>
        <div>       
            <a href="dashboard.php">Dashboard</a>
            <a href="../auth/logout.php">Logout</a>
        </div>
    </div>

    <div class="container">
        <?php if($msg): ?><p class="success"><?= $msg ?></p><?php endif; ?>

        <div class="card">
            <h3>Medical Certificate Form</h3>

            <form method="POST">
                <label>Patient</label>
                <select name="patient_id" required>
                    <option value="">Select patient</option>
                    <?php while($p=$patients->fetch_assoc()): ?>
                        <option value="<?= $p['patient_id'] ?>">
                            <?= e($p['full_name']) ?> - <?= e($p['student_staff_id']) ?>
                        </option>
                    <?php endwhile; ?>
                </select>

                <label>Diagnosis / Reason</label>
                <input name="diagnosis" required>

                <label>Start Date</label>
                <input type="date" name="start_date" required>

                <label>End Date</label>
                <input type="date" name="end_date" required>

                <label>Remarks</label>
                <textarea name="remarks" placeholder="Recommended rest / follow-up details"></textarea>

                <button name="create_mc">Create MC</button>
            </form>
        </div>
    </div>

    </body>
    </html>