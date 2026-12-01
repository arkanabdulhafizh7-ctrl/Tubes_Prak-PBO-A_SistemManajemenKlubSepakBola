<?php

declare(strict_types=1);

namespace App\Repositories\Contracts;

use App\Domain\FootballMatch;

interface MatchRepositoryInterface
{
    /** @return FootballMatch[] */
    public function all(): array;

    public function findById(int $id): ?FootballMatch;

    public function save(FootballMatch $match): FootballMatch;
}
