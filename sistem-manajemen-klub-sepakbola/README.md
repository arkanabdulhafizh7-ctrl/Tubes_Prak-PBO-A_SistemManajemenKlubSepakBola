# REST API Sistem Manajemen Klub Sepak Bola (Garuda FC)

> **Garuda FC Management API** adalah REST API yang dibangun dengan framework Laravel 13 dan PHP 8.4 untuk Tugas Besar Praktikum Pemrograman Berorientasi Objek kelas A. API ini berfungsi untuk mengelola data skuad pemain, perhitungan gaji otomatis berdasarkan posisi dan pengalaman, serta pencatatan jadwal dan hasil pertandingan klub sepak bola fiktif Garuda FC. Semua respons berupa JSON, tanpa tampilan web.

---

## Penjelasan Project

**Aplikasi apa:** Sistem backend berbasis REST API untuk manajemen klub sepak bola fiktif **Garuda FC** yang mengelola profil klub, data pelatih, pendaftaran dan daftar pemain, perhitungan total penggajian bulanan (*payroll*), serta penjadwalan dan pencatatan skor pertandingan. Seluruh skema dan data dummy dirancang secara mandiri.

**Untuk siapa:** Admin atau manajer operasional klub sepak bola, serta aplikasi frontend atau mobile yang membutuhkan layanan backend terstruktur untuk mengelola skuad dan jadwal pertandingan.

**Fitur utama:**

- Melihat informasi klub Garuda FC beserta data pelatih, jumlah skuad saat ini terhadap kapasitas maksimal, dan total beban gaji bulanan (*payroll*).
- Melihat seluruh daftar pemain, melihat detail pemain berdasarkan ID, dan mendaftarkan pemain baru dengan perhitungan gaji otomatis berdasarkan posisi (`GK`, `DF`, `MF`, `FW`).
- Melihat daftar jadwal/hasil pertandingan, menjadwalkan pertandingan baru, serta menginput skor akhir yang otomatis menentukan status hasil (`WIN`, `DRAW`, atau `LOSS`).

**Aturan bisnis yang dijaga:**

1. Jumlah pemain di dalam skuad tidak boleh melebihi kapasitas maksimal klub (`25` pemain); pelanggaran memicu `SquadFullException` (`409`).
2. Akses detail pemain atau input hasil pertandingan dengan ID yang tidak terdaftar memicu `PlayerNotFoundException` (`404`) dan `MatchNotFoundException` (`404`).
3. Skor gol pertandingan (`goals_for` dan `goals_against`) tidak boleh bernilai negatif; pelanggaran memicu `InvalidMatchResultException` (`422`).
4. Nomor punggung pemain (`shirt_number`) bersifat unik (`1`–`99`) dan posisi harus sesuai enum `PlayerPosition` (`GK`, `DF`, `MF`, `FW`).

### Pemenuhan Syarat Teknis

| No | Syarat | Wujud di project |
| -- | -------------------------------------------- | ----------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- |
| 1 | Minimal 8 class, satu tanggung jawab | Lebih dari 8 class terpisah per tanggung jawab: Domain (`app/Domain/`: `Person`, `Player`, `Coach`, `Club`, `FootballMatch`, `MatchResult`), Service (`app/Services/`: `PlayerService`, `MatchService`), Repository (`app/Repositories/Eloquent/` & `InMemory/`), Model (`app/Models/`: `PlayerRecord`, `MatchRecord`), dan Controller (`app/Http/Controllers/`: `ClubController`, `PlayerController`, `MatchController`) |
| 2 | Inheritance dan composition | **Inheritance:** abstract class `Person` diturunkan ke `Player` dan `Coach`. **Composition:** `Club` memiliki objek `Coach`, dan `FootballMatch` membuat serta memiliki objek `MatchResult` |
| 3 | Interface dengan minimal 2 implementasi | Interface `App\Contracts\Payable` (`calculateSalary(): float`) diimplementasikan oleh `Player` dan `Coach`. Selain itu `PlayerRepositoryInterface` dan `MatchRepositoryInterface` masing-masing diimplementasikan versi `Eloquent` dan `InMemory` |
| 4 | Enum dengan behavior | `App\Enums\PlayerPosition` (`GK`, `DF`, `MF`, `FW`) memiliki method `salaryMultiplier(): float` dan `label(): string` |
| 5 | Minimal 3 custom exception yang membawa data | 4 custom exception di `app/Exceptions/`: `PlayerNotFoundException` (`playerId`), `SquadFullException` (`clubName`, `maxSize`), `InvalidMatchResultException` (`goalsFor`, `goalsAgainst`), dan `MatchNotFoundException` (`matchId`) |
| 6 | Repository pattern dan DI lewat constructor | `PlayerService` menerima `PlayerRepositoryInterface` & `Club` dan `MatchService` menerima `MatchRepositoryInterface` via constructor; binding interface diatur di `app/Providers/AppServiceProvider.php` |
| 7 | Minimal 8 unit test lulus | 13 unit test di `tests/Unit/` (`MatchTest.php`, `PlayerServiceTest.php`, `SalaryTest.php`) ditambah feature test di `tests/Feature/ClubApiTest.php` — seluruhnya berstatus PASSED |
| 8 | Class diagram (PlantUML) dan ERD | Source PlantUML di `sistem-manajemen-klub-sepakbola/docs/class-diagram.puml`, dan gambar diagram di `docs/diagram/erd.png` serta `docs/diagram/class-diagram.png` |

