<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../models/books.php';
require_once __DIR__ . '/../models/loans.php';

$books = getAllBooks($pdo);
$loans = getActiveLoans($pdo);
$nextLoans = array_slice($loans, 0, 4);

$title = 'Home';
$page = 'home';
require __DIR__ . '/../includes/header.php';
?>

<main class="home">
    <div class="art" role="img" aria-label="A reader with an open book on the head"></div>

    <div class="intro">
        <h1>
            Welcome, <?= htmlspecialchars($_SESSION['user_name']) ?>.
            <strong><?= count($books) ?> titles, <?= count($loans) ?> active loans.</strong>
        </h1>
        <p><a class="button" href="loans/create.php">New loan</a></p>
    </div>

    <div class="side">
        <section>
            <h2>Find a book</h2>
            <form method="get" action="books/list.php">
                <input type="text" name="search" placeholder="Title or author" aria-label="Title or author">
                <button type="submit">Search</button>
            </form>
        </section>
        <section>
            <h2>Due first</h2>
            <ul>
                <?php foreach ($nextLoans as $loan): ?>
                    <li>
                        <?= htmlspecialchars($loan['Title']) ?>
                        <span><?= htmlspecialchars($loan['ScheduledReturnDate']) ?></span>
                    </li>
                <?php endforeach; ?>
            </ul>
            <a href="loans/list.php">All loans</a>
        </section>
    </div>
</main>

<?php require __DIR__ . '/../includes/footer.php'; ?>