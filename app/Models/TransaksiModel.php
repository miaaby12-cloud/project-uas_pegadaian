<?php

namespace App\Models;

use CodeIgniter\Model;

class TransaksiModel extends Model
{
    protected $table            = 'transaksi';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $protectFields    = true;
    protected $allowedFields    = [
        'kode', 'gadai_id', 'user_id', 'jenis', 'lama_hari', 'periode', 'sewa_modal',
        'pokok_dibayar', 'total_bayar', 'jumlah_bayar', 'kembalian',
    ];

    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    /** Transaksi lengkap dengan data gadai, nasabah, dan kasir. */
    public function getFull(?int $id = null)
    {
        $builder = $this->select('transaksi.*, gadai.no_sbg, gadai.nama_barang, gadai.pinjaman, nasabah.nama AS nama_nasabah, users.username AS nama_kasir')
            ->join('gadai', 'gadai.id = transaksi.gadai_id')
            ->join('nasabah', 'nasabah.id = gadai.nasabah_id')
            ->join('users', 'users.id = transaksi.user_id', 'left');

        if ($id !== null) {
            return $builder->where('transaksi.id', $id)->first();
        }

        return $builder->orderBy('transaksi.id', 'DESC')->findAll();
    }
}
