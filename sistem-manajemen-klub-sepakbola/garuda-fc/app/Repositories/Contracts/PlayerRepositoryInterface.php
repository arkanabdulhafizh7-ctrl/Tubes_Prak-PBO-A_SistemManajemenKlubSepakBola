<?php

declare(strict_types=1);

namespace App\Repositories\Contracts;

use App\Domain\Player;

interface PlayerRepositoryInterface
{
    /** @return Player[] */
    public function all(): array;

    public function findById(int $id): ?Player;

    public function save(Player $player): Player;

    public function delete(int $id): bool;

    public function count(): int;
}