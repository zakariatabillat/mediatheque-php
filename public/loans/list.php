<?php
require_once __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../models/loans.php';

$loans = getActiveLoans($pdo);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Loans - Media Library</title>
</head>
<body>
    <h1>Active loans</h1>
    <a href="../index.php">Home</a>
    <a href="create.php">New loan</a>

    <?php if (isset($_GET['added'])): ?>
        <p style="color: green">Loan saved.</p>
    <?php endif; ?>

    <?php if (isset($_GET['returned'])): ?>
        <p style="color: green">Book returned.</p>
    <?php endif; ?>

    <?php if (count($loans) === 0): ?>
        <p>No active loans.</p>
    <?php else: ?>
        <table border="1">
            <tr>
                <th>Book</th>
                <th>Member</th>
                <th>Loan date</th>
                <th>Due date</th>
                <th>Action</th>
            </tr>
            <?php foreach ($loans as $loan): ?>
                <tr>
                    <td><?= htmlspecialchars($loan['Title']) ?></td>
                    <td><?= htmlspecialchars($loan['FirstName'] . ' ' . $loan['LastName']) ?></td>
                    <td><?= htmlspecialchars($loan['ReleaseDate']) ?></td>
                    <td><?= htmlspecialchars($loan['ScheduledReturnDate']) ?></td>
                    <td>
                        <form method="post" action="return.php">
                            <input type="hidden" name="loan" value="<?= htmlspecialchars($loan['LoanID']) ?>">
                            <button type="submit">Return</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
        </table>
    <?php endif; ?>
</body>
</html>