<?php
require_once __DIR__ . '/db.php';

require_once __DIR__ . '/auth.php';
requireLogin();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id_da_eliminare'])) {
    $id = (int) $_POST['id_da_eliminare'];
    if (!isOwner(getTrackById($pdo, $id))) {
        http_response_code(403);
        exit('Non puoi eliminare questa traccia.');
    }
    deleteTrack($pdo, $id, (int) $_SESSION['user-id']);
    header("Location: index.php");
    exit;
}

$tracks = getAllTracks($pdo);
?>
<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <title>Elimina Tracce - Yandhi</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <?php include __DIR__ . '/navbar.php'; ?>
    <div class="container">
        <h1>🗑️ Elimina Tracce dalla Community</h1>
        <p>Seleziona la traccia che vuoi rimuovere definitivamente dal database.</p>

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
                            <form method="POST" action="delete.php" onsubmit="return confirm('Sei sicuro di voler eliminare definitivamente <?= htmlspecialchars(addslashes($track->titolo), ENT_QUOTES, 'UTF-8') ?>?');">
                                <input type="hidden" name="id_da_eliminare" value="<?= (int) $track->id ?>">
                                <button type="submit" class="btn btn-danger">Elimina</button>
                            </form>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</body>
</html>