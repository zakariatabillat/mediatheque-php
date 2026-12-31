<?php
require_once __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../models/loans.php';

$loans = getActiveLoans($pdo);
$today = date('Y-m-d');

$title = 'Loans';
$page = 'loans';
require __DIR__ . '/../../includes/header.php';
?>

<main class="page">
    <div class="head">
        <h1>Loans. <strong><?= count($loans) ?> active.</strong></h1>
        <a class="button" href="create.php">New loan</a>
    </div>

    <?php if (isset($_GET['added'])): ?>
        <p class="success">Loan saved.</p>
    <?php endif; ?>

    <?php if (isset($_GET['returned'])): ?>
        <p class="success">Book returned.</p>
    <?php endif; ?>

    <?php if (count($loans) === 0): ?>
        <p class="form">No active loans.</p>
    <?php else: ?>
        <table>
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
                    <td class="date"><?= htmlspecialchars($loan['ReleaseDate']) ?></td>
                    <td class="date <?= $loan['ScheduledReturnDate'] < $today ? 'late' : '' ?>">
                        <?= htmlspecialchars($loan['ScheduledReturnDate']) ?>
                    </td>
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
</main>

<?php require __DIR__ . '/../../includes/footer.php'; ?>