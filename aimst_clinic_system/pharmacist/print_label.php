<?php
include '../config/db.php';
require_once '../includes/auth.php';
require_role('pharmacist');

date_default_timezone_set('Asia/Kuala_Lumpur');

if(!isset($_GET['id'])){
    die("No prescription selected.");
}

$id = (int)$_GET['id'];

$label = $conn->query("
    SELECT 
        pr.prescription_id,
        p.full_name,
        p.student_staff_id,
        m.medicine_name,
        pd.dosage,
        pd.quantity
    FROM prescriptions pr
    JOIN medical_records mr ON pr.record_id = mr.record_id
    JOIN patient_list p ON mr.patient_id = p.patient_id
    JOIN prescription_details pd ON pr.prescription_id = pd.prescription_id
    JOIN medicines m ON pd.medicine_id = m.medicine_id
    WHERE pr.prescription_id = $id
")->fetch_assoc();

if(!$label){
    die("Prescription label not found.");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Medicine Label</title>

    <style>
        @page {
            size: 80mm 50mm;
            margin: 3mm;
        }

        body {
            font-family: Arial, sans-serif;
            background: white;
            margin: 0;
            color: #111;
        }

        .label {
            width: 74mm;
            min-height: 44mm;
            border: 1.5px solid #111;
            padding: 4mm;
            box-sizing: border-box;
        }

        .label-header {
            text-align: center;
            border-bottom: 1px solid #111;
            padding-bottom: 4px;
            margin-bottom: 6px;
        }

        .label-header h3 {
            margin: 0;
            font-size: 14px;
            letter-spacing: .5px;
        }

        .label-header p {
            margin: 2px 0 0;
            font-size: 10px;
        }

        .row {
            display: flex;
            justify-content: space-between;
            gap: 6px;
            font-size: 11px;
            margin: 3px 0;
        }

        .medicine {
            text-align: center;
            font-size: 15px;
            font-weight: bold;
            margin: 6px 0;
            padding: 4px;
            border: 1px solid #111;
        }

        .dosage {
            font-size: 12px;
            font-weight: bold;
            margin-top: 5px;
        }

        .warning {
            margin-top: 5px;
            font-size: 10px;
            border-top: 1px dashed #111;
            padding-top: 4px;
        }

        .print-btn {
            margin: 20px;
            text-align: center;
        }

        .print-btn button {
            padding: 8px 14px;
            cursor: pointer;
        }

        @media print {
            .print-btn {
                display: none;
            }
        }
    </style>
</head>

<body>

<div class="label">

    <div class="label-header">
        <h3>AIMST CLINIC</h3>
        <p>Medicine Label</p>
    </div>

    <div class="row">
        <span><b>Patient:</b></span>
        <span><?= e($label['full_name']) ?></span>
    </div>

    <div class="row">
        <span><b>ID:</b></span>
        <span><?= e($label['student_staff_id']) ?></span>
    </div>

    <div class="medicine">
        <?= e($label['medicine_name']) ?>
    </div>

    <div class="dosage">
        Dosage: <?= e($label['dosage']) ?>
    </div>

    <div class="row">
        <span><b>Quantity:</b></span>
        <span><?= e($label['quantity']) ?></span>
    </div>

    <div class="row">
        <span><b>Date:</b></span>
        <span><?= date('d/m/Y h:i A') ?></span>
    </div>

    <div class="warning">
        Take medicine as instructed by doctor. Keep out of reach of children.
    </div>

</div>

<div class="print-btn">
    <button onclick="window.print()">Print Label</button>
    <button onclick="history.back()">Back</button>
</div>

</body>
</html>