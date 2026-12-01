<?php

declare(strict_types=1);

namespace App\Domain;

class Club
{
    public function __construct(
        private string $name,
        private int $maxSquadSize,
        private Coach $coach,
    ) {
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function getMaxSquadSize(): int
    {
        return $this->maxSquadSize;
    }

    public function getCoach(): Coach
    {
        return $this->coach;
    }
}
