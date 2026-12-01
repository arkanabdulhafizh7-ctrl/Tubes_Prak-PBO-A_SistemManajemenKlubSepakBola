<?php

declare(strict_types=1);

namespace App\Domain;

use App\Contracts\Payable;
use App\Enums\PlayerPosition;

class Player extends Person implements Payable
{
    public function __construct(
        string $name,
        int $age,
        private PlayerPosition $position,
        private int $shirtNumber,
        private float $baseSalary,
        private ?int $id = null,
    ) {
        parent::__construct($name, $age);
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getPosition(): PlayerPosition
    {
        return $this->position;
    }

    public function getShirtNumber(): int
    {
        return $this->shirtNumber;
    }

    public function getBaseSalary(): float
    {
        return $this->baseSalary;
    }

    public function getRole(): string
    {
        return 'Player';
    }

    public function calculateSalary(): float
    {
        return $this->baseSalary * $this->position->salaryMultiplier();
    }

    /** Mengembalikan salinan Player dengan id dari database. */
    public function withId(int $id): self
    {
        return new self($this->name, $this->age, $this->position, $this->shirtNumber, $this->baseSalary, $id);
    }

    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'age' => $this->age,
            'position' => $this->position->value,
            'position_label' => $this->position->label(),
            'shirt_number' => $this->shirtNumber,
            'base_salary' => $this->baseSalary,
            'salary' => $this->calculateSalary(),
        ];
    }
}
