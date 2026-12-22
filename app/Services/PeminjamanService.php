<?php

namespace App\Services;

use App\Exceptions\TransaksiGagal;
use Illuminate\Support\Facades\DB;

class PeminjamanService
{
    private const LAMA_PINJAM    = ['Mahasiswa' => 14, 'Dosen' => 30, 'Umum' => 7];
    private const DENDA_PER_HARI = 1000;
    private const KONDISI        = ['Baik', 'Cukup', 'Rusak Ringan', 'Rusak Berat'];

    /**
     * Membuat peminjaman baru. Mengubah 3 tabel dalam 1 transaksi.
     * @return string id_peminjaman yang baru dibuat
     */
    public function pinjam(string $idPengguna, array $kodeEksemplar): string
    {
        $kode = array_values(array_unique(array_map('strtoupper', array_filter(array_map('trim', $kodeEksemplar)))));
        sort($kode); // urutan kunci selalu sama -> mengurangi risiko deadlock
        if (count($kode) === 0) {
            throw new TransaksiGagal('Isi minimal satu kode eksemplar.');
        }

        // Argumen 3 = ulangi otomatis sampai 3 kali kalau terjadi deadlock
        return DB::transaction(function () use ($idPengguna, $kode) {
            // 1. Kunci baris pengguna (cegah satu pengguna melewati batas lewat 2 transaksi bersamaan)
            $pengguna = DB::table('pengguna')->where('id_pengguna', $idPengguna)->lockForUpdate()->first();
            if (! $pengguna) {
                throw new TransaksiGagal("Pengguna {$idPengguna} tidak ditemukan.");
            }
            if ($pengguna->status_akun !== 'Aktif') {
                throw new TransaksiGagal("Akun {$idPengguna} berstatus {$pengguna->status_akun}.");
            }

            // 2. Cek aturan: tidak punya buku terlambat, dan tidak melebihi batas pinjam
            $aktif = DB::table('peminjaman_detail as d')
                ->join('peminjaman as p', 'p.id_peminjaman', '=', 'd.id_peminjaman')
                ->where('p.id_pengguna', $idPengguna)
                ->whereNull('p.tanggal_kembali');

            if ((clone $aktif)->where('p.tanggal_harus_kembali', '<', today()->toDateString())->exists()) {
                throw new TransaksiGagal('Pengguna masih punya buku yang terlambat dikembalikan.');
            }
            $sedangDipinjam = $aktif->count();
            if ($sedangDipinjam + count($kode) > $pengguna->batas_maximal) {
                throw new TransaksiGagal("Melebihi batas pinjam: sedang meminjam {$sedangDipinjam}, batas {$pengguna->batas_maximal}.");
            }

            // 3. Kunci eksemplar yang dipilih, lalu pastikan semuanya Tersedia
            $eksemplar = DB::table('eksemplar_buku')->whereIn('kode_eksemplar', $kode)
                ->orderBy('kode_eksemplar')->lockForUpdate()->get()->keyBy('kode_eksemplar');

            foreach ($kode as $k) {
                if (! isset($eksemplar[$k])) {
                    throw new TransaksiGagal("Eksemplar {$k} tidak ditemukan.");
                }
                if ($eksemplar[$k]->status_eksemplar !== 'Tersedia') {
                    throw new TransaksiGagal("Eksemplar {$k} sedang berstatus {$eksemplar[$k]->status_eksemplar}.");
                }
            }

            // 4. Tulis ke 3 tabel
            $idPinjam = sprintf('PMJ%07d', $this->nomorBerikutnya('peminjaman'));
            DB::table('peminjaman')->insert([
                'id_peminjaman'         => $idPinjam,
                'id_pengguna'           => $idPengguna,
                'tanggal_pinjam'        => today()->toDateString(),
                'tanggal_harus_kembali' => today()->addDays(self::LAMA_PINJAM[$pengguna->jenis_pengguna])->toDateString(),
                'tanggal_kembali'       => null,
            ]);

            foreach ($kode as $k) {
                DB::table('peminjaman_detail')->insert([
                    'id_detail'            => sprintf('DTL%07d', $this->nomorBerikutnya('detail')),
                    'id_peminjaman'        => $idPinjam,
                    'kode_eksemplar'       => $k,
                    'kondisi_saat_pinjam'  => $eksemplar[$k]->kondisi_eksemplar,
                    'kondisi_saat_kembali' => null,
                ]);
            }

            DB::table('eksemplar_buku')->whereIn('kode_eksemplar', $kode)
                ->update(['status_eksemplar' => 'Dipinjam']);

            return $idPinjam;
        }, 3);
    }

