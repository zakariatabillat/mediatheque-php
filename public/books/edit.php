<?php
require_once __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../models/categories.php';
require_once __DIR__ . '/../../models/books.php';

$bookId = filter_var($_GET['id'] ?? '', FILTER_VALIDATE_INT);
$book = getBookById($pdo, $bookId);

if (!$book) {
    header('Location: list.php');
    exit;
}

$categories = getAllCategories($pdo);

$title = $book['Title'];
$author = $book['Author'];
$isbn = $book['ISBN'];
$year = $book['YearOfPublication'] ?? '';
$copies = $book['NumberOfCopies'];
$selected = getBookCategoryIds($pdo, $bookId);
$error = '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit a book - Media Library</title>
</head>
<body>
    <h1>Edit a book</h1>
    <a href="list.php">Back to catalog</a>

    <?php if ($error !== ''): ?>
        <p style="color: red"><?= htmlspecialchars($error) ?></p>
    <?php endif; ?>

    <form method="post" action="edit.php?id=<?= htmlspecialchars($bookId) ?>">
        <p>
            <label for="title">Title</label>
            <input type="text" id="title" name="title" maxlength="255" value="<?= htmlspecialchars($title) ?>" required>
        </p>
        <p>
            <label for="author">Author</label>
            <input type="text" id="author" name="author" maxlength="150" value="<?= htmlspecialchars($author) ?>" required>
        </p>
        <p>
            <label for="isbn">ISBN</label>
            <input type="text" id="isbn" name="isbn" maxlength="13" value="<?= htmlspecialchars($isbn) ?>" required>
        </p>
        <p>
            <label for="year">Year</label>
            <input type="number" id="year" name="year" value="<?= htmlspecialchars($year) ?>">
        </p>
        <p>
            <label for="copies">Copies</label>
            <input type="number" id="copies" name="copies" min="1" value="<?= htmlspecialchars($copies) ?>" required>
        </p>

        <p>Categories</p>
        <?php foreach ($categories as $category): ?>
            <label>
                <input type="checkbox" name="categories[]" value="<?= htmlspecialchars($category['CategoryID']) ?>"
                    <?= in_array($category['CategoryID'], $selected) ? 'checked' : '' ?>>
                <?= htmlspecialchars($category['Label']) ?>
            </label>
        <?php endforeach; ?>

        <p>
            <button type="submit">Save changes</button>
        </p>
    </form>
</body>
</html>