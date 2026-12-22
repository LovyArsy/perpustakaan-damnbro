# Sistem Perpustakaan — Tugas Besar Sistem Basis Data (Kelompok 6)

Anggota: Auzan Aditya F, Lovy Armanda Rossy, Moreno Maheswara Anggoro

Aplikasi web perpustakaan (Laravel + MySQL 8) dengan tabel `peminjaman` berisi 1.000.000 baris.

## Arsitektur

```mermaid
flowchart LR
    U[Browser<br/>Blade + Bootstrap] -->|HTTP| L[Laravel 11<br/>PHP 8.3]
    J[Apache JMeter] -->|HTTP API + token| L
    L -->|PDO, user app_perpus| M[(MySQL 8<br/>perpustakaan-damnbro)]
    M -->|mysqldump mingguan| B1[D:\perpustakaan-damnbro-backup\full]
    M -->|binlog per jam| B2[D:\perpustakaan-damnbro-backup\binlog]
    B1 --> B3[Media kedua:<br/>flashdisk / Google Drive]
    B2 --> B3
```

## Kebutuhan
- Laragon (PHP 8.2+, MySQL 8.x), Composer, Git
- Apache JMeter 5.6 (untuk stress test)

## Cara menjalankan
1. Clone dan instal:
   ```
   git clone https://github.com/<akun>/<repo>.git perpustakaan-damnbro
   cd perpustakaan-damnbro
   composer install
   copy .env.example .env
   php artisan key:generate
   ```
2. Buat database `perpustakaan-damnbro` (utf8mb4) di MySQL.
3. Isi `.env` (DB_DATABASE, DB_USERNAME=root untuk langkah 4).
4. Buat tabel dan data (±15 menit):
   ```
   php artisan migrate --seed
   ```
5. Jalankan `database/security/roles.sql` dan `database/security/app_user.sql` sebagai root,
   lalu ubah `.env` ke `DB_USERNAME=app_perpus`.
6. `php artisan serve` → buka http://127.0.0.1:8000

Akun uji (password `password123`): `admin@perpus.test`, `petugas1@perpus.test`.

## Struktur folder penting
| Folder | Isi |
|---|---|
| `database/migrations` | Struktur tabel, view, trigger |
| `database/seeders` | Generator data 1 juta baris |
| `database/security` | Role, hak akses, akun aplikasi |
| `jmeter/` | Rencana uji `.jmx`, data CSV, hasil dashboard |
| `backup/` | Skrip backup otomatis |
| `docs/` | ERD, rencana backup, bukti |
| `schema.sql` | Ekspor struktur database |

## Fitur
...