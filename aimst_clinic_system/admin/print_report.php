<?php
include '../config/db.php';
require_once '../includes/auth.php';
require_role('admin');

date_default_timezone_set('Asia/Kuala_Lumpur');

$totalRevenue = $conn->query("
    SELECT IFNULL(SUM(amount),0) total 
    FROM payments
")->fetch_assoc();

$todayRevenue = $conn->query("
    SELECT IFNULL(SUM(amount),0) total 
    FROM payments 
    WHERE DATE(payment_date)=CURDATE()
")->fetch_assoc();

$totalTransaction = $conn->query("
    SELECT COUNT(*) total 
    FROM payments
")->fetch_assoc();

$rows = $conn->query("
    SELECT DATE(payment_date) d,
           SUM(amount) total,
           COUNT(*) transaction_count
    FROM payments
    GROUP BY DATE(payment_date)
    ORDER BY d DESC
");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Print Financial Report</title>

    <style>
        @page {
            size: A4;
            margin: 15mm;
        }

        body {
            font-family: Arial, sans-serif;
            background: white;
            color: #111827;
            margin: 0;
        }

        .report {
            width: 180mm;
            margin: 0 auto;
        }

        .header-section {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 18px;
            border-bottom: 2px solid #111827;
            padding-bottom: 14px;
            margin-bottom: 20px;
        }

        .header-section img {
            width: 70px;
            height: auto;
        }

        .header-text {
            text-align: center;
        }

        .header-text h1 {
            margin: 0;
            font-size: 24px;
            letter-spacing: 1px;
        }

        .header-text h3 {
            margin: 5px 0;
            font-size: 17px;
        }

        .header-text p {
            margin: 2px 0;
            font-size: 13px;
        }

        .summary-title {
            font-size: 18px;
            margin-top: 20px;
            margin-bottom: 10px;
        }

        .summary-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 12px;
            margin-bottom: 22px;
        }

        .summary-box {
            border: 1px solid #111827;
            padding: 12px;
            text-align: center;
        }

        .summary-box h4 {
            margin: 0 0 8px;
            font-size: 13px;
        }

        .summary-box h2 {
            margin: 0;
            font-size: 19px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 12px;
        }

        th,
        td {
            border: 1px solid #111827;
            padding: 10px;
            font-size: 13px;
        }

        th {
            background: #e5e7eb;
            text-align: left;
        }

        .amount {
            text-align: right;
            font-weight: bold;
        }

        .footer {
            margin-top: 35px;
            font-size: 12px;
        }

        .signature-area {
            display: flex;
            justify-content: space-between;
            margin-top: 55px;
        }

        .signature-box {
            width: 42%;
            text-align: center;
            border-top: 1px solid #111827;
            padding-top: 8px;
            font-size: 12px;
        }

        .print-btn {
            text-align: center;
            margin: 20px;
        }

        .print-btn button,
        .print-btn a {
            padding: 10px 18px;
            background: #006d77;
            color: white;
            border: none;
            border-radius: 8px;
            text-decoration: none;
            cursor: pointer;
            font-size: 14px;
        }

        @media print {
            .print-btn {
                display: none;
            }

            body {
                margin: 0;
            }
        }
    </style>
</head>

<body>

<div class="report">

    <div class="header-section">
        <img src="../assets/css/images.png" alt="AIMST Logo">

        <div class="header-text">
            <h1>AIMST UNIVERSITY</h1>
            <h3>AIMST Clinic System</h3>
            <p><b>Financial Revenue Report</b></p>
            <p>Generated Date: <?= date('d/m/Y h:i A') ?></p>
        </div>
    </div>

    <h3 class="summary-title">Revenue Summary</h3>

    <div class="summary-grid">
        <div class="summary-box">
            <h4>Total Revenue</h4>
            <h2>RM <?= number_format($totalRevenue['total'],2) ?></h2>
        </div>

        <div class="summary-box">
            <h4>Today's Revenue</h4>
            <h2>RM <?= number_format($todayRevenue['total'],2) ?></h2>
        </div>

        <div class="summary-box">
            <h4>Total Transactions</h4>
            <h2><?= $totalTransaction['total'] ?></h2>
        </div>
    </div>

    <h3 class="summary-title">Daily Revenue Summary</h3>

    <table>
        <tr>
            <th>Date</th>
            <th>Transactions</th>
            <th>Total Revenue (RM)</th>
        </tr>

        <?php while($r = $rows->fetch_assoc()): ?>
        <tr>
            <td><?= e($r['d']) ?></td>
            <td><?= e($r['transaction_count']) ?></td>
            <td class="amount"><?= number_format($r['total'],2) ?></td>
        </tr>
        <?php endwhile; ?>
    </table>

    <div class="footer">
        <p>This financial report is generated automatically by AIMST Clinic System.</p>
        <p>Prepared by: Clinic Administrator</p>
    </div>

    <div class="signature-area">
        <div class="signature-box">
            Prepared By
        </div>

        <div class="signature-box">
            Verified By
        </div>
    </div>

</div>

<div class="print-btn">
    <button onclick="window.print()">Print Report</button>
    <a href="reports.php">Back</a>
</div>

<script>
window.onload = function(){
    window.print();
}
</script>

</body>
</html>