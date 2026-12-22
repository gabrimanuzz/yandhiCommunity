<?php
require_once __DIR__ . '/auth.php';
requireLogin();

require_once __DIR__ . '/db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

$trackId = (int) ($_POST['traccia_id'] ?? 0);
$value   = (int) ($_POST['valore'] ?? 0);

if ($trackId <= 0 || ($value !== 1 && $value !== -1)) {
    http_response_code(400);
    exit('Richiesta non valida.');
}

if (getTrackById($pdo, $trackId) === null) {
    http_response_code(404);
    exit('Traccia non trovata.');
}

try {
    voteTrack($pdo, $trackId, (int) $_SESSION['user-id'], $value);
} catch (PDOException $e) {
    error_log('Errore voto: ' . $e->getMessage());
}

header('Location: index.php#traccia-' . $trackId);
exit;
