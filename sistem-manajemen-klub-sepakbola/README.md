# Garuda FC Management API

Tugas Besar Praktikum PBO A - Sistem Manajemen Klub Sepak Bola (backend API, Laravel, JSON, tanpa UI).
Klub dan semua data dummy adalah karangan sendiri (fiktif).

Anggota: Arkan Abdul Hafizh (4525210137), Kevin Husein (4525210102)

## Cara Instalasi
Folder ini berisi kode yang ditimpa ke project Laravel baru (PHP 8.4, SQLite default Laravel).

```bash
composer create-project laravel/laravel garuda-fc
cd garuda-fc
php artisan install:api          # membuat routes/api.php (jawab "no" jika ditanya migrate)
# salin isi folder ini (app, database, routes, tests, docs) ke dalam garuda-fc, pilih replace/overwrite
php artisan migrate:fresh --seed # jika ditanya membuat database.sqlite, jawab yes
php artisan test                 # menjalankan unit test
php artisan serve
```

Saat memakai Postman/curl, kirim header `Accept: application/json`.

## Daftar Endpoint
| Method | URL | Keterangan |
|---|---|---|
| GET | /api/club | Info klub, pelatih, jumlah skuad, total gaji |
| GET | /api/players | Daftar pemain |
| GET | /api/players/{id} | Detail pemain (404 jika tidak ada) |
| POST | /api/players | Tambah pemain: name, age, position (GK/DF/MF/FW), shirt_number, base_salary (409 jika skuad penuh) |
| GET | /api/matches | Daftar pertandingan |
| POST | /api/matches | Jadwalkan pertandingan: opponent, match_date (Y-m-d) |
| PUT | /api/matches/{id}/result | Isi hasil: goals_for, goals_against (422 jika skor negatif) |

## Pemenuhan 8 Syarat Teknis
1. Class: Person, Player, Coach, Club, FootballMatch, MatchResult, PlayerService, MatchService, repository, controller, dst (lebih dari 8)
2. Inheritance: Person -> Player, Coach. Composition: FootballMatch memiliki MatchResult, Club memiliki Coach
3. Interface: Payable dipakai Player dan Coach
4. Enum berperilaku: PlayerPosition (salaryMultiplier, label)
5. Custom exception: PlayerNotFoundException, SquadFullException, InvalidMatchResultException, MatchNotFoundException (semua membawa data)
6. Repository Pattern + DI via constructor (PlayerService, MatchService); binding di AppServiceProvider
7. Unit test: 13 test di tests/Unit
8. Diagram PlantUML: folder docs/ (class diagram + 2 sequence diagram)

## Catatan
Class bernama `FootballMatch` karena `Match` adalah reserved keyword di PHP 8.
