<?php
include '../config/db.php';
require_once '../includes/auth.php';
require_role('admin');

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
    <title>Financial Reports</title>
    <link rel="stylesheet" href="../assets/css/style.css">

    <style>
        .report-title-section {
            background: linear-gradient(135deg, #006d77, #0891b2);
            color: white;
            border-radius: 18px;
            padding: 28px 32px;
            margin-bottom: 26px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 10px 25px rgba(0,0,0,.12);
        }

        .report-title-section h2 {
            margin: 0;
            font-size: 30px;
        }

        .report-title-section p {
            margin: 8px 0 0;
            color: rgba(255,255,255,.85);
        }

        .export-btn {
            background: white;
            color: #006d77;
            font-weight: 700;
        }

        .export-btn:hover {
            background: #e0f2fe;
            color: #00565f;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 22px;
            margin-bottom: 26px;
        }

        .stat-card {
            background: white;
            border-radius: 18px;
            padding: 26px;
            box-shadow: 0 8px 22px rgba(15,23,42,.08);
            border: 1px solid #e5e7eb;
            position: relative;
            overflow: hidden;
        }

        .stat-card::before {
            content: "";
            position: absolute;
            top: 0;
            left: 0;
            width: 7px;
            height: 100%;
            background: #006d77;
        }

        .stat-card h4 {
            margin: 0;
            color: #64748b;
            font-size: 15px;
            font-weight: 600;
            text-align: center;
        }

        .stat-card h2 {
            margin: 12px 0 0;
            font-size: 30px;
            color: #0f172a;
            text-align: center;
        }

        .report-card {
            background: white;
            border-radius: 18px;
            padding: 28px;
            box-shadow: 0 8px 22px rgba(15,23,42,.08);
            border: 1px solid #e5e7eb;
        }

        .report-card h3 {
            margin-top: 0;
            color: #006d77;
            border-bottom: 2px solid #e5e7eb;
            padding-bottom: 12px;
        }

        .table-wrapper {
            width: 100%;
            overflow-x: auto;
        }

        .revenue-table th {
            background: #e0f2fe;
            color: #0f172a;
        }

        .revenue-table td,
        .revenue-table th {
            padding: 15px 18px;
        }

        .amount {
            font-weight: 700;
            color: #166534;
        }

        .transaction-badge {
            background: #f1f5f9;
            color: #334155;
            padding: 6px 12px;
            border-radius: 20px;
            font-weight: 600;
            display: inline-block;
        }

        .print-footer {
            display: none;
        }

        @media(max-width: 900px) {
            .report-title-section,
            .stats-grid {
                grid-template-columns: 1fr;
                flex-direction: column;
                align-items: flex-start;
                gap: 18px;
            }
        }

        @media print {
            .header,
            .export-btn {
                display: none !important;
            }

            body {
                background: white;
            }

            .container {
                margin: 0;
                max-width: 100%;
            }

            .report-title-section {
                background: white;
                color: #000;
                box-shadow: none;
                border: 1px solid #000;
            }

            .report-title-section p {
                color: #000;
            }

            .stat-card,
            .report-card {
                box-shadow: none;
                border: 1px solid #000;
            }

            .print-footer {
                display: block;
                margin-top: 30px;
                text-align: center;
                font-size: 13px;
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

    <div class="report-title-section">
        <div>
            <h2>Financial Report</h2>
        </div>

        <a href="print_report.php" class="btn export-btn">
            Export / Print Report
        </a>
    </div>

    <div class="stats-grid">

        <div class="stat-card">
            <h4>Total Revenue</h4>
            <h2>RM <?= number_format($totalRevenue['total'],2) ?></h2>
        </div>

        <div class="stat-card">
            <h4>Today's Revenue</h4>
            <h2>RM <?= number_format($todayRevenue['total'],2) ?></h2>
        </div>

        <div class="stat-card">
            <h4>Total Transactions</h4>
            <h2><?= $totalTransaction['total'] ?></h2>
        </div>

    </div>

    <div class="report-card">

        <h3>Daily Revenue Summary</h3>

        <div class="table-wrapper">
            <table class="revenue-table">
                <tr>
                    <th>Date</th>
                    <th>Transactions</th>
                    <th>Total Revenue</th>
                </tr>

                <?php while($r = $rows->fetch_assoc()): ?>
                <tr>
                    <td><?= e($r['d']) ?></td>
                    <td>
                        <span class="transaction-badge">
                            <?= e($r['transaction_count']) ?>
                        </span>
                    </td>
                    <td class="amount">
                        RM <?= number_format($r['total'],2) ?>
                    </td>
                </tr>
                <?php endwhile; ?>
            </table>
        </div>

    </div>

    <div class="print-footer">
        <p>This report is generated by AIMST Clinic System.</p>
        <p>Generated Date: <?= date('d/m/Y') ?></p>
    </div>

</div>

</body>
</html>