---

## Instalasi

### Prasyarat

Sebelum memulai, pastikan perangkat sudah memiliki:

- **PHP** >= 8.4 (dengan ekstensi `pdo_sqlite` / `sqlite3` aktif)
- **Composer**
- **Git**
- **Thunder Client** (ekstensi VS Code) atau **Postman** untuk mencoba endpoint

> **Catatan:** Project ini menggunakan database **SQLite** bawaan Laravel sehingga tidak memerlukan XAMPP atau server MySQL tambahan.

### 1. Clone Repository

```bash
git clone https://github.com/arkanabdulhafizh7-ctrl/Tubes_Prak-PBO-A_SistemManajemenKlubSepakBola.git
cd Tubes_Prak-PBO-A_SistemManajemenKlubSepakBola/sistem-manajemen-klub-sepakbola/garuda-fc
```

### 2. Install Dependensi

```bash
composer install
```

### 3. Konfigurasi Environment (.env)

Untuk Windows (CMD):

```bash
copy .env.example .env
```

Untuk Mac, Linux, Git Bash, atau PowerShell:

```bash
cp .env.example .env
```

Pastikan pengaturan database di file `.env` menggunakan SQLite (sudah default dari `.env.example`):

```env
DB_CONNECTION=sqlite
```

Lalu buat file database SQLite kosong:

Untuk Windows (PowerShell):

```powershell
New-Item -Path database\database.sqlite -ItemType File -Force
```

Untuk Mac, Linux, atau Git Bash:

```bash
touch database/database.sqlite
```

### 4. Generate Application Key

```bash
php artisan key:generate
```

### 5. Setup Database

Buat tabel sekaligus isi data dummy (8 pemain fiktif dan 3 pertandingan awal):

```bash
php artisan migrate --seed
```

Untuk mengosongkan database dan mengisi ulang dari awal:

```bash
php artisan migrate:fresh --seed
```

### 6. Jalankan Server

```bash
php artisan serve
```

API dapat diakses di `http://127.0.0.1:8000/api/...`.

### 7. Jalankan Unit Test

```bash
php artisan test
```

### 8. Import Collection API

Import file `Garuda_FC_API_Collection_2.json` ke Thunder Client atau Postman, lalu jalankan request secara berurutan dari nomor 1 sampai 9.

---

## Alur Penggunaan

1. Cek informasi klub, pelatih, kapasitas skuad, dan total gaji bulanan lewat `GET /api/club`.
2. Lihat daftar seluruh pemain awal hasil seeder lewat `GET /api/players`, lalu cek detail salah satu pemain lewat `GET /api/players/1`.
3. Daftarkan pemain baru ke skuad lewat `POST /api/players` (gaji otomatis dikalikan multiplier posisi dan total payroll klub ikut bertambah).
4. Lihat jadwal dan hasil pertandingan yang tersedia lewat `GET /api/matches`.
5. Tambahkan jadwal pertandingan baru lewat `POST /api/matches`.
6. Input skor akhir untuk pertandingan yang belum selesai (misalnya ID `3`) lewat `PUT /api/matches/3/result` untuk menghitung hasil (`WIN`/`DRAW`/`LOSS`) secara otomatis.
7. Uji penanganan error custom exception melalui `GET /api/players/999` (`404`) dan `PUT /api/matches/4/result` dengan skor negatif (`422`).

---

## Endpoint

Semua request memakai header `Accept: application/json`. Untuk method `POST` dan `PUT`, tambahkan header `Content-Type: application/json`.

