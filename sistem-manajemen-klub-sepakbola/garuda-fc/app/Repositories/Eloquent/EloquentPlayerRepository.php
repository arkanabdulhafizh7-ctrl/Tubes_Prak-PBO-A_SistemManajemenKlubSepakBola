<?php

declare(strict_types=1);

namespace App\Repositories\Eloquent;

use App\Domain\Player;
use App\Enums\PlayerPosition;
use App\Models\PlayerRecord;
use App\Repositories\Contracts\PlayerRepositoryInterface;

class EloquentPlayerRepository implements PlayerRepositoryInterface
{
    public function all(): array
    {
        return PlayerRecord::orderBy('id')->get()
            ->map(fn (PlayerRecord $record) => $this->toDomain($record))
            ->all();
    }

    public function findById(int $id): ?Player
    {
        $record = PlayerRecord::find($id);

        return $record ? $this->toDomain($record) : null;
    }

    public function save(Player $player): Player
    {
        $record = PlayerRecord::create([
            'name' => $player->getName(),
            'age' => $player->getAge(),
            'position' => $player->getPosition()->value,
            'shirt_number' => $player->getShirtNumber(),
            'base_salary' => $player->getBaseSalary(),
        ]);

        return $this->toDomain($record);
    }

    public function delete(int $id): bool
    {
        $record = PlayerRecord::find($id);

        if (!$record) {
            return false;
        }

        return (bool) $record->delete();
    }

    public function count(): int
    {
        return PlayerRecord::count();
    }

    private function toDomain(PlayerRecord $record): Player
    {
        return new Player(
            $record->name,
            (int) $record->age,
            PlayerPosition::from($record->position),
            (int) $record->shirt_number,
            (float) $record->base_salary,
            (int) $record->id,
        );
    }
}