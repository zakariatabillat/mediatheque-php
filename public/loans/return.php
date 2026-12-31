<?php
require_once __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../models/loans.php';

$loanId = filter_var($_POST['loan'] ?? '', FILTER_VALIDATE_INT);

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $loanId) {
    returnLoan($pdo, $loanId);
    header('Location: list.php?returned=1');
    exit;
}

header('Location: list.php');
exit;