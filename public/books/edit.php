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

$bookTitle = $book['Title'];
$author = $book['Author'];
$isbn = $book['ISBN'];
$year = $book['YearOfPublication'] ?? '';
$copies = $book['NumberOfCopies'];
$selected = getBookCategoryIds($pdo, $bookId);
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $bookTitle = trim($_POST['title'] ?? '');
    $author = trim($_POST['author'] ?? '');
    $isbn = trim($_POST['isbn'] ?? '');
    $year = trim($_POST['year'] ?? '');
    $copies = trim($_POST['copies'] ?? '');
    $selected = $_POST['categories'] ?? [];

    if ($bookTitle === '' || $author === '' || $isbn === '' || $copies === '') {
        $error = 'Title, author, ISBN and copies are required.';
    } elseif (strlen($isbn) !== 13 || !ctype_digit($isbn)) {
        $error = 'ISBN must be 13 digits.';
    } elseif ($year !== '' && filter_var($year, FILTER_VALIDATE_INT) === false) {
        $error = 'Year must be a whole number.';
    } elseif (filter_var($copies, FILTER_VALIDATE_INT) === false || $copies < 1) {
        $error = 'Copies must be a whole number, 1 or more.';
    } elseif ($isbn !== $book['ISBN'] && isbnExists($pdo, $isbn)) {
        $error = 'This ISBN is already in the catalog.';
    } else {
        if ($year === '') {
            $year = null;
        }

        updateBook($pdo, $bookId, $bookTitle, $author, $isbn, $year, $copies);
        deleteBookCategories($pdo, $bookId);

        foreach ($selected as $categoryId) {
            addBookCategory($pdo, $bookId, $categoryId);
        }

        header('Location: list.php?updated=1');
        exit;
    }
}

$title = 'Edit a book';
$page = 'books';
require __DIR__ . '/../../includes/header.php';
?>

<main class="page">
    <div class="head">
        <h1>Edit a book</h1>
        <a href="list.php">Back to catalog</a>
    </div>

    <?php if ($error !== ''): ?>
        <p class="error"><?= htmlspecialchars($error) ?></p>
    <?php endif; ?>

    <form class="form" method="post" action="edit.php?id=<?= htmlspecialchars($bookId) ?>">
        <p>
            <label for="title">Title</label>
            <input type="text" id="title" name="title" maxlength="255" value="<?= htmlspecialchars($bookTitle) ?>" required>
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

        <h2>Categories</h2>
        <div class="checks">
            <?php foreach ($categories as $category): ?>
                <label>
                    <input type="checkbox" name="categories[]" value="<?= htmlspecialchars($category['CategoryID']) ?>"
                        <?= in_array($category['CategoryID'], $selected) ? 'checked' : '' ?>>
                    <?= htmlspecialchars($category['Label']) ?>
                </label>
            <?php endforeach; ?>
        </div>

        <button type="submit">Save changes</button>
    </form>
</main>

<?php require __DIR__ . '/../../includes/footer.php'; ?>