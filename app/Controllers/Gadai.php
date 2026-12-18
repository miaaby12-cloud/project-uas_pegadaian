<?php

namespace App\Controllers;

use App\Models\GadaiModel;
use App\Models\KategoriModel;
use App\Models\NasabahModel;
use App\Models\TransaksiModel;

class Gadai extends BaseController
{
    protected GadaiModel $gadaiModel;

    public function __construct()
    {
        $this->gadaiModel = new GadaiModel();
    }

    public function index()
    {
        $status = (string) $this->request->getGet('status');
        if (! in_array($status, ['aktif', 'lunas', 'lelang', 'jatuh_tempo'], true)) {
            $status = '';
        }

        return view('gadai/index', [
            'title'  => 'Gadai Barang',
            'gadai'  => $this->gadaiModel->getFull(null, $status),
            'status' => $status,
            'hariIni' => date('Y-m-d'),
        ]);
    }

    public function create()
    {
        return view('gadai/create', [
            'title'    => 'Gadai Baru',
            'nasabah'  => (new NasabahModel())->orderBy('nama', 'ASC')->findAll(),
            'kategori' => (new KategoriModel())->orderBy('nama', 'ASC')->findAll(),
            'tenor'    => GadaiModel::TENOR_HARI,
            'minimal'  => GadaiModel::PINJAMAN_MINIMAL,
        ]);
    }

    public function store()
    {
        $rules = [
            'nasabah_id'  => ['label' => 'Nasabah', 'rules' => 'required|is_natural_no_zero|is_not_unique[nasabah.id]',
                'errors' => ['required' => 'Nasabah wajib dipilih.', 'is_not_unique' => 'Nasabah tidak ditemukan.', 'is_natural_no_zero' => 'Nasabah wajib dipilih.']],
            'kategori_id' => ['label' => 'Kategori', 'rules' => 'required|is_natural_no_zero|is_not_unique[kategori.id]',
                'errors' => ['required' => 'Kategori wajib dipilih.', 'is_not_unique' => 'Kategori tidak ditemukan.', 'is_natural_no_zero' => 'Kategori wajib dipilih.']],
            'nama_barang' => ['label' => 'Nama barang', 'rules' => 'required|max_length[120]',
                'errors' => ['required' => 'Nama barang wajib diisi.', 'max_length' => 'Nama barang maksimal 120 karakter.']],
            'keterangan'  => ['label' => 'Keterangan', 'rules' => 'permit_empty|max_length[500]',
                'errors' => ['max_length' => 'Keterangan maksimal 500 karakter.']],
            'taksiran'    => ['label' => 'Nilai taksiran', 'rules' => 'required|numeric|greater_than[0]|less_than[100000000000]',
                'errors' => ['required' => 'Nilai taksiran wajib diisi.', 'numeric' => 'Nilai taksiran harus berupa angka.', 'greater_than' => 'Nilai taksiran harus lebih besar dari 0.', 'less_than' => 'Nilai taksiran terlalu besar.']],
            'pinjaman'    => ['label' => 'Uang pinjaman', 'rules' => 'required|numeric',
                'errors' => ['required' => 'Uang pinjaman wajib diisi.', 'numeric' => 'Uang pinjaman harus berupa angka.']],
        ];
        if (! $this->validate($rules)) {
            return $this->backWithErrors($this->validator->getErrors());
        }

        // Aturan pinjaman dibaca dari kategori di database, bukan dari input form
        $kategori = (new KategoriModel())->find((int) $this->request->getPost('kategori_id'));
        $taksiran = (float) $this->request->getPost('taksiran');
        $pinjaman = (float) $this->request->getPost('pinjaman');
        $maks     = GadaiModel::pinjamanMaksimal($taksiran, (float) $kategori['ltv_persen']);

        if ($pinjaman < GadaiModel::PINJAMAN_MINIMAL) {
            return $this->backWithErrors('Uang pinjaman minimal ' . rupiah(GadaiModel::PINJAMAN_MINIMAL) . '.');
        }
        if ($pinjaman > $maks) {
            return $this->backWithErrors('Uang pinjaman maksimal ' . rupiah($maks) . ' (' . rtrim(rtrim(number_format((float) $kategori['ltv_persen'], 2, ',', '.'), '0'), ',') . '% dari taksiran).');
        }

        $hariIni = new \DateTimeImmutable('today');
        $id = $this->gadaiModel->insert([
            'no_sbg'          => 'SBG-' . date('YmdHis') . random_int(10, 99),
            'nasabah_id'      => (int) $this->request->getPost('nasabah_id'),
            'kategori_id'     => (int) $kategori['id'],
            'user_id'         => (int) session()->get('user_id'),
            'nama_barang'     => trim((string) $this->request->getPost('nama_barang')),
            'keterangan'      => trim((string) $this->request->getPost('keterangan')),
            'taksiran'        => $taksiran,
            'pinjaman'        => $pinjaman,
            'tarif_persen'    => (float) $kategori['tarif_persen'],
            'tanggal_gadai'   => $hariIni->format('Y-m-d'),
            'jatuh_tempo'     => $hariIni->modify('+' . GadaiModel::TENOR_HARI . ' days')->format('Y-m-d'),
            'perpanjangan_ke' => 0,
            'status'          => 'aktif',
        ]);
        if (! $id) {
            return $this->backWithErrors('Gadai gagal disimpan. Silakan coba lagi.');
        }

        return redirect()->to(base_url('gadai/cetak/' . $id))->with('success', 'Gadai berhasil dicatat.');
    }

