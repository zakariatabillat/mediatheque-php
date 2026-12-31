<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= htmlspecialchars($title) ?> - Media Library</title>
    <link rel="stylesheet" href="/mediatheque/public/assets/css/style.css">
</head>
<body>
<header class="top">
    <div class="brand">[media]theque</div>

    <?php if (isset($_SESSION['user_id'])): ?>
        <nav class="menu">
            <a href="/mediatheque/public/index.php" class="<?= $page === 'home' ? 'active' : '' ?>">Home</a>
            <a href="/mediatheque/public/books/list.php" class="<?= $page === 'books' ? 'active' : '' ?>">Catalog</a>
            <a href="/mediatheque/public/loans/list.php" class="<?= $page === 'loans' ? 'active' : '' ?>">Loans</a>
        </nav>
        <a class="logout" href="/mediatheque/public/logout.php">Log out</a>
    <?php endif; ?>
</header>