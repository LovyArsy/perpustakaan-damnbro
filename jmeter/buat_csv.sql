cari
USE `perpustakaan-damnbro`;
SELECT cari FROM (
  (SELECT id_pengguna AS cari FROM pengguna ORDER BY RAND() LIMIT 700)
  UNION ALL
  (SELECT SUBSTRING_INDEX(nama_lengkap, ' ', 1) FROM pengguna ORDER BY RAND() LIMIT 300)
) t ORDER BY RAND();

pinjam
WITH u AS (
  SELECT id_pengguna, ROW_NUMBER() OVER (ORDER BY RAND()) AS rn
  FROM pengguna p
  WHERE status_akun = 'Aktif'
    AND NOT EXISTS (SELECT 1 FROM peminjaman pm
                    WHERE pm.id_pengguna = p.id_pengguna AND pm.tanggal_kembali IS NULL)
),
e AS (
  SELECT kode_eksemplar, ROW_NUMBER() OVER (ORDER BY RAND()) AS rn
  FROM eksemplar_buku WHERE status_eksemplar = 'Tersedia'
)
SELECT u.id_pengguna, e.kode_eksemplar
FROM u JOIN e USING (rn)
WHERE rn <= 1000;
