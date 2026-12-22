<?php
require_once __DIR__ . '/auth.php';
requireLogin();

require_once __DIR__ . '/db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $newTrack = new Track([
        'titolo'     => trim($_POST['titolo'] ?? ''),
        'featuring'  => trim($_POST['featuring'] ?? ''),
        'stato_leak' => trim($_POST['stato_leak'] ?? ''),
        'note'       => trim($_POST['note'] ?? ''),
        'utente_id'  => (int) $_SESSION['user-id'],
    ]);

    addTrack($pdo, $newTrack);
    header("Location: index.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <title>Aggiungi Traccia - Yandhi</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <?php include __DIR__ . '/navbar.php'; ?>
    <div class="container">
        <div style="display: flex; justify-content: space-between; align-items: center;">
            <h1>➕ Aggiungi una traccia a Yandhi</h1>
            <a href="delete.php" class="btn btn-danger">🗑️ Elimina elementi</a>
        </div>

        <form method="POST" action="add.php">
            <label for="titolo">Titolo Traccia:</label>
            <input type="text" id="titolo" name="titolo" placeholder="Es. Alien / SpaceX" required>

            <label for="featuring">Featuring:</label>
            <input type="text" id="featuring" name="featuring" placeholder="Es. Kid Cudi, Young Thug, Ant Clemons" required>

            <label for="stato_leak">Stato del Leak:</label>
            <select id="stato_leak" name="stato_leak">
                <option value="Completa (Leakata)">Completa (Leakata)</option>
                <option value="Demo / Mumble">Demo / Mumble</option>
                <option value="Snippet">Snippet</option>
                <option value="Rilasciata su altro album">Rilasciata su altro album</option>
            </select>

            <label for="note">Note e dettagli produzione:</label>
            <textarea id="note" name="note" rows="4" placeholder="Inserisci dettagli sul beat, produttori o versioni..." required></textarea>

            <button type="submit" class="btn">Invia</button>
        </form>
    </div>
</body>
</html>