<?php

declare(strict_types=1);

namespace App\Repositories\Eloquent;

use App\Domain\FootballMatch;
use App\Models\MatchRecord;
use App\Repositories\Contracts\MatchRepositoryInterface;

class EloquentMatchRepository implements MatchRepositoryInterface
{
    public function all(): array
    {
        return MatchRecord::orderBy('match_date')->get()
            ->map(fn (MatchRecord $record) => $this->toDomain($record))
            ->all();
    }

    public function findById(int $id): ?FootballMatch
    {
        $record = MatchRecord::find($id);

        return $record ? $this->toDomain($record) : null;
    }

    public function save(FootballMatch $match): FootballMatch
    {
        $result = $match->getResult();
        $data = [
            'opponent' => $match->getOpponent(),
            'match_date' => $match->getMatchDate(),
            'goals_for' => $result?->getGoalsFor(),
            'goals_against' => $result?->getGoalsAgainst(),
        ];

        if ($match->getId() === null) {
            $record = MatchRecord::create($data);
        } else {
            $record = MatchRecord::findOrFail($match->getId());
            $record->update($data);
        }

        return $this->toDomain($record);
    }

    private function toDomain(MatchRecord $record): FootballMatch
    {
        $match = new FootballMatch($record->opponent, (string) $record->match_date, (int) $record->id);

        if ($record->goals_for !== null && $record->goals_against !== null) {
            $match->record((int) $record->goals_for, (int) $record->goals_against);
        }

        return $match;
    }
}