    /** Perhitungan sewa modal sampai hari ini untuk satu gadai. */
    protected function hitungHariIni(array $g): array
    {
        $hari  = GadaiModel::hariBerjalan($g['tanggal_gadai']);
        $sewa  = GadaiModel::hitungSewa((float) $g['pinjaman'], (float) $g['tarif_persen'], $hari);

        return $sewa + ['total_tebus' => (float) $g['pinjaman'] + $sewa['sewa_modal']];
    }

    public function detail($id)
    {
        $g = $this->gadaiModel->getFull((int) $id);
        if (! $g) {
            return redirect()->to(base_url('gadai'))->with('error', 'Data gadai tidak ditemukan.');
        }

        $db = \Config\Database::connect();

        return view('gadai/detail', [
            'title'     => 'Detail Gadai',
            'g'         => $g,
            'hitung'    => $this->hitungHariIni($g),
            'transaksi' => (new TransaksiModel())->where('gadai_id', $g['id'])->orderBy('id', 'DESC')->findAll(),
            'lelang'    => $db->table('lelang')->where('gadai_id', $g['id'])->get()->getRowArray(),
            'terlambat' => $g['status'] === 'aktif' && $g['jatuh_tempo'] < date('Y-m-d'),
            'maksPerpanjangan' => GadaiModel::MAKS_PERPANJANGAN,
            'tenor'     => GadaiModel::TENOR_HARI,
        ]);
    }

    public function cetak($id)
    {
        $g = $this->gadaiModel->getFull((int) $id);
        if (! $g) {
            return redirect()->to(base_url('gadai'))->with('error', 'Data gadai tidak ditemukan.');
        }

        return view('gadai/cetak', ['g' => $g]);
    }

    public function kwitansi($id)
    {
        $t = (new TransaksiModel())->getFull((int) $id);
        if (! $t) {
            return redirect()->to(base_url('gadai'))->with('error', 'Data transaksi tidak ditemukan.');
        }

        return view('gadai/kwitansi', ['t' => $t]);
    }

    /** Validasi bersama untuk perpanjangan dan penebusan; kembalikan [gadai, hitung] atau pesan galat. */
    private function siapkanTransaksi(int $id, string $jenis): array|string
    {
        $g = $this->gadaiModel->find($id);
        if (! $g) {
            return 'Data gadai tidak ditemukan.';
        }
        if ($g['status'] !== 'aktif') {
            return 'Gadai ini sudah ' . $g['status'] . ' dan tidak dapat diproses lagi.';
        }
        if ($jenis === 'perpanjang') {
            if ($g['jatuh_tempo'] < date('Y-m-d')) {
                return 'Gadai sudah melewati jatuh tempo sehingga tidak dapat diperpanjang. Lakukan penebusan atau lelang.';
            }
            if ((int) $g['perpanjangan_ke'] >= GadaiModel::MAKS_PERPANJANGAN) {
                return 'Gadai sudah diperpanjang ' . GadaiModel::MAKS_PERPANJANGAN . ' kali (batas maksimal). Lakukan penebusan.';
            }
        }

        return [$g, $this->hitungHariIni($g)];
    }

