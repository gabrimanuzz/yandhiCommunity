<?php
require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/db.php';
$tracks = getAllTracks($pdo, currentUserId());
?>
<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <title>Yandhi Community - Tracklist</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <?php include __DIR__ . '/navbar.php'; ?>
    <div class="container">
        <h1>💿 Yandhi (2018) - Archivio Community</h1>
        <p>Esplora le tracce dell'album mai rilasciato di Kanye West inserite dalla community.</p>

        <table>
            <thead>
                <tr>
                    <th>Titolo Traccia</th>
                    <th>Featuring</th>
                    <th>Stato del Leak</th>
                    <th>Note / Evoluzione</th>
                    <th>Autore</th>
                    <th>Voti</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($tracks as $track): ?>
                    <tr id="traccia-<?= (int) $track->id ?>">
                        <td><strong><?= htmlspecialchars($track->titolo) ?></strong></td>
                        <td><?= htmlspecialchars($track->featuring) ?></td>
                        <td><?= htmlspecialchars($track->leak_status) ?></td>
                        <td><?= htmlspecialchars($track->notes) ?></td>
                        <td><?= htmlspecialchars($track->nomeAutore()) ?></td>
                        <td>
                            <?php if (isLoggedIn()): ?>
                                <form method="POST" action="vote.php" class="vote-form">
                                    <input type="hidden" name="traccia_id" value="<?= (int) $track->id ?>">
                                    <button type="submit" name="valore" value="1" class="vote-btn<?= $track->haVotatoSu() ? ' vote-up-active' : '' ?>">👍 <?= $track->voti_su ?></button>
                                    <button type="submit" name="valore" value="-1" class="vote-btn<?= $track->haVotatoGiu() ? ' vote-down-active' : '' ?>">👎 <?= $track->voti_giu ?></button>
                                </form>
                            <?php else: ?>
                                <span class="vote-count">👍 <?= $track->voti_su ?></span>
                                <span class="vote-count">👎 <?= $track->voti_giu ?></span>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</body>
</html>