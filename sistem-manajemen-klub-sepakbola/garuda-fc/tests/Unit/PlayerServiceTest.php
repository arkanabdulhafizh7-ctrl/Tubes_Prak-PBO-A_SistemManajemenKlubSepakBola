<?php

namespace Tests\Unit;

use App\Domain\Club;
use App\Domain\Coach;
use App\Enums\PlayerPosition;
use App\Exceptions\PlayerNotFoundException;
use App\Exceptions\SquadFullException;
use App\Repositories\InMemory\InMemoryPlayerRepository;
use App\Services\PlayerService;
use PHPUnit\Framework\TestCase;

class PlayerServiceTest extends TestCase
{
    private function makeService(int $maxSquad = 25): PlayerService
    {
        $club = new Club('Test FC', $maxSquad, new Coach('Coach', 40, 0, 10_000_000));

        return new PlayerService(new InMemoryPlayerRepository(), $club);
    }

    public function test_register_player_saves_player_with_id(): void
    {
        $service = $this->makeService();

        $player = $service->register('Rizky', 28, PlayerPosition::GOALKEEPER, 1, 8_000_000);

        $this->assertSame(1, $player->getId());
        $this->assertCount(1, $service->list());
    }

    public function test_get_unknown_player_throws_not_found_with_id(): void
    {
        $service = $this->makeService();

        try {
            $service->get(99);
            $this->fail('PlayerNotFoundException seharusnya dilempar');
        } catch (PlayerNotFoundException $e) {
            $this->assertSame(99, $e->getPlayerId());
        }
    }

    public function test_register_when_squad_full_throws_squad_full(): void
    {
        $service = $this->makeService(1);
        $service->register('A', 20, PlayerPosition::DEFENDER, 2, 5_000_000);

        try {
            $service->register('B', 21, PlayerPosition::DEFENDER, 3, 5_000_000);
            $this->fail('SquadFullException seharusnya dilempar');
        } catch (SquadFullException $e) {
            $this->assertSame('Test FC', $e->getClubName());
            $this->assertSame(1, $e->getMaxSize());
        }
    }

    public function test_total_payroll_sums_players_and_coach(): void
    {
        $service = $this->makeService();
        $service->register('Kiper', 28, PlayerPosition::GOALKEEPER, 1, 5_000_000);

        // pelatih 10.000.000 + kiper 5.000.000 x 1.0
        $this->assertEqualsWithDelta(15_000_000.0, $service->totalPayroll(), 0.01);
    }
}
