<?php

declare(strict_types=1);

namespace App\Domain;

use App\Exceptions\InvalidMatchResultException;

class MatchResult
{
    public function __construct(
        private int $goalsFor,
        private int $goalsAgainst,
    ) {
        if ($goalsFor < 0 || $goalsAgainst < 0) {
            throw new InvalidMatchResultException($goalsFor, $goalsAgainst);
        }
    }

    public function getGoalsFor(): int
    {
        return $this->goalsFor;
    }

    public function getGoalsAgainst(): int
    {
        return $this->goalsAgainst;
    }

    /** WIN, DRAW, atau LOSS dari sudut pandang klub kita. */
    public function outcome(): string
    {
        return match (true) {
            $this->goalsFor > $this->goalsAgainst => 'WIN',
            $this->goalsFor < $this->goalsAgainst => 'LOSS',
            default => 'DRAW',
        };
    }
}
