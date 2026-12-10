<?php

declare(strict_types=1);

namespace App\Repositories\InMemory;

use App\Domain\Player;
use App\Repositories\Contracts\PlayerRepositoryInterface;

class InMemoryPlayerRepository implements PlayerRepositoryInterface
{
    /** @var array<int, Player> */
    private array $players = [];

    private int $nextId = 1;

    public function all(): array
    {
        return array_values($this->players);
    }

    public function findById(int $id): ?Player
    {
        return $this->players[$id] ?? null;
    }

    public function save(Player $player): Player
    {
        $saved = $player->withId($this->nextId++);
        $this->players[$saved->getId()] = $saved;

        return $saved;
    }

    public function delete(int $id): bool
    {
        if (!isset($this->players[$id])) {
            return false;
        }

        unset($this->players[$id]);

        return true;
    }

    public function count(): int
    {
        return count($this->players);
    }
}