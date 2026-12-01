<?php

declare(strict_types=1);

namespace App\Exceptions;

use Illuminate\Http\JsonResponse;
use RuntimeException;

class MatchNotFoundException extends RuntimeException
{
    public function __construct(private int $matchId)
    {
        parent::__construct("Pertandingan dengan id {$matchId} tidak ditemukan");
    }

    public function getMatchId(): int
    {
        return $this->matchId;
    }

    public function render(): JsonResponse
    {
        return new JsonResponse([
            'error' => 'match_not_found',
            'message' => $this->getMessage(),
            'match_id' => $this->matchId,
        ], 404);
    }
}
