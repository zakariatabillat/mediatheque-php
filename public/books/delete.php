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