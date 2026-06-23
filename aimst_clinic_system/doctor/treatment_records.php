<?php
include '../config/db.php';
require_once '../includes/auth.php';
require_role('doctor');

$records = $conn->query("
    SELECT
        mr.record_id,
        mr.visit_date,
        mr.diagnosis,
        mr.treatment_notes,

        p.full_name AS patient_name,
        p.student_staff_id,

        d.full_name AS doctor_name,

        m.medicine_name,
        pd.dosage,
        pd.quantity,
        pr.status AS prescription_status

    FROM medical_records mr

    JOIN patient_list p
        ON mr.patient_id = p.patient_id

    LEFT JOIN doctors_list d
        ON mr.doctor_id = d.doctor_id

    LEFT JOIN prescriptions pr
        ON mr.record_id = pr.record_id

    LEFT JOIN prescription_details pd
        ON pr.prescription_id = pd.prescription_id

    LEFT JOIN medicines m
        ON pd.medicine_id = m.medicine_id

    ORDER BY mr.visit_date DESC, mr.record_id DESC
");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Treatment Records</title>
    <link rel="stylesheet" href="../assets/css/style.css">

    <style>
        .table-wrapper {
            overflow-x: auto;
        }

        .record-card {
            background: white;
            border-radius: 16px;
            padding: 22px;
            margin-bottom: 20px;
            box-shadow: 0 8px 22px rgba(15,23,42,.08);
            border: 1px solid #e5e7eb;
        }

        .record-card h3 {
            color: #006d77;
            margin-top: 0;
            border-bottom: 2px solid #e5e7eb;
            padding-bottom: 10px;
        }

        .info-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 14px;
            margin-bottom: 15px;
        }

        .section-box {
            background: #f8fafc;
            padding: 14px;
            border-radius: 10px;
            margin-top: 12px;
        }

        .empty-msg {
            background: #fef3c7;
            color: #92400e;
            padding: 14px;
            border-radius: 10px;
        }

        @media(max-width: 768px){
            .info-grid {
                grid-template-columns: 1fr;
            }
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
        <a href="dashboard.php">Dashboard</a>
        <a href="../auth/logout.php">Logout</a>
    </div>
</div>

<div class="container">

    <h2>All Doctor Treatment Records</h2>

    <?php if($records->num_rows == 0): ?>

        <div class="empty-msg">
            No treatment records found.
        </div>

    <?php else: ?>

        <?php while($r = $records->fetch_assoc()): ?>

            <div class="record-card">

                <h3>Visit Date: <?= e($r['visit_date']) ?></h3>

                <div class="info-grid">
                    <p><b>Patient:</b><br><?= e($r['patient_name']) ?></p>
                    <p><b>Student / Staff ID:</b><br><?= e($r['student_staff_id']) ?></p>
                    <p><b>Doctor:</b><br><?= e($r['doctor_name']) ?></p>
                    <p><b>Record ID:</b><br>#<?= e($r['record_id']) ?></p>
                </div>

                <div class="section-box">
                    <b>Diagnosis:</b><br>
                    <?= nl2br(e($r['diagnosis'])) ?>
                </div>

                <div class="section-box">
                    <b>Treatment Plan:</b><br>
                    <?= nl2br(e($r['treatment_notes'])) ?>
                </div>

                <?php if(!empty($r['medicine_name'])): ?>
                    <div class="section-box">
                        <b>Prescription:</b><br><br>
                        <b>Medicine:</b> <?= e($r['medicine_name']) ?><br>
                        <b>Dosage:</b> <?= e($r['dosage']) ?><br>
                        <b>Quantity:</b> <?= e($r['quantity']) ?><br>
                        <b>Status:</b> <?= e($r['prescription_status']) ?>
                    </div>
                <?php endif; ?>

            </div>

        <?php endwhile; ?>

    <?php endif; ?>

</div>

</body>
</html>