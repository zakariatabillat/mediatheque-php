<?php
require_once __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../models/books.php';

$search = trim($_GET['search'] ?? '');

if ($search !== '') {
    $books = searchBooks($pdo, $search);
} else {
    $books = getAllBooks($pdo);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Catalog - Media Library</title>
</head>
<body>
    <h1>Catalog</h1>
    <a href="../index.php">Home</a>
    <a href="create.php">Add a book</a>

    <?php if (isset($_GET['updated'])): ?>
        <p style="color: green">Book updated.</p>
    <?php endif; ?>

    <?php if (isset($_GET['deleted'])): ?>
        <p style="color: green">Book deleted.</p>
    <?php endif; ?>

    <form method="get" action="list.php">
        <input type="text" name="search" value="<?= htmlspecialchars($search) ?>" placeholder="Title or author">
        <button type="submit">Search</button>
        <a href="list.php">Reset</a>
    </form>

    <?php if (count($books) === 0): ?>
        <p>No books found for "<?= htmlspecialchars($search) ?>".</p>
    <?php else: ?>
        <table border="1">
            <tr>
                <th>Title</th>
                <th>Author</th>
                <th>ISBN</th>
                <th>Year</th>
                <th>Copies</th>
                <th>Actions</th>
            </tr>
            <?php foreach ($books as $book): ?>
                <tr>
                    <td><?= htmlspecialchars($book['Title']) ?></td>
                    <td><?= htmlspecialchars($book['Author']) ?></td>
                    <td><?= htmlspecialchars($book['ISBN']) ?></td>
                    <td><?= htmlspecialchars($book['YearOfPublication'] ?? '') ?></td>
                    <td><?= htmlspecialchars($book['NumberOfCopies']) ?></td>
                    <td>
                        <a href="edit.php?id=<?= htmlspecialchars($book['BookID']) ?>">Edit</a>
                        <a href="delete.php?id=<?= htmlspecialchars($book['BookID']) ?>">Delete</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </table>
    <?php endif; ?>
</body>
</html>