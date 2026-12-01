<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class DatabaseSeeder extends Seeder
{
    /**
     * Semua data dummy ini karangan sendiri (klub dan pemain fiktif).
     * Aman dijalankan berulang kali (idempotent) dan tidak bergantung pada model Eloquent.
     */
    public function run(): void
    {
        if (! Schema::hasTable('players') || ! Schema::hasTable('matches')) {
            $this->command?->error('Tabel belum ada. Jalankan: php artisan migrate:fresh --seed');

            return;
        }

        $players = [
            ['Rizky Pratama', 28, 'GK', 1, 8_000_000],
            ['Dimas Saputra', 25, 'DF', 4, 9_000_000],
            ['Fajar Nugroho', 27, 'DF', 5, 9_500_000],
            ['Andi Wirawan', 24, 'MF', 8, 10_000_000],
            ['Bayu Kusuma', 26, 'MF', 10, 12_000_000],
            ['Hendra Mahendra', 22, 'MF', 14, 7_000_000],
            ['Eko Firmansyah', 23, 'FW', 9, 11_000_000],
            ['Galih Permana', 29, 'FW', 11, 13_000_000],
        ];

        foreach ($players as [$name, $age, $position, $shirt, $salary]) {
            DB::table('players')->updateOrInsert(
                ['shirt_number' => $shirt],
                [
                    'name' => $name,
                    'age' => $age,
                    'position' => $position,
                    'base_salary' => $salary,
                ]
            );
        }

        $matches = [
            ['Laskar Biru FC', '2026-11-01', 0, 0],
            ['Persada United', '2026-11-15', 2, 1],
            ['Bintang Timur FC', '2026-12-20', null, null],
        ];

        foreach ($matches as [$opponent, $date, $goalsFor, $goalsAgainst]) {
            DB::table('matches')->updateOrInsert(
                ['opponent' => $opponent],
                [
                    'match_date' => $date,
                    'goals_for' => $goalsFor,
                    'goals_against' => $goalsAgainst,
                ]
            );
        }
    }
}