    /**
     * Mengembalikan semua buku dalam satu peminjaman.
     * @param array $kondisiKembali ['EKS0000001' => 'Baik', ...]
     * @return int denda yang dikenakan (rupiah)
     */
    public function kembalikan(string $idPeminjaman, array $kondisiKembali): int
    {
        return DB::transaction(function () use ($idPeminjaman, $kondisiKembali) {
            $awal = DB::table('peminjaman')->where('id_peminjaman', $idPeminjaman)->first();
            if (! $awal) {
                throw new TransaksiGagal("Peminjaman {$idPeminjaman} tidak ditemukan.");
            }

            // Urutan kunci sama dengan pinjam(): pengguna dulu, baru yang lain
            DB::table('pengguna')->where('id_pengguna', $awal->id_pengguna)->lockForUpdate()->first();
            $pinjam = DB::table('peminjaman')->where('id_peminjaman', $idPeminjaman)->lockForUpdate()->first();
            if ($pinjam->tanggal_kembali !== null) {
                throw new TransaksiGagal("Peminjaman {$idPeminjaman} sudah dikembalikan.");
            }

            $detail = DB::table('peminjaman_detail')->where('id_peminjaman', $idPeminjaman)->get();
            DB::table('eksemplar_buku')->whereIn('kode_eksemplar', $detail->pluck('kode_eksemplar'))
                ->orderBy('kode_eksemplar')->lockForUpdate()->get();

            foreach ($detail as $d) {
                $kondisi = $kondisiKembali[$d->kode_eksemplar] ?? $d->kondisi_saat_pinjam;
                if (! in_array($kondisi, self::KONDISI, true)) {
                    throw new TransaksiGagal("Kondisi '{$kondisi}' tidak valid.");
                }
                DB::table('peminjaman_detail')->where('id_detail', $d->id_detail)
                    ->update(['kondisi_saat_kembali' => $kondisi]);
                DB::table('eksemplar_buku')->where('kode_eksemplar', $d->kode_eksemplar)->update([
                    'kondisi_eksemplar' => $kondisi,
                    'status_eksemplar'  => $kondisi === 'Rusak Berat' ? 'Rusak' : 'Tersedia',
                ]);
            }

            $hariIni = today();
            DB::table('peminjaman')->where('id_peminjaman', $idPeminjaman)
                ->update(['tanggal_kembali' => $hariIni->toDateString()]);

            $hariTelat = intdiv($hariIni->getTimestamp() - strtotime($pinjam->tanggal_harus_kembali), 86400);
            $denda = max(0, $hariTelat) * self::DENDA_PER_HARI;
            if ($denda > 0) {
                DB::table('pengguna')->where('id_pengguna', $pinjam->id_pengguna)->increment('denda', $denda);
            }

            return $denda;
        }, 3);
    }

    /** Nomor urut atomik: aman walau banyak transaksi berjalan bersamaan */
    private function nomorBerikutnya(string $nama): int
    {
        DB::update('UPDATE nomor_urut SET nilai = LAST_INSERT_ID(nilai + 1) WHERE nama = ?', [$nama]);
        return (int) DB::selectOne('SELECT LAST_INSERT_ID() AS id')->id;
    }
}
