{{--
    Tabel peminjaman milik anggota.
    Parameter: $daftar (koleksi Peminjaman, sudah memuat detail.eksemplar.buku), $kosong (teks bila kosong)
--}}
<div class="table-responsive">
    <table class="table">
        <thead>
            <tr>
                <th>ID</th>
                <th>Buku</th>
                <th>Tgl Pinjam</th>
                <th>Jatuh Tempo</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
        @forelse ($daftar as $p)
            @php
                $kembali = $p->tanggal_kembali !== null;
                $sisaHari = today()->diffInDays($p->tanggal_harus_kembali, false);
            @endphp
            <tr>
                <td class="cell-id">{{ $p->id_peminjaman }}</td>
                <td>
                    <ul class="book-list">
                        @foreach ($p->detail as $d)
                            <li>
                                <span class="cell-strong">{{ $d->eksemplar->buku->judul ?? '—' }}</span>
                                <span class="cell-sub cell-id">{{ $d->kode_eksemplar }}</span>
                            </li>
                        @endforeach
                    </ul>
                </td>
                <td>{{ $p->tanggal_pinjam->format('d-m-Y') }}</td>
                <td>
                    {{ $p->tanggal_harus_kembali->format('d-m-Y') }}
                    @unless ($kembali)
                        <span class="cell-sub {{ $sisaHari < 0 ? 'text-danger fw-semibold' : '' }}">
                            @if ($sisaHari < 0)
                                lewat {{ abs((int) $sisaHari) }} hari
                            @elseif ($sisaHari == 0)
                                hari ini
                            @else
                                {{ (int) $sisaHari }} hari lagi
                            @endif
                        </span>
                    @endunless
                </td>
                <td>
                    @if ($kembali)
                        <span class="status status-success">Kembali</span>
                        <span class="cell-sub">{{ $p->tanggal_kembali->format('d-m-Y') }}</span>
                    @elseif ($sisaHari < 0)
                        <span class="status status-danger">Terlambat</span>
                    @else
                        <span class="status status-warning">Dipinjam</span>
                    @endif
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="5" class="empty-state">
                    <i class="bi bi-journal-x"></i>
                    {{ $kosong }}
                </td>
            </tr>
        @endforelse
        </tbody>
    </table>
</div>
