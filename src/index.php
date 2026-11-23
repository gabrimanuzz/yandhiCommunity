<?php
require_once __DIR__ . '/db.php';
$tracks = getAllTracks($pdo);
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
                </tr>
            </thead>
            <tbody>
                <?php foreach ($tracks as $track): ?>
                    <tr>
                        <td><strong><?= htmlspecialchars($track->titolo) ?></strong></td>
                        <td><?= htmlspecialchars($track->featuring) ?></td>
                        <td><?= htmlspecialchars($track->leak_status) ?></td>
                        <td><?= htmlspecialchars($track->notes) ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</body>
</html>