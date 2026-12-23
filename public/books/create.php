<?php
require_once __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../models/categories.php';

$categories = getAllCategories($pdo);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add a book - Media Library</title>
</head>
<body>
    <h1>Add a book</h1>
    <a href="list.php">Back to catalog</a>

    <form method="post" action="create.php">
        <p>
            <label for="title">Title</label>
            <input type="text" id="title" name="title" required>
        </p>
        <p>
            <label for="author">Author</label>
            <input type="text" id="author" name="author" required>
        </p>
        <p>
            <label for="isbn">ISBN</label>
            <input type="text" id="isbn" name="isbn" required>
        </p>
        <p>
            <label for="year">Year</label>
            <input type="number" id="year" name="year">
        </p>
        <p>
            <label for="copies">Copies</label>
            <input type="number" id="copies" name="copies" min="1" value="1" required>
        </p>

        <p>Categories</p>
        <?php foreach ($categories as $category): ?>
            <label>
                <input type="checkbox" name="categories[]" value="<?= htmlspecialchars($category['CategoryID']) ?>">
                <?= htmlspecialchars($category['Label']) ?>
            </label>
        <?php endforeach; ?>

        <p>
            <button type="submit">Add book</button>
        </p>
    </form>
</body>
</html>