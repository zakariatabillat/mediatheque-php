<?php
require_once __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../models/members.php';
require_once __DIR__ . '/../../models/books.php';
require_once __DIR__ . '/../../models/loans.php';

$members = getActiveMembers($pdo);
$books = getAllBooks($pdo);

$memberId = filter_var($_POST['member'] ?? '', FILTER_VALIDATE_INT);
$bookId = filter_var($_POST['book'] ?? '', FILTER_VALIDATE_INT);
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!$memberId || !$bookId) {
        $error = 'Choose a member and a book.';
    } elseif (!getActiveMemberById($pdo, $memberId)) {
        $error = 'This member cannot borrow books.';
    } else {
        $book = getBookById($pdo, $bookId);

        if (!$book) {
            $error = 'This book does not exist.';
        } elseif (countActiveLoans($pdo, $bookId) >= $book['NumberOfCopies']) {
            $error = 'No copy of this book is available.';
        } else {
            addLoan($pdo, $bookId, $memberId, $_SESSION['user_id']);
            header('Location: list.php?added=1');
            exit;
        }
    }
}

$title = 'New loan';
$page = 'loans';
require __DIR__ . '/../../includes/header.php';
?>

<main class="page">
    <div class="head">
        <h1>New loan</h1>
        <a href="list.php">Back to loans</a>
    </div>

    <?php if ($error !== ''): ?>
        <p class="error"><?= htmlspecialchars($error) ?></p>
    <?php endif; ?>

    <form class="form" method="post" action="create.php">
        <p>
            <label for="member">Member</label>
            <select id="member" name="member" required>
                <option value="">Choose a member</option>
                <?php foreach ($members as $member): ?>
                    <option value="<?= htmlspecialchars($member['UserID']) ?>"
                        <?= $member['UserID'] == $memberId ? 'selected' : '' ?>>
                        <?= htmlspecialchars($member['FirstName'] . ' ' . $member['LastName']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </p>
        <p>
            <label for="book">Book</label>
            <select id="book" name="book" required>
                <option value="">Choose a book</option>
                <?php foreach ($books as $item): ?>
                    <option value="<?= htmlspecialchars($item['BookID']) ?>"
                        <?= $item['BookID'] == $bookId ? 'selected' : '' ?>>
                        <?= htmlspecialchars($item['Title']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </p>
        <p>
            <button type="submit">Save loan</button>
        </p>
    </form>
</main>

<?php require __DIR__ . '/../../includes/footer.php'; ?>