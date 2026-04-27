<?php
class Person {
    protected string $name;
    protected int    $age;
    protected string $nationality;

    public function __construct(string $name, int $age, string $nationality) {
        $this->name        = $name;
        $this->age         = $age;
        $this->nationality = $nationality;
    }

    public function getName(): string        { return $this->name; }
    public function getAge(): int            { return $this->age; }
    public function getNationality(): string { return $this->nationality; }

    public function setName(string $name): void        { $this->name = $name; }
    public function setAge(int $age): void             { $this->age = $age; }
    public function setNationality(string $n): void    { $this->nationality = $n; }

    public function getInfo(): string {
        return "{$this->name}, {$this->age} vjeç, {$this->nationality}";
    }
}  