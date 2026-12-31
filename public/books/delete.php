<?php
require_once __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../models/books.php';

$bookId = filter_var($_GET['id'] ?? '', FILTER_VALIDATE_INT);
$book = getBookById($pdo, $bookId);

if (!$book) {
    header('Location: list.php');
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (bookHasLoans($pdo, $bookId)) {
        $error = 'This book has loans. You cannot delete it.';
    } else {
        deleteBook($pdo, $bookId);
        header('Location: list.php?deleted=1');
        exit;
    }
}

$title = 'Delete a book';
$page = 'books';
require __DIR__ . '/../../includes/header.php';
?>

<main class="page">
    <div class="head">
        <h1>Delete <strong><?= htmlspecialchars($book['Title']) ?>?</strong></h1>
    </div>

    <?php if ($error !== ''): ?>
        <p class="error"><?= htmlspecialchars($error) ?></p>
        <p class="form"><a href="list.php">Back to catalog</a></p>
    <?php else: ?>
        <form class="form" method="post" action="delete.php?id=<?= htmlspecialchars($book['BookID']) ?>">
            <p>This removes the book from the catalog. You cannot undo it.</p>
            <button type="submit">Yes, delete</button>
            <a href="list.php">Cancel</a>
        </form>
    <?php endif; ?>
</main>

<?php require __DIR__ . '/../../includes/footer.php'; ?>