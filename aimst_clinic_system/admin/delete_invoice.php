<?php

include '../config/db.php';
require_once '../includes/auth.php';
require_role('admin');

$id = (int)$_GET['id'];

$conn->query("
    DELETE FROM payments
    WHERE invoice_id = $id
");

$conn->query("
    DELETE FROM invoices
    WHERE invoice_id = $id
");

header("Location: billing.php");
exit();
?>