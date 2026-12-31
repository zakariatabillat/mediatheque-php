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

$title = 'Catalog';
$page = 'books';
require __DIR__ . '/../../includes/header.php';
?>

<main class="page">
    <div class="head">
        <h1>Catalog. <strong><?= count($books) ?> <?= count($books) === 1 ? 'title' : 'titles' ?>.</strong></h1>        <a class="button" href="create.php">Add a book</a>
    </div>

    <form class="search" method="get" action="list.php">
        <input type="text" name="search" value="<?= htmlspecialchars($search) ?>" placeholder="Title or author" aria-label="Title or author">
        <button type="submit">Search</button>
        <a href="list.php">Reset</a>
    </form>

    <?php if (isset($_GET['updated'])): ?>
        <p class="success">Book updated.</p>
    <?php endif; ?>

    <?php if (isset($_GET['deleted'])): ?>
        <p class="success">Book deleted.</p>
    <?php endif; ?>

    <?php if (count($books) === 0): ?>
        <p class="form">No books found for "<?= htmlspecialchars($search) ?>".</p>
    <?php else: ?>
        <table>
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
                    <td class="date"><?= htmlspecialchars($book['ISBN']) ?></td>
                    <td class="date"><?= htmlspecialchars($book['YearOfPublication'] ?? '') ?></td>
                    <td class="date"><?= htmlspecialchars($book['NumberOfCopies']) ?></td>
                    <td>
                        <a href="edit.php?id=<?= htmlspecialchars($book['BookID']) ?>">Edit</a>
                        <a href="delete.php?id=<?= htmlspecialchars($book['BookID']) ?>">Delete</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </table>
    <?php endif; ?>
</main>

<?php require __DIR__ . '/../../includes/footer.php'; ?>