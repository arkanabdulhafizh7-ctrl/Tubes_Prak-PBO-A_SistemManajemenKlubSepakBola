<?php

declare(strict_types=1);

namespace App\Exceptions;

use Illuminate\Http\JsonResponse;
use RuntimeException;

class PlayerNotFoundException extends RuntimeException
{
    public function __construct(private int $playerId)
    {
        parent::__construct("Player dengan id {$playerId} tidak ditemukan");
    }

    public function getPlayerId(): int
    {
        return $this->playerId;
    }

    public function render(): JsonResponse
    {
        return new JsonResponse([
            'error' => 'player_not_found',
            'message' => $this->getMessage(),
            'player_id' => $this->playerId,
        ], 404);
    }
}
