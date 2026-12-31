<?php
require_once __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../models/members.php';
require_once __DIR__ . '/../../models/books.php';

$members = getActiveMembers($pdo);
$books = getAllBooks($pdo);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>New loan - Media Library</title>
</head>
<body>
    <h1>New loan</h1>
    <a href="list.php">Back to loans</a>

    <form method="post" action="create.php">
        <p>
            <label for="member">Member</label>
            <select id="member" name="member" required>
                <option value="">Choose a member</option>
                <?php foreach ($members as $member): ?>
                    <option value="<?= htmlspecialchars($member['UserID']) ?>">
                        <?= htmlspecialchars($member['FirstName'] . ' ' . $member['LastName']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </p>
        <p>
            <label for="book">Book</label>
            <select id="book" name="book" required>
                <option value="">Choose a book</option>
                <?php foreach ($books as $book): ?>
                    <option value="<?= htmlspecialchars($book['BookID']) ?>">
                        <?= htmlspecialchars($book['Title']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </p>
        <p>
            <button type="submit">Save loan</button>
        </p>
    </form>
</body>
</html>