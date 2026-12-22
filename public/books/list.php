<?php
require_once __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../models/books.php';

$books = getAllBooks($pdo);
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

    <table border="1">
        <tr>
            <th>Title</th>
            <th>Author</th>
            <th>ISBN</th>
            <th>Year</th>
            <th>Copies</th>
        </tr>
        <?php foreach ($books as $book): ?>
            <tr>
                <td><?= htmlspecialchars($book['Title']) ?></td>
                <td><?= htmlspecialchars($book['Author']) ?></td>
                <td><?= htmlspecialchars($book['ISBN']) ?></td>
                <td><?= htmlspecialchars($book['YearOfPublication'] ?? '') ?></td>
                <td><?= htmlspecialchars($book['NumberOfCopies']) ?></td>
            </tr>
        <?php endforeach; ?>
    </table>
</body>
</html>