<?php

namespace App\Models;

use CodeIgniter\Model;

class LelangModel extends Model
{
    protected $table            = 'lelang';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $protectFields    = true;
    protected $allowedFields    = ['gadai_id', 'user_id', 'pembeli', 'harga_jual', 'kewajiban', 'kelebihan', 'tanggal_lelang'];

    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    /** Riwayat lelang dengan data barang dan nasabah. */
    public function getFull(): array
    {
        return $this->select('lelang.*, gadai.no_sbg, gadai.nama_barang, gadai.pinjaman, nasabah.nama AS nama_nasabah')
            ->join('gadai', 'gadai.id = lelang.gadai_id')
            ->join('nasabah', 'nasabah.id = gadai.nasabah_id')
            ->orderBy('lelang.id', 'DESC')
            ->findAll();
    }
}
