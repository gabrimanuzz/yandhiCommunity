<?php

class Track {
    public ?int $id;
    public string $titolo;
    public string $featuring;
    public string $leak_status;
    public string $notes;

    public function __construct(?int $id, string $titolo, string $featuring, string $leak_status, string $notes) {
        $this->id = $id;
        $this->titolo = $titolo;
        $this->featuring = $featuring;
        $this->leak_status = $leak_status;
        $this->notes = $notes;
    }
}

?>