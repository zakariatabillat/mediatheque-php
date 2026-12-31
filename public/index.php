<?php
require_once __DIR__ . '/../includes/auth.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Home - Media Library</title>
</head>
<body>
    <h1>Welcome, <?= htmlspecialchars($_SESSION['user_name']) ?></h1>
    <a href="books/list.php">Catalog</a>
    <a href="loans/list.php">Loans</a>
    <a href="logout.php">Log out</a>
</body>
</html>