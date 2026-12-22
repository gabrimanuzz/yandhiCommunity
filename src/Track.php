<?php
class Track {
    public ?int $id;
    public string $titolo;
    public string $featuring;
    public string $leak_status;
    public string $notes;
    public ?int $utente_id;
    public ?string $autore;
    public int $voti_su;
    public int $voti_giu;
    public ?int $voto_utente;

    // Costruisce l'oggetto a partire da una riga (array associativo) restituita dalla query
    public function __construct(array $row) {
        $this->id          = isset($row['id']) ? (int) $row['id'] : null;
        $this->titolo      = (string) ($row['titolo'] ?? '');
        $this->featuring   = (string) ($row['featuring'] ?? '');
        $this->leak_status = (string) ($row['stato_leak'] ?? '');
        $this->notes       = (string) ($row['note'] ?? '');
        $this->utente_id   = isset($row['utente_id']) ? (int) $row['utente_id'] : null;
        $this->autore      = $row['autore'] ?? null;
        $this->voti_su     = (int) ($row['voti_su'] ?? 0);
        $this->voti_giu    = (int) ($row['voti_giu'] ?? 0);
        $this->voto_utente = isset($row['voto_utente']) ? (int) $row['voto_utente'] : null;
    }

    public function isOwnedBy(?int $userId): bool {
        return $userId !== null && $this->utente_id === $userId;
    }

    public function nomeAutore(): string {
        return $this->autore ?? 'Sconosciuto';
    }

    public function haVotatoSu(): bool {
        return $this->voto_utente === 1;
    }

    public function haVotatoGiu(): bool {
        return $this->voto_utente === -1;
    }
}
