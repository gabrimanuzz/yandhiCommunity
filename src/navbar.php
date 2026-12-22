<?php require_once __DIR__ . '/auth.php'; ?>
<nav>
    <a href="index.php">💿 Yandhi Tracklist</a>
    <?php if (isLoggedIn()): ?>
        <a href="add.php">➕ Add Track</a>
        <a href="modify.php">✏️ Modify Tracks</a>
        <a href="delete.php">🗑️ Delete Tracks</a>
        <span style="color: #d8b4fe; margin-left: auto; align-self: center;">
            👤 <?= htmlspecialchars(currentUsername()) ?>
        </span>
        <a href="logout.php">🚪 Logout</a>
    <?php else: ?>
        <a href="login.php" style="margin-left: auto;">🔐 Login</a>
        <a href="register.php">📝 Registrati</a>
    <?php endif; ?>
</nav>