<?php
require_once __DIR__ . '/db.php';

require_once __DIR__ . '/auth.php';
requireLogin();

// 1. Salvataggio delle modifiche
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id'])) {
    $updatedTrack = new Track([
        'id'         => (int) $_POST['id'],
        'titolo'     => trim($_POST['titolo'] ?? ''),
        'featuring'  => trim($_POST['featuring'] ?? ''),
        'stato_leak' => trim($_POST['stato_leak'] ?? ''),
        'note'       => trim($_POST['note'] ?? ''),
        'utente_id'  => (int) $_SESSION['user-id'],
    ]);
    if (!isOwner(getTrackById($pdo, $updatedTrack->id))) {
        http_response_code(403);
        exit('Non puoi modificare questa traccia.');
    }
    updateTrack($pdo, $updatedTrack);
    header("Location: index.php");
    exit;
}

// 2. Controllo se è stata selezionata una traccia da modificare
$selectedTrack = null;
if (isset($_GET['edit_id'])) {
    $selectedTrack = getTrackById($pdo, (int) $_GET['edit_id']);
    if (!isOwner($selectedTrack)) {
        http_response_code(403);
        exit('Non puoi modificare questa traccia.');
    }
}

$tracks = getAllTracks($pdo);
?>
<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <title>Modifica Tracce - Yandhi</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <?php include __DIR__ . '/navbar.php'; ?>
    <div class="container">
        <h1>✏️ Modifica Tracce Yandhi</h1>

        <?php if ($selectedTrack): ?>
            <!-- Form precompilato con i dati dell'oggetto Track -->
            <h2>Modifica: <?= htmlspecialchars($selectedTrack->titolo) ?></h2>
            <form method="POST" action="modify.php" style="background: #f9f5ff; padding: 20px; border: 1px solid #d8b4fe; border-radius: 6px; margin-bottom: 30px;">
                <input type="hidden" name="id" value="<?= (int) $selectedTrack->id ?>">

                <label for="titolo">Titolo Traccia:</label>
                <input type="text" id="titolo" name="titolo" value="<?= htmlspecialchars($selectedTrack->titolo) ?>" required>

                <label for="featuring">Featuring:</label>
                <input type="text" id="featuring" name="featuring" value="<?= htmlspecialchars($selectedTrack->featuring) ?>" required>

                <label for="stato_leak">Stato del Leak:</label>
                <select id="stato_leak" name="stato_leak">
                    <?php
                    $stati = ["Completa (Leakata)", "Demo / Mumble", "Snippet", "Rilasciata su altro album"];
                    foreach ($stati as $stato) {
                        $selected = ($selectedTrack->leak_status === $stato) ? 'selected' : '';
                        $statoEsc = htmlspecialchars($stato, ENT_QUOTES, 'UTF-8');
                        echo "<option value=\"{$statoEsc}\" {$selected}>{$statoEsc}</option>";
                    }
                    ?>
                </select>

                <label for="note">Note e dettagli produzione:</label>
                <textarea id="note" name="note" rows="4" required><?= htmlspecialchars($selectedTrack->notes) ?></textarea>

                <button type="submit" class="btn btn-edit">Salva Modifiche</button>
                <a href="modify.php" class="btn">Annulla</a>
            </form>
        <?php endif; ?>

        <!-- Tabella per selezionare quale elemento modificare -->
        <table>
            <thead>
                <tr>
                    <th>Titolo</th>
                    <th>Featuring</th>
                    <th>Stato</th>
                    <th>Azione</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($tracks as $track): ?>
                    <tr>
                        <td><strong><?= htmlspecialchars($track->titolo) ?></strong></td>
                        <td><?= htmlspecialchars($track->featuring) ?></td>
                        <td><?= htmlspecialchars($track->leak_status) ?></td>
                        <td>
                            <?php if (isOwner($track)): ?>
                                <a href="modify.php?edit_id=<?= (int) $track->id ?>" class="btn btn-edit">Modifica</a>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</body>
</html>