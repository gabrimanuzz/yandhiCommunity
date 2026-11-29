<?php
require_once __DIR__ . '/db.php';
require_once __DIR__ . '/auth.php';

if (isLoggedIn()) {
    header("Location: index.php");
    exit;
}

$error = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $result = registerUser($pdo, $_POST['username'] ?? '', $_POST['password'] ?? '');
    if ($result['ok']) {
        header("Location: login.php?registered=1");
        exit;
    }
    $error = $result['error'];
}
?>
<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <title>Registrazione - Yandhi Community</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <?php include __DIR__ . '/navbar.php'; ?>
    <div class="container">
        <h1>📝 Registrazione</h1>
        <p>Crea un account per aggiungere, modificare o eliminare tracce dalla community.</p>

        <?php if ($error): ?>
            <p style="color: #dc2626; font-weight: bold;"><?= htmlspecialchars($error) ?></p>
        <?php endif; ?>

        <form method="POST" action="register.php">
            <label for="username">Nome utente univoco:</label>
            <input type="text" id="username" name="username" value="<?= htmlspecialchars($_POST['username'] ?? '') ?>" required>

            <label for="password">Password (min. 6 caratteri):</label>
            <input type="password" id="password" name="password" required>

            <button type="submit" class="btn">Registrati</button>
        </form>

        <p style="margin-top: 15px;">
            Hai già un account? <a href="login.php">Accedi qui</a>.
        </p>
    </div>
</body>
</html>