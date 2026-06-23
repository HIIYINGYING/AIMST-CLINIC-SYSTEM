<?php 
include '../config/db.php'; 
require_once '../includes/auth.php'; 
require_role('admin');

$msg = "";

if(isset($_POST['invoice'])){

    $patient_id = (int)$_POST['patient_id'];
    $consultation_fee = (float)$_POST['consultation_fee'];

    // Auto calculate medicine fee from dispensed prescriptions
    $medResult = $conn->query("
        SELECT COALESCE(SUM(pd.quantity * m.price), 0) AS medicine_fee
        FROM prescriptions pr
        JOIN medical_records mr ON pr.record_id = mr.record_id
        JOIN prescription_details pd ON pr.prescription_id = pd.prescription_id
        JOIN medicines m ON pd.medicine_id = m.medicine_id
        WHERE mr.patient_id = $patient_id
        AND pr.status = 'dispensed'
    ");

    $medRow = $medResult->fetch_assoc();
    $medicine_fee = (float)$medRow['medicine_fee'];

    $total = $consultation_fee + $medicine_fee;

    $stmt = $conn->prepare("
        INSERT INTO invoices
        (patient_id, consultation_fee, medicine_fee, total_amount, invoice_date)
        VALUES (?, ?, ?, ?, CURDATE())
    ");

    $stmt->bind_param(
        "iddd",
        $patient_id,
        $consultation_fee,
        $medicine_fee,
        $total
    );

    $stmt->execute();

    $msg = "Invoice generated successfully. Medicine fee calculated automatically.";
}

if(isset($_POST['pay'])){
    $stmt = $conn->prepare("INSERT INTO payments(invoice_id, payment_method, payment_date, amount) VALUES(?,?,NOW(),?)");
    $stmt->bind_param("isd", $_POST['invoice_id'], $_POST['payment_method'], $_POST['amount']); 
    $stmt->execute();

    $conn->query("UPDATE invoices SET payment_status='paid' WHERE invoice_id=".(int)$_POST['invoice_id']);

    $msg = "Payment recorded successfully.";
}

$patients = $conn->query("SELECT patient_id, full_name FROM patient_list");

$invoices = $conn->query("
    SELECT i.*, p.full_name 
    FROM invoices i 
    JOIN patient_list p ON i.patient_id = p.patient_id 
    ORDER BY invoice_id DESC
");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Billing & Payment</title>
    <link rel="stylesheet" href="../assets/css/style.css">

    <style>
        .page-title {
            margin-bottom: 24px;
        }

        .billing-form {
            display: grid;
            grid-template-columns: 2fr 1fr 1fr auto;
            gap: 16px;
            align-items: end;
        }

        .form-group label {
            font-size: 14px;
            font-weight: 600;
            color: #334155;
        }

        .form-group input,
        .form-group select {
            margin-bottom: 0;
        }

        .table-wrapper {
            width: 100%;
            overflow-x: auto;
        }

        .payment-form {
            display: flex;
            gap: 10px;
            align-items: center;
        }

        .payment-form select {
            width: 120px;
            margin: 0;
        }

        .status-badge {
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 13px;
            font-weight: 600;
            text-transform: capitalize;
            display: inline-block;
        }

        .status-paid {
            background: #dcfce7;
            color: #166534;
        }

        .status-unpaid {
            background: #fee2e2;
            color: #991b1b;
        }

        .status-pending {
            background: #fef3c7;
            color: #92400e;
        }

        .receipt-btn {
            background: #475569;
        }

        .receipt-btn:hover {
            background: #334155;
        }

        @media(max-width: 900px) {
            .billing-form {
                grid-template-columns: 1fr 1fr;
            }

            .payment-form {
                flex-direction: column;
                align-items: stretch;
            }

            .payment-form select {
                width: 100%;
            }
        }

        @media(max-width: 600px) {
            .billing-form {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>

<script>
function showQR(select, invoiceId){
    let qrBox = document.getElementById("qr-" + invoiceId);

    if(select.value === "tng"){
        qrBox.style.display = "block";
    }else{
        qrBox.style.display = "none";
    }
}
</script>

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

    <div class="page-title">
        <h2>Billing Management</h2>
    </div>

    <?php if($msg): ?>
        <p class="success"><?= $msg ?></p>
    <?php endif; ?>

    <div class="card">
        <h3>Generate New Invoice</h3>

        <form method="POST" class="billing-form">

            <div class="form-group">
                <label>Patient</label>
                <select name="patient_id" required>
                    <option value="">Select patient</option>
                    <?php while($p = $patients->fetch_assoc()): ?>
                        <option value="<?= $p['patient_id'] ?>">
                            <?= e($p['full_name']) ?>
                        </option>
                    <?php endwhile; ?>
                </select>
            </div>

            <div class="form-group">
                <label>Consultation Fee</label>
                <input name="consultation_fee" type="number" step="0.01" placeholder="0.00" required>
            </div>


            <button name="invoice">Generate</button>

        </form>
    </div>

    <div class="card">
        <h3>Invoice List</h3>

        <div class="table-wrapper">
            <table>
                <tr>
                    <th>Invoice No.</th>
                    <th>Patient</th>
                    <th>Consultation</th>
                    <th>Medicine</th>
                    <th>Total</th>
                    <th>Status</th>
                    <th>Payment</th>
                    <th style="text-align:center;">Receipt</th>
                </tr>

                <?php while($i = $invoices->fetch_assoc()): ?>
                <tr>
                    <td>#<?= e($i['invoice_id']) ?></td>
                    <td><?= e($i['full_name']) ?></td>
                    <td>RM <?= number_format($i['consultation_fee'], 2) ?></td>
                    <td>RM <?= number_format($i['medicine_fee'], 2) ?></td>
                    <td><b>RM <?= number_format($i['total_amount'], 2) ?></b></td>

                    <td>
                        <span class="status-badge status-<?= e($i['payment_status']) ?>">
                            <?= e($i['payment_status']) ?>
                        </span>
                    </td>

                    <td>
                        <?php if($i['payment_status'] == 'paid'): ?>

                            <span class="success">Paid</span>

                        <?php else: ?>

                            <form method="POST" class="payment-form">
                                <input type="hidden" name="invoice_id" value="<?= $i['invoice_id'] ?>">
                                <input type="hidden" name="amount" value="<?= $i['total_amount'] ?>">

                                <select name="payment_method" required onchange="showQR(this, <?= $i['invoice_id'] ?>)">
                                    <option value="">Select Payment</option>
                                    <option value="cash">Cash</option>
                                    <option value="tng">Touch 'n Go</option>
                                </select>

                                <button name="pay">Confirm Paid</button>
                            </form>

                            <div id="qr-<?= $i['invoice_id'] ?>" class="qr-box" style="display:none;">
                                <p><b>Scan Touch 'n Go QR</b></p>
                                <img src="../assets/css/SQBS_TNG_QR.jpg" width="180">
                                <p>Total: RM <?= number_format($i['total_amount'], 2) ?></p>
                            </div>

                        <?php endif; ?>
                    </td>

                        <td>

                        <a class="btn"
                        href="receipt.php?id=<?= $i['invoice_id'] ?>">
                        Receipt
                        </a>

                        <a class="btn btn-danger"
                        href="delete_invoice.php?id=<?= $i['invoice_id'] ?>"
                        onclick="return confirm('Delete invoice?')">
                        Delete
                        </a>

                    </td>
                    
                </tr>
                <?php endwhile; ?>

            </table>
        </div>
    </div>

</div>

</body>
</html>