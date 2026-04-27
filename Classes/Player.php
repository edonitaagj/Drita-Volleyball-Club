<?php
require_once __DIR__ . '/Person.php';

class Player extends Person {
    private string $position;
    private int    $jerseyNumber;
    private string $slug;      // për URL p.sh. "dilon"
    private string $photo;

    public function __construct(
        string $name, int $age, string $nationality,
        string $position, int $jerseyNumber, string $slug, string $photo
    ) {
        parent::__construct($name, $age, $nationality);
        $this->position     = $position;
        $this->jerseyNumber = $jerseyNumber;
        $this->slug         = $slug;
        $this->photo        = $photo;
    }

    public function getPosition(): string    { return $this->position; }
    public function getJerseyNumber(): int   { return $this->jerseyNumber; }
    public function getSlug(): string        { return $this->slug; }
    public function getPhoto(): string       { return $this->photo; }

    public function setPosition(string $p): void { $this->position = $p; }

    public function getInfo(): string {
        return "#{$this->jerseyNumber} {$this->name} — {$this->position} ({$this->nationality})";
    }
}