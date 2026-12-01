<?php

declare(strict_types=1);

namespace App\Repositories\InMemory;

use App\Domain\FootballMatch;
use App\Repositories\Contracts\MatchRepositoryInterface;

class InMemoryMatchRepository implements MatchRepositoryInterface
{
    /** @var array<int, FootballMatch> */
    private array $matches = [];

    private int $nextId = 1;

    public function all(): array
    {
        return array_values($this->matches);
    }

    public function findById(int $id): ?FootballMatch
    {
        return $this->matches[$id] ?? null;
    }

    public function save(FootballMatch $match): FootballMatch
    {
        $saved = $match->getId() === null ? $match->withId($this->nextId++) : $match;
        $this->matches[$saved->getId()] = $saved;

        return $saved;
    }
}
