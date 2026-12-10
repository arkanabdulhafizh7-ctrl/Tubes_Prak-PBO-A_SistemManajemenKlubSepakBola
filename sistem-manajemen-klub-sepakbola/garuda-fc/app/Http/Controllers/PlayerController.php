<?php

namespace App\Http\Controllers;

use App\Domain\Player;
use App\Enums\PlayerPosition;
use App\Services\PlayerService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PlayerController extends Controller
{
    public function __construct(private PlayerService $service)
    {
    }

    public function index(): JsonResponse
    {
        return response()->json([
            'data' => array_map(fn (Player $p) => $p->toArray(), $this->service->list()),
        ]);
    }

    public function show(int $id): JsonResponse
    {
        return response()->json(['data' => $this->service->get($id)->toArray()]);
    }

    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'name' => 'required|string|max:100',
            'age' => 'required|integer|min:15|max:50',
            'position' => ['required', Rule::enum(PlayerPosition::class)],
            'shirt_number' => 'required|integer|min:1|max:99|unique:players,shirt_number',
            'base_salary' => 'required|numeric|min:0',
        ]);

        $player = $this->service->register(
            $data['name'],
            (int) $data['age'],
            PlayerPosition::from($data['position']),
            (int) $data['shirt_number'],
            (float) $data['base_salary'],
        );

        return response()->json(['data' => $player->toArray()], 201);
    }

    public function destroy(int $id): JsonResponse
    {
        $this->service->delete($id);

        return response()->json([
            'message' => 'Pemain berhasil dihapus.',
        ]);
    }
}