<?php

require_once __DIR__ . '/Track.php';


$host   = getenv('DB_HOST') ?: 'db';
$dbname = getenv('DB_NAME') ?: 'yandhi_db';
$user   = getenv('DB_USER') ?: 'root';
$pass   = getenv('DB_PASS');

if ($pass === false) {
    die("Configurazione database mancante.");
}

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Errore di connessione database: " . $e->getMessage());
}

function trackSelectSql(): string {
    return "SELECT t.*, u.username AS autore,
            (SELECT COUNT(*) FROM voti v WHERE v.traccia_id = t.id AND v.valore = 1) AS voti_su,
            (SELECT COUNT(*) FROM voti v WHERE v.traccia_id = t.id AND v.valore = -1) AS voti_giu,
            (SELECT v.valore FROM voti v WHERE v.traccia_id = t.id AND v.utente_id = :uid) AS voto_utente
        FROM tracce t
        LEFT JOIN utenti u ON u.id = t.utente_id";
}

function getAllTracks(PDO $pdo, ?int $currentUserId = null): array {
    $stmt = $pdo->prepare(trackSelectSql() . " ORDER BY t.id ASC");
    $stmt->execute([':uid' => $currentUserId]);

    $tracks = [];
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        $tracks[] = new Track($row);
    }

    return $tracks;
}

function getTrackById(PDO $pdo, int $id, ?int $currentUserId = null): ?Track {
    $stmt = $pdo->prepare(trackSelectSql() . " WHERE t.id = :id");
    $stmt->execute([':uid' => $currentUserId, ':id' => $id]);
    $row = $stmt->fetch(PDO::FETCH_ASSOC);

    return $row ? new Track($row) : null;
}

function addTrack(PDO $pdo, Track $t): void {
    $stmt = $pdo->prepare("INSERT INTO tracce (titolo, featuring, stato_leak, note, utente_id) VALUES (?, ?, ?, ?, ?)");
    $stmt->execute([$t->titolo, $t->featuring, $t->leak_status, $t->notes, $t->utente_id]);
}

function updateTrack(PDO $pdo, Track $t): void {
    $stmt = $pdo->prepare("UPDATE tracce SET titolo = ?, featuring = ?, stato_leak = ?, note = ? WHERE id = ? AND utente_id = ?");
    $stmt->execute([$t->titolo, $t->featuring, $t->leak_status, $t->notes, $t->id, $t->utente_id]);
}

function deleteTrack(PDO $pdo, int $id, int $utenteId): void {
    $stmt = $pdo->prepare("DELETE FROM tracce WHERE id = ? AND utente_id = ?");
    $stmt->execute([$id, $utenteId]);
}

function isOwner(?Track $t): bool {
    return $t !== null && $t->isOwnedBy(isset($_SESSION['user-id']) ? (int) $_SESSION['user-id'] : null);
}

// Voto: 1 = pollice su, -1 = pollice giù.
// Nessun voto -> lo inserisce; stesso voto -> lo rimuove; voto opposto -> lo aggiorna.
function voteTrack(PDO $pdo, int $trackId, int $userId, int $value): void {
    if ($value !== 1 && $value !== -1) {
        throw new InvalidArgumentException('Valore del voto non valido');
    }

    $pdo->beginTransaction();
    try {
        $stmt = $pdo->prepare("SELECT valore FROM voti WHERE traccia_id = ? AND utente_id = ? FOR UPDATE");
        $stmt->execute([$trackId, $userId]);
        $current = $stmt->fetchColumn();

        if ($current === false) {
            $stmt = $pdo->prepare("INSERT INTO voti (traccia_id, utente_id, valore) VALUES (?, ?, ?)");
            $stmt->execute([$trackId, $userId, $value]);
        } elseif ((int) $current === $value) {
            $stmt = $pdo->prepare("DELETE FROM voti WHERE traccia_id = ? AND utente_id = ?");
            $stmt->execute([$trackId, $userId]);
        } else {
            $stmt = $pdo->prepare("UPDATE voti SET valore = ? WHERE traccia_id = ? AND utente_id = ?");
            $stmt->execute([$value, $trackId, $userId]);
        }

        $pdo->commit();
    } catch (Throwable $e) {
        $pdo->rollBack();
        throw $e;
    }
}

function findByUsername(PDO $pdo, string $username): ?array {
    $stmt = $pdo->prepare("SELECT id, username, password_hash FROM utenti WHERE username = ?");
    $stmt->execute([$username]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    return $user !== false ? $user : null;
}

function registerUser(PDO $pdo, string $username, string $password): array {
    $username = trim($username);

    if ($username === '' || $password == '') {
        return ['ok' => false, 'error' => 'Inserisci sia nome utente che password'];
    }

    if (strlen($username) < 3 || strlen($username) > 50) { 
        return ['ok'=> false,'error'=> 'Il nome utente deve avere tra 3 e 50 caratteri'];
    }

    if (strlen($password) < 6) {
        return ['ok'=> false,'error'=> "La password deve avere almeno 6 caratteri"];
    }

    if (findByUsername($pdo, $username) !== null) {
        return ["ok"=> false,"error"=> "Nome utente già in uso"];
    }

    $hash = password_hash($password, PASSWORD_DEFAULT);

    $stmt = $pdo->prepare("INSERT INTO utenti (username, password_hash) VALUES (?, ?)");
    $stmt->execute([$username, $hash]);

    return['ok' => true, 'error' => null]; 
}

function authenticateUser(PDO $pdo, string $username, string $password): ?array {
    $user = findByUsername($pdo, trim($username));

    if (!$user) 
        return null;

    if (!password_verify($password, $user['password_hash']))
        return null;

    return $user;
}