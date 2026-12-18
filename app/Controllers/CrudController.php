<?php

namespace App\Controllers;

use CodeIgniter\Model;

/**
 * Kerangka CRUD generik untuk tabel master (nasabah, kategori, pengguna).
 * Controller turunan cukup mendefinisikan $fields, $columns, dan (bila perlu) aturan hapus.
 *
 * Format $fields : nama => ['label' =>, 'type' => text|number|tel|email|password|textarea|select,
 *                           'rules' =>, 'options' => [nilai => label] (untuk select)]
 * Format $columns: nama => ['label' =>, 'format' => text|rupiah|angka|badge]
 */
abstract class CrudController extends BaseController
{
    protected Model $model;
    protected string $route        = '';
    protected string $judul        = '';   // contoh: "Data Nasabah"
    protected string $judulTunggal = '';   // contoh: "Nasabah"
    protected string $ikon         = 'bi-list';
    protected array $fields        = [];
    protected array $columns       = [];
    protected array $searchable    = [];

    /** Alasan penolakan penghapusan, atau null jika boleh dihapus. */
    protected function alasanTidakBisaHapus(int $id): ?string
    {
        return null;
    }

    /** Validasi tambahan antar-field; kembalikan pesan galat atau null. */
    protected function validasiTambahan(array $data, ?int $id): ?string
    {
        return null;
    }

    /** Olah data sebelum disimpan (mis. hash kata sandi). */
    protected function sebelumSimpan(array $data, ?int $id): array
    {
        return $data;
    }

    /** Aturan validasi + pesan galat berbahasa Indonesia. */
    protected function aturan(?int $id): array
    {
        $rules = [];
        foreach ($this->fields as $nama => $f) {
            $r = str_replace('{id}', (string) ($id ?? 0), (string) ($f['rules'] ?? 'permit_empty'));
            if ($id !== null && ($f['type'] ?? '') === 'password') {
                $r = 'permit_empty|min_length[8]|max_length[72]';
            }
            $rules[$nama] = [
                'label'  => $f['label'],
                'rules'  => $r,
                'errors' => $this->pesanGalat($f['label'], $r),
            ];
        }

        return $rules;
    }

    private function pesanGalat(string $label, string $rules): array
    {
        $pesan = [];
        foreach (explode('|', $rules) as $r) {
            $nama = explode('[', $r)[0];
            preg_match('/\[(.*)\]$/', $r, $m);
            $n = $m[1] ?? '';
            $pesan[$nama] = match ($nama) {
                'required'              => "$label wajib diisi.",
                'max_length'            => "$label maksimal $n karakter.",
                'min_length'            => "$label minimal $n karakter.",
                'numeric'               => "$label harus berupa angka.",
                'is_natural'            => "$label harus berupa bilangan bulat tidak negatif.",
                'greater_than'          => "$label harus lebih besar dari $n.",
                'greater_than_equal_to' => "$label tidak boleh kurang dari $n.",
                'less_than'             => "$label harus lebih kecil dari $n.",
                'valid_email'           => "Format $label tidak valid.",
                'in_list'               => "$label yang dipilih tidak valid.",
                'regex_match'           => "Format $label tidak sesuai.",
                'alpha_dash'            => "$label hanya boleh berisi huruf, angka, strip, dan garis bawah.",
                'is_unique'             => "$label sudah digunakan.",
                default                 => "$label tidak valid.",
            };
        }

        return $pesan;
    }

    private function ambilInput(?int $id): array
    {
        $data = [];
        foreach ($this->fields as $nama => $f) {
            $nilai = $this->request->getPost($nama);
            $data[$nama] = is_string($nilai) ? trim($nilai) : '';
        }

        return $data;
    }

    public function index()
    {
        $q = trim((string) $this->request->getGet('q'));
        if ($q !== '' && $this->searchable !== []) {
            $this->model->groupStart();
            foreach ($this->searchable as $i => $kolom) {
                $i === 0 ? $this->model->like($kolom, $q) : $this->model->orLike($kolom, $q);
            }
            $this->model->groupEnd();
        }

        return view('crud/index', [
            'title'   => $this->judul,
            'route'   => $this->route,
            'single'  => $this->judulTunggal,
            'columns' => $this->columns,
            'rows'    => $this->model->orderBy('id', 'DESC')->findAll(),
            'q'       => $q,
            'cariAktif' => $this->searchable !== [],
            'bolehHapus' => fn (array $row): bool => $this->bolehTampilHapus($row),
        ]);
    }

    /** Tombol hapus ditampilkan atau disembunyikan untuk baris tertentu. */
    protected function bolehTampilHapus(array $row): bool
    {
        return true;
    }

    public function create()
    {
        return view('crud/form', [
            'title'  => 'Tambah ' . $this->judulTunggal,
            'route'  => $this->route,
            'fields' => $this->fields,
            'action' => base_url($this->route . '/store'),
            'row'    => [],
        ]);
    }

    public function store()
    {
        if (! $this->validate($this->aturan(null))) {
            return $this->backWithErrors($this->validator->getErrors());
        }
        $data = $this->ambilInput(null);
        if ($pesan = $this->validasiTambahan($data, null)) {
            return $this->backWithErrors($pesan);
        }
        $this->model->insert($this->sebelumSimpan($data, null));

        return redirect()->to(base_url($this->route))->with('success', $this->judulTunggal . ' berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $row = $this->model->find($id);
        if (! $row) {
            return redirect()->to(base_url($this->route))->with('error', 'Data tidak ditemukan.');
        }
        unset($row['password']);

        return view('crud/form', [
            'title'  => 'Edit ' . $this->judulTunggal,
            'route'  => $this->route,
            'fields' => $this->fields,
            'action' => base_url($this->route . '/update/' . (int) $id),
            'row'    => $row,
        ]);
    }

    public function update($id)
    {
        $id = (int) $id;
        if (! $this->model->find($id)) {
            return redirect()->to(base_url($this->route))->with('error', 'Data tidak ditemukan.');
        }
        if (! $this->validate($this->aturan($id))) {
            return $this->backWithErrors($this->validator->getErrors());
        }
        $data = $this->ambilInput($id);
        if ($pesan = $this->validasiTambahan($data, $id)) {
            return $this->backWithErrors($pesan);
        }
        $this->model->update($id, $this->sebelumSimpan($data, $id));

        return redirect()->to(base_url($this->route))->with('success', $this->judulTunggal . ' berhasil diperbarui.');
    }

    public function delete($id)
    {
        $id = (int) $id;
        if (! $this->model->find($id)) {
            return redirect()->to(base_url($this->route))->with('error', 'Data tidak ditemukan.');
        }
        if ($alasan = $this->alasanTidakBisaHapus($id)) {
            return redirect()->to(base_url($this->route))->with('error', $alasan);
        }
        $this->model->delete($id);

        return redirect()->to(base_url($this->route))->with('success', $this->judulTunggal . ' berhasil dihapus.');
    }
}
