# Pegadaian Sinar Papua

Aplikasi web gadai barang jaminan (CodeIgniter 4 + MySQL) — tugas akhir PWEB II. Nama dan data bersifat fiktif.

## Fitur
- Data nasabah dan kategori barang jaminan (LTV dan tarif sewa modal per 15 hari)
- Gadai: taksiran, pinjaman maksimal, jatuh tempo 120 hari, cetak Surat Bukti Gadai
- Perpanjangan (maks. 3 kali) dan penebusan dengan kwitansi
- Lelang barang lewat jatuh tempo (kelebihan dikembalikan ke nasabah)
- Laporan Excel (gadai, transaksi) dan dashboard
- Peran: admin, kasir, owner

## Instalasi
1. `composer install` (bila folder `vendor` belum ada)
2. Buat database `pegadaian_sinar`, lalu impor `pegadaian_sinar.sql`
3. Salin `.env.example` menjadi `.env`, isi username/password MySQL
4. `php spark serve` lalu buka http://localhost:8080

## Akun contoh
| Peran | Username / Email |
|---|---|
| admin | admin / admin@sinarpapua.test |
| kasir | kasir / kasir@sinarpapua.test |
| owner | owner / owner@sinarpapua.test |

Kata sandi awal semua akun: `Gadai#2026` — segera ganti pada pemakaian sebenarnya.
