<?php

declare(strict_types=1);

namespace App\Services;

use App\Domain\FootballMatch;
use App\Exceptions\MatchNotFoundException;
use App\Repositories\Contracts\MatchRepositoryInterface;

class MatchService
{
    public function __construct(private MatchRepositoryInterface $matches)
    {
    }

    /** @return FootballMatch[] */
    public function list(): array
    {
        return $this->matches->all();
    }

    public function schedule(string $opponent, string $matchDate): FootballMatch
    {
        return $this->matches->save(new FootballMatch($opponent, $matchDate));
    }

    public function finish(int $id, int $goalsFor, int $goalsAgainst): FootballMatch
    {
        $match = $this->matches->findById($id) ?? throw new MatchNotFoundException($id);
        $match->record($goalsFor, $goalsAgainst);

        return $this->matches->save($match);
    }
}