| Method | URL | Deskripsi | Hasil |
| ------ | ------------------------------------------------- | ------------------------------------------------------------------------------------------------------------------------------------------------------- | ------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- |
| GET | `http://127.0.0.1:8000/api/club` | Menampilkan info klub Garuda FC, pelatih, kapasitas skuad, jumlah pemain saat ini, dan total gaji | **200** `{"data":{"name":"Garuda FC","max_squad_size":25,"current_squad_size":8,"coach":{"name":"Budi Santoso","age":45,"years_experience":12,"salary":32000000},"total_payroll":131150000}}` |
| GET | `http://127.0.0.1:8000/api/players` | Menampilkan semua data pemain di skuad (ditampilkan 1 contoh item) | **200** `{"data":[{"id":1,"name":"Rizky Pratama","age":28,"position":"GK","position_label":"Kiper","shirt_number":1,"base_salary":8000000,"salary":8000000}]}` |
| GET | `http://127.0.0.1:8000/api/players/1` | Menampilkan detail satu pemain berdasarkan ID | **200** `{"data":{"id":1,"name":"Rizky Pratama","age":28,"position":"GK","position_label":"Kiper","shirt_number":1,"base_salary":8000000,"salary":8000000}}` |
| POST | `http://127.0.0.1:8000/api/players` | Mendaftarkan pemain baru.<br>Body: `{"name":"Raka Wijaya","age":21,"position":"FW","shirt_number":7,"base_salary":9500000}` | **201** `{"data":{"id":9,"name":"Raka Wijaya","age":21,"position":"FW","position_label":"Penyerang","shirt_number":7,"base_salary":9500000,"salary":14250000}}` |
| GET | `http://127.0.0.1:8000/api/matches` | Menampilkan semua jadwal dan hasil pertandingan (ditampilkan 1 contoh item) | **200** `{"data":[{"id":1,"opponent":"Laskar Biru FC","match_date":"2026-11-01","finished":true,"goals_for":0,"goals_against":0,"outcome":"DRAW"}]}` |
| POST | `http://127.0.0.1:8000/api/matches` | Menjadwalkan pertandingan baru.<br>Body: `{"opponent":"Rajawali Nusantara FC","match_date":"2026-12-27"}` | **201** `{"data":{"id":4,"opponent":"Rajawali Nusantara FC","match_date":"2026-12-27","finished":false,"goals_for":null,"goals_against":null,"outcome":null}}` |
| PUT | `http://127.0.0.1:8000/api/matches/3/result` | Menginput hasil akhir pertandingan berdasarkan ID.<br>Body: `{"goals_for":3,"goals_against":1}` | **200** `{"data":{"id":3,"opponent":"Bintang Timur FC","match_date":"2026-12-20","finished":true,"goals_for":3,"goals_against":1,"outcome":"WIN"}}` |

### Contoh Respons Error

| Kondisi | Method dan URL | Hasil |
| -------------------------------------------- | --------------------------------------------- | ------------------------------------------------------------------------------------------------------------------------------------------- |
| Pemain tidak ditemukan (`PlayerNotFoundException`) | GET `http://127.0.0.1:8000/api/players/999` | **404** `{"error":"player_not_found","message":"Player dengan id 999 tidak ditemukan","player_id":999}` |
| Pertandingan tidak ditemukan (`MatchNotFoundException`) | PUT `http://127.0.0.1:8000/api/matches/999/result` | **404** `{"error":"match_not_found","message":"Pertandingan dengan id 999 tidak ditemukan","match_id":999}` |
| Skor negatif (`InvalidMatchResultException`) | PUT `http://127.0.0.1:8000/api/matches/4/result` | **422** `{"error":"invalid_match_result","message":"Skor tidak valid: -1 - 2 (gol tidak boleh negatif)","goals_for":-1,"goals_against":2}` |
| Skuad penuh (`SquadFullException`) | POST `http://127.0.0.1:8000/api/players` | **409** `{"error":"squad_full","message":"Skuad Garuda FC sudah penuh (maksimal 25 pemain)","club":"Garuda FC","max_size":25}` |

---

## ERD

![ERD](garuda-fc/docs/diagram/erd.png)

---

## Class Diagram

![DIAGRAM](garuda-fc/docs/uml/image.png)
---

## Tim Pengembang

| Nama | NPM | Kontribusi |
| :-- | :-- | :-- |
| Arkan Abdul Hafizh | 4525210137 | Controller, middleware, routing dan penanganan galat JSON, unit test dan feature test, README, PlantUML |
| Abang Kevin Husein | 4525210102 | Domain (enum, kontrak `Payable`, entity, exception), repository dan database (migrasi, seeder), service, deployment dan pengujian koleksi API |
