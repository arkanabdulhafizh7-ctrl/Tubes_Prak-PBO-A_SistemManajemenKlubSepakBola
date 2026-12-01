<?php

namespace Tests\Unit;

use App\Contracts\Payable;
use App\Domain\Coach;
use App\Domain\Person;
use App\Domain\Player;
use App\Enums\PlayerPosition;
use PHPUnit\Framework\TestCase;

class SalaryTest extends TestCase
{
    public function test_player_salary_uses_position_multiplier(): void
    {
        $forward = new Player('Eko', 23, PlayerPosition::FORWARD, 9, 10_000_000);

        $this->assertEqualsWithDelta(15_000_000.0, $forward->calculateSalary(), 0.01);
    }

    public function test_goalkeeper_has_lowest_multiplier_than_forward(): void
    {
        $this->assertLessThan(
            PlayerPosition::FORWARD->salaryMultiplier(),
            PlayerPosition::GOALKEEPER->salaryMultiplier()
        );
        $this->assertSame('Kiper', PlayerPosition::GOALKEEPER->label());
    }

    public function test_coach_salary_includes_experience_bonus(): void
    {
        $coach = new Coach('Budi', 45, 10, 20_000_000);

        $this->assertEqualsWithDelta(30_000_000.0, $coach->calculateSalary(), 0.01);
    }

    public function test_player_and_coach_implement_payable_and_extend_person(): void
    {
        $player = new Player('Andi', 24, PlayerPosition::MIDFIELDER, 8, 5_000_000);
        $coach = new Coach('Budi', 45, 1, 5_000_000);

        $this->assertInstanceOf(Payable::class, $player);
        $this->assertInstanceOf(Payable::class, $coach);
        $this->assertInstanceOf(Person::class, $player);
        $this->assertInstanceOf(Person::class, $coach);
        $this->assertSame('Player', $player->getRole());
        $this->assertSame('Coach', $coach->getRole());
    }
}
