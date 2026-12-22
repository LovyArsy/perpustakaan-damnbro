-- Dijalankan oleh root SETELAH semua migration (view sudah harus ada)
-- Password di file ini hanya untuk demo lokal. Di sistem nyata password tidak ditulis di repo.

-- 1. Role
CREATE ROLE IF NOT EXISTS 'r_admin', 'r_petugas', 'r_anggota';

-- 2. Hak tiap role (10 pengaturan akses, di luar ownership)
-- (1) Admin: semua hak di database ini
GRANT ALL PRIVILEGES ON `perpustakaan-damnbro`.* TO 'r_admin';

-- (2)-(8) Petugas: melayani peminjaman, tidak boleh melihat data pribadi pengguna
GRANT SELECT ON `perpustakaan-damnbro`.buku TO 'r_petugas';
GRANT SELECT ON `perpustakaan-damnbro`.eksemplar_buku TO 'r_petugas';
GRANT UPDATE (status_eksemplar, kondisi_eksemplar) ON `perpustakaan-damnbro`.eksemplar_buku TO 'r_petugas';
GRANT SELECT, INSERT, UPDATE ON `perpustakaan-damnbro`.peminjaman TO 'r_petugas';
GRANT SELECT, INSERT, UPDATE ON `perpustakaan-damnbro`.peminjaman_detail TO 'r_petugas';
GRANT SELECT (id_pengguna, nama_lengkap, jenis_pengguna, status_akun, batas_maximal, denda)
      ON `perpustakaan-damnbro`.pengguna TO 'r_petugas';
GRANT UPDATE (denda) ON `perpustakaan-damnbro`.pengguna TO 'r_petugas';

-- (9)-(10) Anggota: hanya katalog
GRANT SELECT (isbn, judul, tahun_terbit, format_buku) ON `perpustakaan-damnbro`.buku TO 'r_anggota';
GRANT SELECT ON `perpustakaan-damnbro`.v_katalog TO 'r_anggota';

-- 3. User dan pemberian role
CREATE USER IF NOT EXISTS 'u_admin'@'localhost'   IDENTIFIED BY 'Admin#Perpus2026';
CREATE USER IF NOT EXISTS 'u_petugas'@'localhost' IDENTIFIED BY 'Petugas#Perpus2026';
CREATE USER IF NOT EXISTS 'u_anggota'@'localhost' IDENTIFIED BY 'Anggota#Perpus2026';
CREATE USER IF NOT EXISTS 'u_kepala'@'localhost'  IDENTIFIED BY 'Kepala#Perpus2026';

GRANT 'r_admin'   TO 'u_admin'@'localhost';
GRANT 'r_petugas' TO 'u_petugas'@'localhost';
GRANT 'r_anggota' TO 'u_anggota'@'localhost';

-- Role aktif otomatis saat login (tanpa ini role tidak berlaku)
SET DEFAULT ROLE ALL TO 'u_admin'@'localhost', 'u_petugas'@'localhost', 'u_anggota'@'localhost';

-- 4. WITH GRANT OPTION: kepala perpustakaan boleh meneruskan hak baca laporan ke orang lain
GRANT SELECT ON `perpustakaan-damnbro`.v_ringkasan_bulanan TO 'u_kepala'@'localhost' WITH GRANT OPTION;