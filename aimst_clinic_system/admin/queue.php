<?php
include '../config/db.php';
require_once '../includes/auth.php';
require_role('admin');

date_default_timezone_set('Asia/Kuala_Lumpur');

$msg = "";
$date = $_GET['date'] ?? date('Y-m-d');

/* Add walk-in patient to queue */
if(isset($_POST['walkin'])){

    $patient_id = (int)$_POST['patient_id'];
    $reason = trim($_POST['reason']);
    $today = date('Y-m-d');
    $time = date('H:i:s');

    if($patient_id <= 0){
        $msg = "Please select a patient.";
    } 
    else {
        $queue_no = $conn->query("
            SELECT COALESCE(MAX(queue_no),0)+1 AS next_no
            FROM appointments
            WHERE appointment_date='$today'
        ")->fetch_assoc()['next_no'];

        $stmt = $conn->prepare("
            INSERT INTO appointments
            (
                patient_id,
                appointment_date,
                appointment_time,
                reason,
                status,
                queue_no,
                queue_status
            )
            VALUES
            (
                ?, ?, ?, ?, 'approved', ?, 'waiting'
            )
        ");

        $stmt->bind_param(
            "isssi",
            $patient_id,
            $today,
            $time,
            $reason,
            $queue_no
        );

        $stmt->execute();

        $msg = "Walk-in patient added to queue successfully.";
        $date = $today;
    }
}

/* Queue existing appointment */
if(isset($_GET['queue'])){

    $id = (int)$_GET['queue'];

    $queue_no = $conn->query("
        SELECT COALESCE(MAX(queue_no),0)+1 AS next_no
        FROM appointments
        WHERE appointment_date='$date'
    ")->fetch_assoc()['next_no'];

    $stmt = $conn->prepare("
        UPDATE appointments
        SET queue_no=?,
            queue_status='waiting'
        WHERE appointment_id=?
    ");

    $stmt->bind_param("ii", $queue_no, $id);
    $stmt->execute();

    $msg = "Patient queued successfully.";
}

/* Cancel queue */
if(isset($_GET['cancel'])){

    $id = (int)$_GET['cancel'];

    $stmt = $conn->prepare("
        UPDATE appointments
        SET queue_status='cancelled'
        WHERE appointment_id=?
    ");

    $stmt->bind_param("i", $id);
    $stmt->execute();

    $msg = "Queue cancelled successfully.";
}

/* Patient list for custom search */
$patientsResult = $conn->query("
    SELECT patient_id, full_name, student_staff_id
    FROM patient_list
    ORDER BY full_name ASC
");

$patientArray = [];
while($p = $patientsResult->fetch_assoc()){
    $patientArray[] = $p;
}

/* Queue list */
$apps = $conn->query("
    SELECT 
        a.*,
        p.full_name,
        p.student_staff_id
    FROM appointments a
    JOIN patient_list p ON a.patient_id = p.patient_id
    WHERE a.appointment_date = '$date'
    ORDER BY 
        CASE WHEN a.queue_no IS NULL THEN 1 ELSE 0 END,
        a.queue_no ASC,
        a.appointment_time ASC
");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Patient Queue</title>
    <link rel="stylesheet" href="../assets/css/style.css">

    <style>
        .table-wrapper {
            overflow-x: auto;
        }

        .status-badge {
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 13px;
            font-weight: 600;
            text-transform: capitalize;
            display: inline-block;
        }

        .status-waiting {
            background: #fef3c7;
            color: #92400e;
        }

        .status-called {
            background: #dbeafe;
            color: #1e40af;
        }

        .status-completed {
            background: #dcfce7;
            color: #166534;
        }

        .status-cancelled {
            background: #fee2e2;
            color: #991b1b;
        }

        .queue-no {
            font-size: 18px;
            font-weight: bold;
            color: #006d77;
        }

        .action-area {
            display: flex;
            gap: 8px;
            flex-wrap: wrap;
        }

        .patient-search-wrap {
            position: relative;
            grid-column: 1 / -1;
        }

        .patient-results {
            position: absolute;
            top: 78px;
            left: 0;
            right: 0;
            z-index: 999;
            background: #fff;
            border: 1px solid #cbd5e1;
            border-radius: 10px;
            display: none;
            max-height: 220px;
            overflow-y: auto;
            box-shadow: 0 8px 20px rgba(0,0,0,.08);
        }

        .patient-item {
            padding: 12px 14px;
            cursor: pointer;
            border-bottom: 1px solid #e5e7eb;
        }

        .patient-item:hover {
            background: #e0f2fe;
        }

        .selected-patient {
            margin-top: 8px;
            color: #006d77;
            font-weight: 600;
            display: none;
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
        <a href="appointments.php">Appointments</a>
        <a href="dashboard.php">Dashboard</a>
        <a href="../auth/logout.php">Logout</a>
    </div>
</div>

<div class="container">

    <h2>Patient Queue</h2>

    <?php if($msg): ?>
        <p class="success"><?= e($msg) ?></p>
    <?php endif; ?>

    <div class="card">
        <h3>Add Walk-In Patient</h3>

        <form method="POST" class="grid">

            <div class="patient-search-wrap">
                <label>Search Patient</label>

                <input
                    type="text"
                    id="patientSearch"
                    placeholder="Type patient name or student/staff ID..."
                    autocomplete="off">

                <input type="hidden" name="patient_id" id="patient_id">

                <div id="patientResults" class="patient-results"></div>

                <div id="selectedPatient" class="selected-patient"></div>
            </div>

            <div style="grid-column:1/-1">
                <label>Reason</label>
                <input
                    type="text"
                    name="reason"
                    placeholder="Enter walk-in reason"
                    required>
            </div>

            <div>
                <button name="walkin">
                    Add To Queue
                </button>
            </div>

        </form>
    </div>

    <div class="card">
        <h3>View Queue by Date</h3>

        <form method="GET" class="grid">
            <div>
                <label>Select Date</label>
                <input type="date" name="date" value="<?= e($date) ?>">
            </div>

            <div>
                <label>&nbsp;</label>
                <button>Search</button>
            </div>
        </form>
    </div>

    <div class="card">
        <h3>Queue List</h3>

        <div class="table-wrapper">
            <table>
                <tr>
                    <th>Queue No.</th>
                    <th>Patient</th>
                    <th>Student / Staff ID</th>
                    <th>Date</th>
                    <th>Time</th>
                    <th>Reason</th>
                    <th>Appointment Status</th>
                    <th>Queue Status</th>
                    <th>Action</th>
                </tr>

                <?php while($a = $apps->fetch_assoc()): ?>
                <tr>
                    <td>
                        <?php if(!empty($a['queue_no'])): ?>
                            <span class="queue-no">Q<?= e($a['queue_no']) ?></span>
                        <?php else: ?>
                            -
                        <?php endif; ?>
                    </td>

                    <td><?= e($a['full_name']) ?></td>
                    <td><?= e($a['student_staff_id']) ?></td>
                    <td><?= e($a['appointment_date']) ?></td>
                    <td><?= e($a['appointment_time']) ?></td>
                    <td><?= e($a['reason']) ?></td>
                    <td><?= e($a['status']) ?></td>

                    <td>
                        <span class="status-badge status-<?= e($a['queue_status'] ?? 'waiting') ?>">
                            <?= e($a['queue_status'] ?? 'waiting') ?>
                        </span>
                    </td>

                    <td>
                        <div class="action-area">

                            <?php if(empty($a['queue_no'])): ?>
                                <a class="btn"
                                   href="?date=<?= e($date) ?>&queue=<?= $a['appointment_id'] ?>">
                                   Queue
                                </a>
                            <?php endif; ?>

                            <?php if(($a['queue_status'] ?? '') != 'cancelled' && !empty($a['queue_no'])): ?>
                                <a class="btn btn-danger"
                                   href="?date=<?= e($date) ?>&cancel=<?= $a['appointment_id'] ?>"
                                   onclick="return confirm('Cancel this queue?')">
                                   Cancel Queue
                                </a>
                            <?php endif; ?>

                        </div>
                    </td>
                </tr>
                <?php endwhile; ?>

            </table>
        </div>
    </div>

</div>

<script>
const patients = [
<?php foreach($patientArray as $p): ?>
{
    id: "<?= e($p['patient_id']) ?>",
    name: "<?= e($p['full_name']) ?>",
    studentId: "<?= e($p['student_staff_id']) ?>"
},
<?php endforeach; ?>
];

const searchInput = document.getElementById("patientSearch");
const patientIdInput = document.getElementById("patient_id");
const resultsBox = document.getElementById("patientResults");
const selectedPatient = document.getElementById("selectedPatient");

searchInput.addEventListener("keyup", function(){

    const keyword = this.value.toLowerCase().trim();

    resultsBox.innerHTML = "";
    patientIdInput.value = "";
    selectedPatient.style.display = "none";

    if(keyword.length < 1){
        resultsBox.style.display = "none";
        return;
    }

    const filtered = patients.filter(function(p){
        return p.name.toLowerCase().includes(keyword) ||
               p.studentId.toLowerCase().includes(keyword);
    });

    filtered.forEach(function(p){

        const div = document.createElement("div");
        div.className = "patient-item";
        div.textContent = p.name + " (" + p.studentId + ")";

        div.onclick = function(){
            searchInput.value = p.name + " (" + p.studentId + ")";
            patientIdInput.value = p.id;

            selectedPatient.innerHTML = "Selected: " + p.name + " (" + p.studentId + ")";
            selectedPatient.style.display = "block";

            resultsBox.style.display = "none";
        };

        resultsBox.appendChild(div);
    });

    resultsBox.style.display = filtered.length ? "block" : "none";
});
</script>

</body>
</html>