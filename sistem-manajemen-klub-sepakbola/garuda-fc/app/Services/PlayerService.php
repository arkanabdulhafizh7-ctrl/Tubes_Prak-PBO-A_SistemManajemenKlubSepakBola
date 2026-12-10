<?php

declare(strict_types=1);

namespace App\Services;

use App\Domain\Club;
use App\Domain\Player;
use App\Enums\PlayerPosition;
use App\Exceptions\PlayerNotFoundException;
use App\Exceptions\SquadFullException;
use App\Repositories\Contracts\PlayerRepositoryInterface;

class PlayerService
{
    // Dependency injection via constructor
    public function __construct(
        private PlayerRepositoryInterface $players,
        private Club $club,
    ) {
    }

    /** @return Player[] */
    public function list(): array
    {
        return $this->players->all();
    }

    public function get(int $id): Player
    {
        return $this->players->findById($id) ?? throw new PlayerNotFoundException($id);
    }

    public function register(
        string $name,
        int $age,
        PlayerPosition $position,
        int $shirtNumber,
        float $baseSalary,
    ): Player {
        if ($this->players->count() >= $this->club->getMaxSquadSize()) {
            throw new SquadFullException($this->club->getName(), $this->club->getMaxSquadSize());
        }

        return $this->players->save(new Player($name, $age, $position, $shirtNumber, $baseSalary));
    }

    public function delete(int $id): void
    {
        $this->get($id);
        $this->players->delete($id);
    }

    /** Total gaji bulanan: semua pemain + pelatih. */
    public function totalPayroll(): float
    {
        $total = $this->club->getCoach()->calculateSalary();

        foreach ($this->players->all() as $player) {
            $total += $player->calculateSalary();
        }

        return $total;
    }
}