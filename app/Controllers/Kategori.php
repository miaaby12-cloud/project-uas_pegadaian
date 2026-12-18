<?php

namespace App\Controllers;

use App\Models\KategoriModel;

class Kategori extends CrudController
{
    protected string $route        = 'kategori';
    protected string $judul        = 'Kategori Barang Jaminan';
    protected string $judulTunggal = 'Kategori';
    protected array $searchable    = ['kode', 'nama'];

    public function __construct()
    {
        $this->model   = new KategoriModel();
        $this->fields  = [
            'kode'         => ['label' => 'Kode', 'type' => 'text', 'rules' => 'required|alpha_numeric|max_length[10]|is_unique[kategori.kode,id,{id}]'],
            'nama'         => ['label' => 'Nama Kategori', 'type' => 'text', 'rules' => 'required|max_length[60]'],
            'ltv_persen'   => ['label' => 'Pinjaman Maksimal (% dari taksiran)', 'type' => 'number', 'step' => '0.01', 'rules' => 'required|numeric|greater_than[0]|less_than_equal_to[100]'],
            'tarif_persen' => ['label' => 'Tarif Sewa Modal (% per 15 hari)', 'type' => 'number', 'step' => '0.01', 'rules' => 'required|numeric|greater_than[0]|less_than_equal_to[10]'],
        ];
        $this->columns = [
            'kode'         => ['label' => 'Kode', 'format' => 'text'],
            'nama'         => ['label' => 'Nama', 'format' => 'text'],
            'ltv_persen'   => ['label' => 'Maks. Pinjaman', 'format' => 'persen'],
            'tarif_persen' => ['label' => 'Sewa Modal / 15 hari', 'format' => 'persen'],
        ];
    }

    protected function alasanTidakBisaHapus(int $id): ?string
    {
        if (\Config\Database::connect()->table('gadai')->where('kategori_id', $id)->countAllResults() > 0) {
            return 'Kategori tidak dapat dihapus karena sudah dipakai pada transaksi gadai.';
        }

        return null;
    }
}
