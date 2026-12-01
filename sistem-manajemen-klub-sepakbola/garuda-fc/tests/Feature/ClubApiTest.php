<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ClubApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_club_endpoint_returns_club_details(): void
    {
        $this->getJson('/api/club')
            ->assertOk()
            ->assertJsonStructure([
                'data' => [
                    'name',
                    'max_squad_size',
                    'current_squad_size',
                    'coach',
                    'total_payroll',
                ],
            ]);
    }
}
