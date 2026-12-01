<?php

namespace Tests\Unit;

use App\Domain\FootballMatch;
use App\Domain\MatchResult;
use App\Exceptions\InvalidMatchResultException;
use App\Exceptions\MatchNotFoundException;
use App\Repositories\InMemory\InMemoryMatchRepository;
use App\Services\MatchService;
use PHPUnit\Framework\TestCase;

class MatchTest extends TestCase
{
    public function test_match_result_negative_score_throws_with_data(): void
    {
        try {
            new MatchResult(-1, 2);
            $this->fail('InvalidMatchResultException seharusnya dilempar');
        } catch (InvalidMatchResultException $e) {
            $this->assertSame(-1, $e->getGoalsFor());
            $this->assertSame(2, $e->getGoalsAgainst());
        }
    }

    public function test_match_result_outcome_win_draw_loss(): void
    {
        $this->assertSame('WIN', (new MatchResult(2, 1))->outcome());
        $this->assertSame('DRAW', (new MatchResult(1, 1))->outcome());
        $this->assertSame('LOSS', (new MatchResult(0, 3))->outcome());
    }

    public function test_football_match_record_creates_result(): void
    {
        $match = new FootballMatch('Laskar Biru FC', '2026-12-20');
        $this->assertFalse($match->isFinished());

        $match->record(3, 0);

        $this->assertTrue($match->isFinished());
        $this->assertSame('WIN', $match->getResult()->outcome());
    }

    public function test_match_service_schedule_and_finish(): void
    {
        $service = new MatchService(new InMemoryMatchRepository());
        $scheduled = $service->schedule('Persada United', '2026-12-25');

        $finished = $service->finish($scheduled->getId(), 1, 1);

        $this->assertTrue($finished->isFinished());
        $this->assertSame('DRAW', $finished->getResult()->outcome());
    }

    public function test_finish_unknown_match_throws_not_found(): void
    {
        $service = new MatchService(new InMemoryMatchRepository());

        $this->expectException(MatchNotFoundException::class);
        $service->finish(42, 1, 0);
    }
}
