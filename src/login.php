<?php
require_once __DIR__ . '/db.php';
require_once __DIR__ . '/auth.php';

if (isLoggedIn()) {
    header("Location: index.php");
    exit;
}

$error = null;
$registeredMsg = isset($_GET['registered']) ? "Registrazione completata! Ora puoi effettuare il login." : null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user = authenticateUser($pdo, $_POST['username'] ?? '', $_POST['password'] ?? '');

    if ($user) {
        session_regenerate_id(true);
        $_SESSION['user_id'] = (int) $user['id'];
        $_SESSION['username'] = $user['username'];

        header("Location: index.php");
        exit;
    }

    $error = "Credenziali non valide.";
}
?>
<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <title>Login - Yandhi Community</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <?php include __DIR__ . '/navbar.php'; ?>
    <div class="container">
        <h1>🔐 Login</h1>

        <?php if ($registeredMsg): ?>
            <p style="color: #15803d; font-weight: bold;"><?= htmlspecialchars($registeredMsg) ?></p>
        <?php endif; ?>

        <?php if ($error): ?>
            <p style="color: #dc2626; font-weight: bold;"><?= htmlspecialchars($error) ?></p>
        <?php endif; ?>

        <form method="POST" action="login.php">
            <label for="username">Nome utente:</label>
            <input type="text" id="username" name="username" value="<?= htmlspecialchars($_POST['username'] ?? '') ?>" required>

            <label for="password">Password:</label>
            <input type="password" id="password" name="password" required>

            <button type="submit" class="btn">Accedi</button>
        </form>

        <p style="margin-top: 15px;">
            Non hai ancora un account? <a href="register.php">Registrati qui</a>.
        </p>
    </div>
</body>
</html>