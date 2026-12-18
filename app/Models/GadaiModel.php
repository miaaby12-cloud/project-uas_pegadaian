<?php

namespace App\Models;

use CodeIgniter\Model;

class GadaiModel extends Model
{
    public const TENOR_HARI         = 120;      // masa gadai standar sebelum jatuh tempo
    public const PERIODE_HARI       = 15;       // satu periode sewa modal
    public const MAKS_PERPANJANGAN  = 3;        // batas perpanjangan (gadai ulang)
    public const PINJAMAN_MINIMAL   = 50000;

    protected $table            = 'gadai';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $protectFields    = true;
    protected $allowedFields    = [
        'no_sbg', 'nasabah_id', 'kategori_id', 'user_id', 'nama_barang', 'keterangan', 'taksiran',
        'pinjaman', 'tarif_persen', 'tanggal_gadai', 'jatuh_tempo', 'perpanjangan_ke', 'status',
    ];

    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    /** Jumlah hari sejak tanggal gadai sampai tanggal acuan (minimal 0). */
    public static function hariBerjalan(string $tanggalGadai, ?string $acuan = null): int
    {
        $awal  = new \DateTimeImmutable($tanggalGadai);
        $akhir = new \DateTimeImmutable($acuan ?? 'today');

        return max(0, (int) $awal->diff($akhir)->format('%r%a'));
    }

    /** Jumlah periode sewa modal (per 15 hari, dibulatkan ke atas, minimal 1). */
    public static function hitungPeriode(int $hari): int
    {
        return max(1, (int) ceil($hari / self::PERIODE_HARI));
    }

    /**
     * Sewa modal = pinjaman x tarif% x jumlah periode, dibulatkan ke atas per Rp 1.000.
     *
     * @return array{hari: int, periode: int, sewa_modal: float}
     */
    public static function hitungSewa(float $pinjaman, float $tarifPersen, int $hari): array
    {
        $periode = self::hitungPeriode($hari);
        $sewa    = ceil($pinjaman * $tarifPersen / 100 * $periode / 1000) * 1000;

        return ['hari' => $hari, 'periode' => $periode, 'sewa_modal' => (float) $sewa];
    }

    /** Pinjaman maksimal untuk taksiran dan LTV tertentu, dibulatkan ke bawah per Rp 1.000. */
    public static function pinjamanMaksimal(float $taksiran, float $ltvPersen): float
    {
        return floor($taksiran * $ltvPersen / 100 / 1000) * 1000;
    }

    /** Gadai lengkap dengan nasabah, kategori, dan kasir. */
    public function getFull(?int $id = null, ?string $status = null)
    {
        $builder = $this->select('gadai.*, nasabah.nama AS nama_nasabah, nasabah.nik, nasabah.telepon AS telepon_nasabah, '
                . 'kategori.nama AS nama_kategori, kategori.ltv_persen, users.username AS nama_kasir')
            ->join('nasabah', 'nasabah.id = gadai.nasabah_id')
            ->join('kategori', 'kategori.id = gadai.kategori_id')
            ->join('users', 'users.id = gadai.user_id', 'left');

        if ($id !== null) {
            return $builder->where('gadai.id', $id)->first();
        }
        if ($status === 'jatuh_tempo') {
            $builder->where('gadai.status', 'aktif')->where('gadai.jatuh_tempo <', date('Y-m-d'));
        } elseif (in_array($status, ['aktif', 'lunas', 'lelang'], true)) {
            $builder->where('gadai.status', $status);
        }

        return $builder->orderBy('gadai.id', 'DESC')->findAll();
    }
}
