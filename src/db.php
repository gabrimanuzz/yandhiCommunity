<?php

require_once __DIR__ . '/Track.php';

$host = 'db';
$dbname = 'yandhi_db';
$user = 'root';
$pass = 'root';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Errore di connessione database: " . $e->getMessage());
}

function getAllTracks(PDO $pdo): array {
    $stmt = $pdo->query("SELECT * FROM tracce ORDER BY id ASC");
    $tracks = [];

    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        $tracks[] = new Track(
            (int) $row['id'],
            $row['titolo'],
            $row['featuring'],
            $row['stato_leak'],
            $row['note']
        );
    }

    return $tracks;
}

function getTrackById(PDO $pdo, int $id): ?Track {
    $stmt = $pdo->prepare("SELECT * FROM tracce WHERE id = ?");
    $stmt->execute([$id]);
    $row = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$row) {
        return null;
    }

    return new Track(
        (int) $row['id'],
        $row['titolo'],
        $row['featuring'],
        $row['stato_leak'],
        $row['note']
    );
}

function addTrack(PDO $pdo, Track $t): void {
    $stmt = $pdo->prepare("INSERT INTO tracce (titolo, featuring, stato_leak, note) VALUES (?, ?, ?, ?)");
    $stmt->execute([$t->titolo, $t->featuring, $t->leak_status, $t->notes]);
}

function updateTrack(PDO $pdo, Track $t): void {
    $stmt = $pdo->prepare("UPDATE tracce SET titolo = ?, featuring = ?, stato_leak = ?, note = ? WHERE id = ?");
    $stmt->execute([$t->titolo, $t->featuring, $t->leak_status, $t->notes, $t->id]);
}

function deleteTrack(PDO $pdo, int $id): void {
    $stmt = $pdo->prepare("DELETE FROM tracce WHERE id = ?");
    $stmt->execute([$id]);
}