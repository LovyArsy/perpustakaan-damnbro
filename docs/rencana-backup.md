# Rencana Backup Database perpustakaan-damnbro

## Target
| Target | Nilai | Alasan |
|---|---|---|
| RPO | 1 jam | (jelaskan: binlog disalin tiap jam, jadi data yang hilang paling banyak 1 jam) |
| RTO | 1 jam | (jelaskan: perpustakaan masih bisa melayani manual sebentar, tapi tidak lebih dari 1 jam) |

## Jadwal satu minggu
| Hari / jam | Jenis | Mode | Lokasi simpan |
|---|---|---|---|
| Minggu 01.00 | Full (mysqldump) | Hot | Laptop, HDD eksternal, Google Drive |
| Senin–Sabtu 01.00 | Incremental (binlog harian) | Hot | Laptop, HDD eksternal |
| Setiap jam | Incremental (binlog per jam) | Hot | Laptop, Google Drive |

## Aturan 3-2-1
- 3 salinan: ...
- 2 jenis media: ...
- 1 di lokasi lain: ...