    private function simpanTransaksi(int $id, string $jenis)
    {
        $siap = $this->siapkanTransaksi($id, $jenis);
        if (is_string($siap)) {
            return redirect()->to(base_url('gadai/detail/' . $id))->with('error', $siap);
        }
        [$g, $h] = $siap;

        $bayar = $this->request->getPost('jumlah_bayar');
        if (! is_string($bayar) || ! is_numeric($bayar)) {
            return $this->backWithErrors('Jumlah bayar wajib diisi dengan angka.');
        }
        $bayar = (float) $bayar;
        $total = $jenis === 'tebus' ? $h['total_tebus'] : $h['sewa_modal'];
        if ($bayar < $total) {
            return $this->backWithErrors('Jumlah bayar kurang. Total yang harus dibayar ' . rupiah($total) . '.');
        }

        $db = \Config\Database::connect();
        $db->transBegin();
        try {
            $hariIni = new \DateTimeImmutable('today');
            $set = $jenis === 'tebus'
                ? ['status' => 'lunas']
                : [
                    'tanggal_gadai'   => $hariIni->format('Y-m-d'),
                    'jatuh_tempo'     => $hariIni->modify('+' . GadaiModel::TENOR_HARI . ' days')->format('Y-m-d'),
                    'perpanjangan_ke' => (int) $g['perpanjangan_ke'] + 1,
                ];
            // Ubah hanya bila gadai masih aktif (mencegah proses ganda)
            $db->table('gadai')->set($set)->set('updated_at', date('Y-m-d H:i:s'))
                ->where('id', $g['id'])->where('status', 'aktif')->update();
            if ($db->affectedRows() !== 1) {
                throw new \DomainException('Gadai sudah diproses. Muat ulang halaman.');
            }

            $tid = (new TransaksiModel())->insert([
                'kode'          => 'TRX-' . date('YmdHis') . random_int(10, 99),
                'gadai_id'      => (int) $g['id'],
                'user_id'       => (int) session()->get('user_id'),
                'jenis'         => $jenis,
                'lama_hari'     => $h['hari'],
                'periode'       => $h['periode'],
                'sewa_modal'    => $h['sewa_modal'],
                'pokok_dibayar' => $jenis === 'tebus' ? (float) $g['pinjaman'] : 0,
                'total_bayar'   => $total,
                'jumlah_bayar'  => $bayar,
                'kembalian'     => $bayar - $total,
            ]);
            if (! $tid) {
                throw new \RuntimeException('Gagal menyimpan transaksi.');
            }
            $db->transCommit();
        } catch (\DomainException $e) {
            $db->transRollback();
            return $this->backWithErrors($e->getMessage());
        } catch (\Throwable $e) {
            $db->transRollback();
            log_message('error', 'Gadai::' . $jenis . ' gagal: ' . $e->getMessage());
            return $this->backWithErrors('Transaksi gagal disimpan. Silakan coba lagi.');
        }

        $pesan = $jenis === 'tebus' ? 'Penebusan berhasil. Barang dapat diserahkan kembali kepada nasabah.' : 'Perpanjangan berhasil. Jatuh tempo baru telah dicatat.';

        return redirect()->to(base_url('gadai/kwitansi/' . $tid))->with('success', $pesan);
    }

    public function perpanjang($id)
    {
        return $this->simpanTransaksi((int) $id, 'perpanjang');
    }

    public function tebus($id)
    {
        return $this->simpanTransaksi((int) $id, 'tebus');
    }

    /** Pembatalan gadai yang salah input: hanya bila belum pernah diperpanjang atau ditebus. */
    public function delete($id)
    {
        $g = $this->gadaiModel->find((int) $id);
        if (! $g) {
            return redirect()->to(base_url('gadai'))->with('error', 'Data gadai tidak ditemukan.');
        }
        $db = \Config\Database::connect();
        if ($g['status'] !== 'aktif' || (int) $g['perpanjangan_ke'] > 0
            || $db->table('transaksi')->where('gadai_id', $g['id'])->countAllResults() > 0) {
            return redirect()->to(base_url('gadai'))->with('error', 'Gadai tidak dapat dibatalkan karena sudah memiliki transaksi atau berstatus ' . $g['status'] . '.');
        }
        $this->gadaiModel->delete($g['id']);

        return redirect()->to(base_url('gadai'))->with('success', 'Gadai dibatalkan dan dihapus.');
    }
}
