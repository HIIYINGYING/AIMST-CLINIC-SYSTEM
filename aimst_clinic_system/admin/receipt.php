<?php
include '../config/db.php';
require_once '../includes/auth.php';
require_role('admin');

if (!isset($_GET['id']) || empty($_GET['id'])) {
    die("No invoice selected. Please open this receipt from the invoice page.");
}

$id = (int)$_GET['id'];

$r = $conn->query("
    SELECT i.*, p.full_name, p.student_staff_id
    FROM invoices i
    JOIN patient_list p ON i.patient_id = p.patient_id
    WHERE i.invoice_id = $id
")->fetch_assoc();

if (!$r) {
    die("Invoice not found.");
}

$medicines = $conn->query("
    SELECT
        m.medicine_name,
        pd.quantity,
        m.price,
        (pd.quantity * m.price) AS subtotal
    FROM prescriptions pr
    JOIN medical_records mr ON pr.record_id = mr.record_id
    JOIN prescription_details pd ON pr.prescription_id = pd.prescription_id
    JOIN medicines m ON pd.medicine_id = m.medicine_id
    WHERE mr.patient_id = ".$r['patient_id']."
    AND pr.status = 'dispensed'
");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Receipt</title>
    <link rel="stylesheet" href="receipt.css">

</head>

<body>

<div class="receipt">

    <div class="receipt-top">

    <img src="../assets/css/images.png" alt="AIMST Logo" class="receipt-logo">

    <div>
        <h1>AIMST UNIVERSITY</h1>
        <h3>AIMST Clinic System</h3>
        <p>Official Medical Payment Receipt</p>
    </div>

</div>
    <table class="info-table">
        <tr>
            <td><b>Receipt No:</b> RCP-<?= str_pad($r['invoice_id'],5,'0',STR_PAD_LEFT) ?></td>
            <td class="right"><b>Date:</b> <?= date('d/m/Y') ?></td>
        </tr>
        <tr>
            <td><b>Patient Name:</b> <?= e($r['full_name']) ?></td>
            <td class="right"><b>Student/Staff ID:</b> <?= e($r['student_staff_id']) ?></td>
        </tr>
    </table>

    <h3>Consultation Charges</h3>

<table class="item-table">
    <tr>
        <th>Description</th>
        <th width="180">Amount (RM)</th>
    </tr>

    <tr>
        <td>Doctor Consultation Fee</td>
        <td class="amount">
            <?= number_format($r['consultation_fee'],2) ?>
        </td>
    </tr>
</table>

<br>

<h3>Medicine Charges</h3>

<table class="item-table">
    <tr>
        <th>Medicine Name</th>
        <th>Quantity</th>
        <th>Unit Price (RM)</th>
        <th>Subtotal (RM)</th>
    </tr>

    <?php while($m = $medicines->fetch_assoc()): ?>
    <tr>
        <td><?= e($m['medicine_name']) ?></td>
        <td><?= e($m['quantity']) ?></td>
        <td class="amount">
            <?= number_format($m['price'],2) ?>
        </td>
        <td class="amount">
            <?= number_format($m['subtotal'],2) ?>
        </td>
    </tr>
    <?php endwhile; ?>

    <tr>
        <td colspan="3">
            <b>Total Medicine Charges</b>
        </td>
        <td class="amount">
            <b><?= number_format($r['medicine_fee'],2) ?></b>
        </td>
    </tr>
</table>

    <div class="total-box">
    <table class="total-table">

        <tr>
            <td>Consultation Fee</td>
            <td class="amount">
                RM <?= number_format($r['consultation_fee'],2) ?>
            </td>
        </tr>

        <tr>
            <td>Medicine Charges</td>
            <td class="amount">
                RM <?= number_format($r['medicine_fee'],2) ?>
            </td>
        </tr>

        <tr class="grand-total">
            <td>Grand Total</td>
            <td class="amount">
                RM <?= number_format($r['total_amount'],2) ?>
            </td>
        </tr>

    </table>
</div>

    <p class="status"><b>Payment Status:</b> <?= e(ucfirst($r['payment_status'])) ?></p>

    <div class="signature">
        <div class="signature-box">
            <div class="signature-line">Authorized Staff</div>
        </div>
        <div class="signature-box">
            <div class="signature-line">Patient Signature</div>
        </div>
    </div>

    <div class="footer">
        <p>Thank you for visiting AIMST Clinic.</p>
        <p>This receipt is computer generated and does not require a physical stamp.</p>
    </div>

</div>

<div class="print-btn">
    <button onclick="window.print()">Print Receipt</button>
    <button onclick="window.location.href='billing.php'">Back</button>
</div>
</body>
</html>