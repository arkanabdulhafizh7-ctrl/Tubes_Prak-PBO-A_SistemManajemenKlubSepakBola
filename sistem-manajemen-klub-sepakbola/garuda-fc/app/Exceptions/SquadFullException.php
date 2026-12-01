<?php

declare(strict_types=1);

namespace App\Exceptions;

use Illuminate\Http\JsonResponse;
use RuntimeException;

class SquadFullException extends RuntimeException
{
    public function __construct(private string $clubName, private int $maxSize)
    {
        parent::__construct("Skuad {$clubName} sudah penuh (maksimal {$maxSize} pemain)");
    }

    public function getClubName(): string
    {
        return $this->clubName;
    }

    public function getMaxSize(): int
    {
        return $this->maxSize;
    }

    public function render(): JsonResponse
    {
        return new JsonResponse([
            'error' => 'squad_full',
            'message' => $this->getMessage(),
            'club' => $this->clubName,
            'max_size' => $this->maxSize,
        ], 409);
    }
}
