<?php

declare(strict_types=1);

namespace App\Exceptions;

use Illuminate\Http\JsonResponse;
use InvalidArgumentException;

class InvalidMatchResultException extends InvalidArgumentException
{
    public function __construct(private int $goalsFor, private int $goalsAgainst)
    {
        parent::__construct("Skor tidak valid: {$goalsFor} - {$goalsAgainst} (gol tidak boleh negatif)");
    }

    public function getGoalsFor(): int
    {
        return $this->goalsFor;
    }

    public function getGoalsAgainst(): int
    {
        return $this->goalsAgainst;
    }

    public function render(): JsonResponse
    {
        return new JsonResponse([
            'error' => 'invalid_match_result',
            'message' => $this->getMessage(),
            'goals_for' => $this->goalsFor,
            'goals_against' => $this->goalsAgainst,
        ], 422);
    }
}
