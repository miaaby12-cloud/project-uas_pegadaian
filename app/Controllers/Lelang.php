<?php

namespace App\Controllers;

use App\Models\GadaiModel;
use App\Models\LelangModel;

class Lelang extends BaseController
{
    public function index()
    {
        return view('lelang/index', [
            'title'  => 'Lelang Barang Jatuh Tempo',
            'siap'   => (new GadaiModel())->getFull(null, 'jatuh_tempo'),
            'riwayat' => (new LelangModel())->getFull(),
            'hariIni' => date('Y-m-d'),
        ]);
    }

    /** Kewajiban nasabah (pinjaman + sewa modal sampai hari ini) untuk gadai yang siap dilelang. */
    private function periksa(int $id): array|string
    {
        $g = (new GadaiModel())->getFull($id);
        if (! $g) {
            return 'Data gadai tidak ditemukan.';
        }
        if ($g['status'] !== 'aktif') {
            return 'Gadai ini berstatus ' . $g['status'] . ' sehingga tidak dapat dilelang.';
        }
        if ($g['jatuh_tempo'] >= date('Y-m-d')) {
            return 'Gadai belum melewati jatuh tempo (' . date('d-m-Y', strtotime($g['jatuh_tempo'])) . ') sehingga belum dapat dilelang.';
        }
        $hari = GadaiModel::hariBerjalan($g['tanggal_gadai']);
        $h    = GadaiModel::hitungSewa((float) $g['pinjaman'], (float) $g['tarif_persen'], $hari);

        return [$g, $h + ['kewajiban' => (float) $g['pinjaman'] + $h['sewa_modal']]];
    }

    public function create($id)
    {
        $r = $this->periksa((int) $id);
        if (is_string($r)) {
            return redirect()->to(base_url('lelang'))->with('error', $r);
        }

        return view('lelang/form', ['title' => 'Proses Lelang', 'g' => $r[0], 'h' => $r[1]]);
    }

    public function store($id)
    {
        $r = $this->periksa((int) $id);
        if (is_string($r)) {
            return redirect()->to(base_url('lelang'))->with('error', $r);
        }
        [$g, $h] = $r;

        $rules = [
            'pembeli'    => ['label' => 'Pembeli', 'rules' => 'required|max_length[100]',
                'errors' => ['required' => 'Nama pembeli wajib diisi.', 'max_length' => 'Nama pembeli maksimal 100 karakter.']],
            'harga_jual' => ['label' => 'Harga jual', 'rules' => 'required|numeric|greater_than[0]',
                'errors' => ['required' => 'Harga jual wajib diisi.', 'numeric' => 'Harga jual harus berupa angka.', 'greater_than' => 'Harga jual harus lebih besar dari 0.']],
        ];
        if (! $this->validate($rules)) {
            return $this->backWithErrors($this->validator->getErrors());
        }
        $harga = (float) $this->request->getPost('harga_jual');
        if ($harga < (float) $g['pinjaman']) {
            return $this->backWithErrors('Harga jual minimal sebesar uang pinjaman (' . rupiah($g['pinjaman']) . ').');
        }

        $db = \Config\Database::connect();
        $db->transBegin();
        try {
            $db->table('gadai')->set('status', 'lelang')->set('updated_at', date('Y-m-d H:i:s'))
                ->where('id', $g['id'])->where('status', 'aktif')->update();
            if ($db->affectedRows() !== 1) {
                throw new \DomainException('Gadai sudah diproses. Muat ulang halaman.');
            }
            $ok = (new LelangModel())->insert([
                'gadai_id'       => (int) $g['id'],
                'user_id'        => (int) session()->get('user_id'),
                'pembeli'        => trim((string) $this->request->getPost('pembeli')),
                'harga_jual'     => $harga,
                'kewajiban'      => $h['kewajiban'],
                'kelebihan'      => max(0.0, $harga - $h['kewajiban']),
                'tanggal_lelang' => date('Y-m-d'),
            ]);
            if (! $ok) {
                throw new \RuntimeException('Gagal menyimpan data lelang.');
            }
            $db->transCommit();
        } catch (\DomainException $e) {
            $db->transRollback();
            return $this->backWithErrors($e->getMessage());
        } catch (\Throwable $e) {
            $db->transRollback();
            log_message('error', 'Lelang::store gagal: ' . $e->getMessage());
            return $this->backWithErrors('Data lelang gagal disimpan. Silakan coba lagi.');
        }

        return redirect()->to(base_url('lelang'))->with('success', 'Lelang dicatat. Kelebihan hasil lelang: ' . rupiah(max(0.0, $harga - $h['kewajiban'])) . '.');
    }
}
