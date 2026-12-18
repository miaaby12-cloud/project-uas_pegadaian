<?php

namespace App\Controllers;

use App\Models\NasabahModel;

class Nasabah extends CrudController
{
    protected string $route        = 'nasabah';
    protected string $judul        = 'Data Nasabah';
    protected string $judulTunggal = 'Nasabah';
    protected array $searchable    = ['nik', 'nama', 'telepon'];

    public function __construct()
    {
        $this->model   = new NasabahModel();
        $this->fields  = [
            'nik'     => ['label' => 'NIK', 'type' => 'text', 'rules' => 'required|regex_match[/^[0-9]{16}$/]|is_unique[nasabah.nik,id,{id}]'],
            'nama'    => ['label' => 'Nama Nasabah', 'type' => 'text', 'rules' => 'required|max_length[100]'],
            'telepon' => ['label' => 'Telepon', 'type' => 'tel', 'rules' => 'required|regex_match[/^[0-9+\-\s]{8,20}$/]'],
            'alamat'  => ['label' => 'Alamat', 'type' => 'textarea', 'rules' => 'permit_empty|max_length[500]'],
        ];
        $this->columns = [
            'nik'     => ['label' => 'NIK', 'format' => 'text'],
            'nama'    => ['label' => 'Nama', 'format' => 'text'],
            'telepon' => ['label' => 'Telepon', 'format' => 'text'],
            'alamat'  => ['label' => 'Alamat', 'format' => 'text'],
        ];
    }

    protected function alasanTidakBisaHapus(int $id): ?string
    {
        if (\Config\Database::connect()->table('gadai')->where('nasabah_id', $id)->countAllResults() > 0) {
            return 'Nasabah tidak dapat dihapus karena sudah memiliki transaksi gadai.';
        }

        return null;
    }
}
