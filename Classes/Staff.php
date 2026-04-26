<?php
require_once __DIR__ . '/Person.php';

class Staff extends Person {
    private string $role;
    private string $email;
    private string $photo;
    private string $slug;

    public function __construct(
        string $name, int $age, string $nationality,
        string $role, string $email, string $photo, string $slug
    ) {
        parent::__construct($name, $age, $nationality);
        $this->role  = $role;
        $this->email = $email;
        $this->photo = $photo;
        $this->slug  = $slug;
    }

    public function getRole(): string  { return $this->role; }
    public function getEmail(): string { return $this->email; }
    public function getPhoto(): string { return $this->photo; }
    public function getSlug(): string  { return $this->slug; }

    public function setRole(string $r): void  { $this->role = $r; }
    public function setEmail(string $e): void { $this->email = $e; }

    // validim me regex
    public function isValidEmail(): bool {
        return (bool) preg_match('/^[\w\.\-]+@[\w\.\-]+\.\w{2,}$/', $this->email);
    }

    public function getInfo(): string {
        return "{$this->name} — {$this->role}";
    }
}