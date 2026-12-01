<?php

declare(strict_types=1);

namespace App\Domain;

use App\Contracts\Payable;

class Coach extends Person implements Payable
{
    private const BONUS_PER_YEAR = 1_000_000;

    public function __construct(
        string $name,
        int $age,
        private int $yearsExperience,
        private float $baseSalary,
    ) {
        parent::__construct($name, $age);
    }

    public function getYearsExperience(): int
    {
        return $this->yearsExperience;
    }

    public function getRole(): string
    {
        return 'Coach';
    }

    public function calculateSalary(): float
    {
        return $this->baseSalary + ($this->yearsExperience * self::BONUS_PER_YEAR);
    }

    public function toArray(): array
    {
        return [
            'name' => $this->name,
            'age' => $this->age,
            'years_experience' => $this->yearsExperience,
            'salary' => $this->calculateSalary(),
        ];
    }
}
