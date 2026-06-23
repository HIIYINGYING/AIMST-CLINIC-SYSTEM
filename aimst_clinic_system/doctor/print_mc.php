<?php
include '../config/db.php';
require_once '../includes/auth.php';
require_role('doctor');

$id = (int)$_GET['id'];

$mc = $conn->query("
    SELECT
        mc.*,
        p.full_name,
        p.student_staff_id,
        p.faculty,
        p.course,
        d.full_name AS doctor_full_name,
        d.specialization
    FROM medical_certificates mc
    JOIN patient_list p ON mc.patient_id = p.patient_id
    JOIN doctors_list d ON mc.doctor_id = d.doctor_id
    WHERE mc.mc_id = $id
")->fetch_assoc();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Print Medical Certificate</title>
    <link rel="stylesheet" href="../assets/css/style.css">

    <style>
        @page {
            size: A4;
            margin: 15mm;
        }

        body {
            background: white;
            font-family: Arial, sans-serif;
            color: #111827;
        }

        .mc {
            width: 180mm;
            margin: 0 auto;
            padding: 0;
            box-shadow: none;
        }

        .mc-header {
            display:flex;
            align-items:center;
            justify-content:center;
            gap:20px;
            margin-bottom:20px;
        }

        .receipt-logo{
            width:80px;
        }

        .mc-header h3{
            margin:5px 0;
        }

        .mc-header p{
            margin:0;
        }

        .mc-header h1 {
            margin: 0;
            color: #4b5563;
        }

        .mc-title {
            text-align: center;
            margin: 35px 0;
            font-size: 22px;
            text-decoration: underline;
        }

        .mc-content {
            font-size: 16px;
            line-height: 2;
            text-align: justify;
        }

        .signature {
            margin-top: 80px;
            width: 70mm;
            text-align: center;
        }

        .signature-line {
            border-top: 1px solid black;
            padding-top: 8px;
        }

        .print-btn {
            text-align: center;
            margin-top: 25px;
        }

        @media print {
            .print-btn {
                display: none;
            }
        }
    </style>
</head>

<body>


<body>

<div class="mc">

    <div class="mc-header">
        <img src="../assets/css/images.png" alt="AIMST Logo" class="receipt-logo">

        <div>
            <h1>AIMST UNIVERSITY</h1>
            <h3>AIMST Clinic System</h3>
            <p>Medical Certificate</p>
        </div>
    </div>

    <h2 class="mc-title">MEDICAL CERTIFICATE</h2>
    <div class="mc-content">
        <p>
            This is to certify that <b><?= e($mc['full_name']) ?></b>,
            Student/Staff ID <b><?= e($mc['student_staff_id']) ?></b>,
            from <b><?= e($mc['faculty']) ?></b>,
            course <b><?= e($mc['course']) ?></b>,
            has been examined at AIMST Clinic.
        </p>

        <p>
            The patient is diagnosed with <b><?= e($mc['diagnosis']) ?></b>
            and is advised to rest from
            <b><?= date('d/m/Y', strtotime($mc['start_date'])) ?></b>
            to
            <b><?= date('d/m/Y', strtotime($mc['end_date'])) ?></b>,
            for a total of <b><?= e($mc['total_days']) ?></b> day(s).
        </p>

        <p>
            Remarks: <?= e($mc['remarks']) ?>
        </p>
    </div>

    <div class="signature">
        <div class="signature-line">
            <?= e($mc['doctor_full_name']) ?><br>
            <?= e($mc['specialization']) ?><br>
            AIMST Clinic
        </div>
    </div>
</div>

<div class="print-btn">
    <button onclick="window.print()">Print MC</button>
    <button onclick="window.location.href='dashboard.php'">Back</button>
</div>

</body>
</html>