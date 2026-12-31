<?php
session_start();
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../models/users.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if (!filter_var($email, FILTER_VALIDATE_EMAIL) || $password === '') {
        $error = 'Invalid email or password.';
    } else {
        $user = findLibrarianByEmail($pdo, $email);

        if ($user && password_verify($password, $user['PasswordHash'])) {
            session_regenerate_id(true);
            $_SESSION['user_id'] = $user['UserID'];
            $_SESSION['user_name'] = $user['FirstName'];
            header('Location: index.php');
            exit;
        }

        $error = 'Invalid email or password.';
    }
}

$title = 'Login';
$page = 'login';
require __DIR__ . '/../includes/header.php';
?>

<main class="login">
    <div class="art" role="img" aria-label="A reader with an open book on the head"></div>

    <div>
        <div class="head">
            <h1>Librarian <strong>login.</strong></h1>
        </div>

        <?php if ($error !== ''): ?>
            <p class="error"><?= htmlspecialchars($error) ?></p>
        <?php endif; ?>

        <form class="form" method="post" action="login.php">
            <p>
                <label for="email">Email</label>
                <input type="email" id="email" name="email" value="<?= htmlspecialchars($_POST['email'] ?? '') ?>" required>            </p>
            <p>
                <label for="password">Password</label>
                <input type="password" id="password" name="password" required>
            </p>
            <p>
                <button type="submit">Log in</button>
            </p>
        </form>
    </div>
</main>

<?php require __DIR__ . '/../includes/footer.php'; ?>