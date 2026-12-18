<?php

namespace App\Controllers;

use App\Models\GadaiModel;
use App\Models\NasabahModel;
use App\Models\TransaksiModel;

class Dashboard extends BaseController
{
    public function index()
    {
        $db = \Config\Database::connect();

        $hariIni   = date('Y-m-d');
        $tujuhHari = date('Y-m-d', strtotime('+7 days'));
        $awalBulan = date('Y-m-01 00:00:00');
        $bulanDepan = date('Y-m-01 00:00:00', strtotime('first day of next month'));

        $aktif = $db->table('gadai')->select('COUNT(*) AS jumlah, COALESCE(SUM(pinjaman), 0) AS total', false)
            ->where('status', 'aktif')->get()->getRowArray();

        $segera = (new GadaiModel())->where('status', 'aktif')
            ->where('jatuh_tempo >=', $hariIni)->where('jatuh_tempo <=', $tujuhHari)->countAllResults();
        $terlambat = (new GadaiModel())->where('status', 'aktif')->where('jatuh_tempo <', $hariIni)->countAllResults();

        $sewaBulan = $db->table('transaksi')->select('COUNT(*) AS jumlah, COALESCE(SUM(sewa_modal), 0) AS total', false)
            ->where('created_at >=', $awalBulan)->where('created_at <', $bulanDepan)->get()->getRowArray();
        $cairBulan = $db->table('gadai')->select('COUNT(*) AS jumlah, COALESCE(SUM(pinjaman), 0) AS total', false)
            ->where('created_at >=', $awalBulan)->where('created_at <', $bulanDepan)->get()->getRowArray();

        return view('dashboard/index', [
            'title'          => 'Dashboard Overview',
            'gadai_aktif'    => (int) ($aktif['jumlah'] ?? 0),
            'pinjaman_aktif' => (float) ($aktif['total'] ?? 0),
            'segera_tempo'   => $segera,
            'terlambat'      => $terlambat,
            'total_nasabah'  => (new NasabahModel())->countAllResults(),
            'sewa_bulan'     => (float) ($sewaBulan['total'] ?? 0),
            'sewa_bulan_jml' => (int) ($sewaBulan['jumlah'] ?? 0),
            'cair_bulan'     => (float) ($cairBulan['total'] ?? 0),
            'cair_bulan_jml' => (int) ($cairBulan['jumlah'] ?? 0),
            'perlu_perhatian' => (new GadaiModel())->select('gadai.*, nasabah.nama AS nama_nasabah')
                ->join('nasabah', 'nasabah.id = gadai.nasabah_id')
                ->where('gadai.status', 'aktif')->where('gadai.jatuh_tempo <=', $tujuhHari)
                ->orderBy('gadai.jatuh_tempo', 'ASC')->findAll(5),
            'transaksi_baru' => array_slice((new TransaksiModel())->getFull(), 0, 5),
            'hariIni'        => $hariIni,
        ]);
    }
}
