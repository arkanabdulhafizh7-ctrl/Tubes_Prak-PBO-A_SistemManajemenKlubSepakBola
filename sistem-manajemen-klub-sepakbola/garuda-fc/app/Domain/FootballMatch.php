<?php

declare(strict_types=1);

namespace App\Domain;

/**
 * Catatan: nama "Match" tidak boleh dipakai di PHP 8 (reserved keyword),
 * jadi class-nya bernama FootballMatch.
 * FootballMatch memiliki MatchResult (composition): hasil dibuat dan
 * dimiliki oleh pertandingan itu sendiri.
 */
class FootballMatch
{
    private ?MatchResult $result = null;

    public function __construct(
        private string $opponent,
        private string $matchDate,
        private ?int $id = null,
    ) {
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getOpponent(): string
    {
        return $this->opponent;
    }

    public function getMatchDate(): string
    {
        return $this->matchDate;
    }

    public function getResult(): ?MatchResult
    {
        return $this->result;
    }

    public function isFinished(): bool
    {
        return $this->result !== null;
    }

    public function record(int $goalsFor, int $goalsAgainst): void
    {
        $this->result = new MatchResult($goalsFor, $goalsAgainst);
    }

    public function withId(int $id): self
    {
        $copy = new self($this->opponent, $this->matchDate, $id);
        $copy->result = $this->result;

        return $copy;
    }

    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'opponent' => $this->opponent,
            'match_date' => $this->matchDate,
            'finished' => $this->isFinished(),
            'goals_for' => $this->result?->getGoalsFor(),
            'goals_against' => $this->result?->getGoalsAgainst(),
            'outcome' => $this->result?->outcome(),
        ];
    }
}
