-- Akun khusus aplikasi Laravel. Password asli hanya ditulis di .env (tidak di-commit).
CREATE USER IF NOT EXISTS 'app_perpus'@'localhost' IDENTIFIED BY 'password123';

-- Tabel milik Laravel (login, sesi, cache, token API)
GRANT SELECT, INSERT, UPDATE, DELETE ON `perpustakaan-damnbro`.users                  TO 'app_perpus'@'localhost';
GRANT SELECT, INSERT, UPDATE, DELETE ON `perpustakaan-damnbro`.sessions               TO 'app_perpus'@'localhost';
GRANT SELECT, INSERT, UPDATE, DELETE ON `perpustakaan-damnbro`.cache                  TO 'app_perpus'@'localhost';
GRANT SELECT, INSERT, UPDATE, DELETE ON `perpustakaan-damnbro`.cache_locks            TO 'app_perpus'@'localhost';
GRANT SELECT, INSERT, UPDATE, DELETE ON `perpustakaan-damnbro`.personal_access_tokens TO 'app_perpus'@'localhost';
GRANT SELECT, INSERT, UPDATE, DELETE ON `perpustakaan-damnbro`.password_reset_tokens  TO 'app_perpus'@'localhost';

-- CRUD buku dan pengguna
GRANT SELECT, INSERT, UPDATE, DELETE ON `perpustakaan-damnbro`.buku     TO 'app_perpus'@'localhost';
GRANT SELECT, INSERT, UPDATE, DELETE ON `perpustakaan-damnbro`.pengguna TO 'app_perpus'@'localhost';

-- Transaksi: tidak ada DELETE (riwayat peminjaman tidak boleh dihapus dari aplikasi)
GRANT SELECT, UPDATE         ON `perpustakaan-damnbro`.eksemplar_buku    TO 'app_perpus'@'localhost';
GRANT SELECT, INSERT, UPDATE ON `perpustakaan-damnbro`.peminjaman        TO 'app_perpus'@'localhost';
GRANT SELECT, INSERT, UPDATE ON `perpustakaan-damnbro`.peminjaman_detail TO 'app_perpus'@'localhost';
GRANT SELECT, UPDATE         ON `perpustakaan-damnbro`.nomor_urut        TO 'app_perpus'@'localhost';

-- Tidak ada: CREATE, DROP, ALTER (migration dijalankan pakai root), akses ke audit_log,
-- dan akses ke database lain.