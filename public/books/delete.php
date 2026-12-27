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
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Delete a book - Media Library</title>
</head>
<body>
    <h1>Delete a book</h1>

    <?php if ($error !== ''): ?>
        <p style="color: red"><?= htmlspecialchars($error) ?></p>
    <?php endif; ?>

    <p>Do you want to delete "<?= htmlspecialchars($book['Title']) ?>"?</p>

    <form method="post" action="delete.php?id=<?= htmlspecialchars($book['BookID']) ?>">
        <button type="submit">Yes, delete</button>
        <a href="list.php">Cancel</a>
    </form>
</body>
</html>