<?php

namespace App\Http\Controllers;

use App\Domain\FootballMatch;
use App\Services\MatchService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class MatchController extends Controller
{
    public function __construct(private MatchService $service)
    {
    }

    public function index(): JsonResponse
    {
        return response()->json([
            'data' => array_map(fn (FootballMatch $m) => $m->toArray(), $this->service->list()),
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'opponent' => 'required|string|max:100',
            'match_date' => 'required|date_format:Y-m-d',
        ]);

        $match = $this->service->schedule($data['opponent'], $data['match_date']);

        return response()->json(['data' => $match->toArray()], 201);
    }

    public function finish(Request $request, int $id): JsonResponse
    {
        // Sengaja tanpa min:0 supaya InvalidMatchResultException (custom) yang menangani skor negatif.
        $data = $request->validate([
            'goals_for' => 'required|integer',
            'goals_against' => 'required|integer',
        ]);

        $match = $this->service->finish($id, (int) $data['goals_for'], (int) $data['goals_against']);

        return response()->json(['data' => $match->toArray()]);
    }
}
