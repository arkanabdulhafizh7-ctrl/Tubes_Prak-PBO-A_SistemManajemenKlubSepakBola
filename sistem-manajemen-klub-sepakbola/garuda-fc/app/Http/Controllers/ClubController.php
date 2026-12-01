<?php

namespace App\Http\Controllers;

use App\Domain\Club;
use App\Services\PlayerService;
use Illuminate\Http\JsonResponse;

class ClubController extends Controller
{
    public function show(Club $club, PlayerService $players): JsonResponse
    {
        return response()->json(['data' => [
            'name' => $club->getName(),
            'max_squad_size' => $club->getMaxSquadSize(),
            'current_squad_size' => count($players->list()),
            'coach' => $club->getCoach()->toArray(),
            'total_payroll' => $players->totalPayroll(),
        ]]);
    }
}
