<?php

namespace App\Controllers;

use PhpOffice\PhpSpreadsheet\Cell\DataType;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

class Laporan extends BaseController
{
    public function index()
    {
        return view('laporan/index', ['title' => 'Laporan Transaksi']);
    }

    /**
     * Rentang waktu [awal, akhir) untuk tiap periode laporan.
     * Minggu dihitung Senin-Minggu. Memakai zona waktu aplikasi (Config\App::$appTimezone).
     *
     * @return array{0: string, 1: string}
     */
    protected function rentangPeriode(string $type): array
    {
        switch ($type) {
            case 'mingguan':
                return [
                    date('Y-m-d 00:00:00', strtotime('monday this week')),
                    date('Y-m-d 00:00:00', strtotime('monday next week')),
                ];
            case 'bulanan':
                return [
                    date('Y-m-01 00:00:00'),
                    date('Y-m-01 00:00:00', strtotime('first day of next month')),
                ];
            case 'tahunan':
                return [
                    date('Y-01-01 00:00:00'),
                    ((int) date('Y') + 1) . '-01-01 00:00:00',
                ];
            case 'harian':
            default:
                return [
                    date('Y-m-d 00:00:00'),
                    date('Y-m-d 00:00:00', strtotime('+1 day')),
                ];
        }
    }

    public function exportExcel()
    {
        if (! class_exists(Spreadsheet::class) || ! class_exists(Xlsx::class)) {
            return redirect()->to(base_url('laporan'))
                ->with('error', 'Library Excel belum tersedia. Jalankan composer install di folder project.');
        }

        $type = (string) ($this->request->getGet('tipe') ?? 'harian');
        if (! in_array($type, ['harian', 'mingguan', 'bulanan', 'tahunan'], true)) {
            $type = 'harian';
        }
        $jenis = (string) ($this->request->getGet('jenis') ?? 'gadai');
        if (! in_array($jenis, ['gadai', 'transaksi'], true)) {
            $jenis = 'gadai';
        }
        [$awal, $akhir] = $this->rentangPeriode($type);

        $spreadsheet = new Spreadsheet();
        $sheet       = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Laporan ' . ucfirst($jenis));

        // Teks selalu ditulis sebagai string agar isi seperti "=..." tidak dianggap rumus Excel
        $teks = static function ($sheet, string $cell, $nilai): void {
            $sheet->setCellValueExplicit($cell, (string) $nilai, DataType::TYPE_STRING);
        };

        $db = \Config\Database::connect();

        if ($jenis === 'gadai') {
            $data = $db->table('gadai')
                ->select('gadai.*, nasabah.nama AS nama_nasabah, kategori.nama AS nama_kategori, users.username AS nama_kasir')
                ->join('nasabah', 'nasabah.id = gadai.nasabah_id')
                ->join('kategori', 'kategori.id = gadai.kategori_id')
                ->join('users', 'users.id = gadai.user_id', 'left')
                ->where('gadai.created_at >=', $awal)
                ->where('gadai.created_at <', $akhir)
                ->orderBy('gadai.created_at', 'ASC')
                ->get()->getResultArray();

            $headers = ['A' => 'NO', 'B' => 'NO SBG', 'C' => 'NASABAH', 'D' => 'BARANG', 'E' => 'KATEGORI',
                        'F' => 'TAKSIRAN', 'G' => 'PINJAMAN', 'H' => 'TARIF/15 HARI', 'I' => 'TANGGAL GADAI',
                        'J' => 'JATUH TEMPO', 'K' => 'STATUS', 'L' => 'KASIR'];
            $kolomAkhir = 'L';
            foreach ($headers as $col => $label) {
                $sheet->setCellValue($col . '1', $label);
            }

            $row   = 2;
            $total = 0.0;
            foreach ($data as $i => $d) {
                $sheet->setCellValue('A' . $row, $i + 1);
                $teks($sheet, 'B' . $row, $d['no_sbg']);
                $teks($sheet, 'C' . $row, $d['nama_nasabah']);
                $teks($sheet, 'D' . $row, $d['nama_barang']);
                $teks($sheet, 'E' . $row, $d['nama_kategori']);
                $sheet->setCellValue('F' . $row, (float) $d['taksiran']);
                $sheet->setCellValue('G' . $row, (float) $d['pinjaman']);
                $teks($sheet, 'H' . $row, rtrim(rtrim(number_format((float) $d['tarif_persen'], 2, ',', '.'), '0'), ',') . '%');
                $teks($sheet, 'I' . $row, date('d-m-Y', strtotime($d['tanggal_gadai'])));
                $teks($sheet, 'J' . $row, date('d-m-Y', strtotime($d['jatuh_tempo'])));
                $teks($sheet, 'K' . $row, strtoupper($d['status']));
                $teks($sheet, 'L' . $row, $d['nama_kasir'] ?? '-');
                $total += (float) $d['pinjaman'];
                $row++;
            }
            if ($data !== []) {
                $sheet->setCellValue('F' . $row, 'TOTAL PINJAMAN');
                $sheet->setCellValue('G' . $row, $total);
                $sheet->getStyle('F' . $row . ':G' . $row)->getFont()->setBold(true);
            }
            foreach (['F', 'G'] as $c) {
                $sheet->getStyle($c . '2:' . $c . $row)->getNumberFormat()->setFormatCode('#,##0');
            }
        } else {
            $data = $db->table('transaksi')
                ->select('transaksi.*, gadai.no_sbg, gadai.nama_barang, nasabah.nama AS nama_nasabah, users.username AS nama_kasir')
                ->join('gadai', 'gadai.id = transaksi.gadai_id')
                ->join('nasabah', 'nasabah.id = gadai.nasabah_id')
                ->join('users', 'users.id = transaksi.user_id', 'left')
                ->where('transaksi.created_at >=', $awal)
                ->where('transaksi.created_at <', $akhir)
                ->orderBy('transaksi.created_at', 'ASC')
                ->get()->getResultArray();

            $headers = ['A' => 'NO', 'B' => 'KODE', 'C' => 'NO SBG', 'D' => 'NASABAH', 'E' => 'BARANG',
                        'F' => 'JENIS', 'G' => 'LAMA (HARI)', 'H' => 'SEWA MODAL', 'I' => 'POKOK DIBAYAR',
                        'J' => 'TOTAL BAYAR', 'K' => 'KASIR', 'L' => 'TANGGAL'];
            $kolomAkhir = 'L';
            foreach ($headers as $col => $label) {
                $sheet->setCellValue($col . '1', $label);
            }

            $row   = 2;
            $total = 0.0;
            foreach ($data as $i => $d) {
                $sheet->setCellValue('A' . $row, $i + 1);
                $teks($sheet, 'B' . $row, $d['kode']);
                $teks($sheet, 'C' . $row, $d['no_sbg']);
                $teks($sheet, 'D' . $row, $d['nama_nasabah']);
                $teks($sheet, 'E' . $row, $d['nama_barang']);
                $teks($sheet, 'F' . $row, strtoupper($d['jenis']));
                $sheet->setCellValue('G' . $row, (int) $d['lama_hari']);
                $sheet->setCellValue('H' . $row, (float) $d['sewa_modal']);
                $sheet->setCellValue('I' . $row, (float) $d['pokok_dibayar']);
                $sheet->setCellValue('J' . $row, (float) $d['total_bayar']);
                $teks($sheet, 'K' . $row, $d['nama_kasir'] ?? '-');
                $teks($sheet, 'L' . $row, date('d-m-Y H:i', strtotime($d['created_at'])));
                $total += (float) $d['total_bayar'];
                $row++;
            }
            if ($data !== []) {
                $sheet->setCellValue('I' . $row, 'TOTAL PENERIMAAN');
                $sheet->setCellValue('J' . $row, $total);
                $sheet->getStyle('I' . $row . ':J' . $row)->getFont()->setBold(true);
            }
            foreach (['H', 'I', 'J'] as $c) {
                $sheet->getStyle($c . '2:' . $c . $row)->getNumberFormat()->setFormatCode('#,##0');
            }
        }

        foreach (range('A', $kolomAkhir) as $column) {
            $sheet->getColumnDimension($column)->setAutoSize(true);
        }
        $sheet->freezePane('A2');
        $sheet->getStyle('A1:' . $kolomAkhir . '1')->getFont()->setBold(true);

        $writer   = new Xlsx($spreadsheet);
        $filename = 'Laporan_' . ucfirst($jenis) . '_' . ucfirst($type) . '_' . date('Ymd_His') . '.xlsx';

        ob_start();
        $writer->save('php://output');
        $isi = (string) ob_get_clean();

        return $this->response->download($filename, $isi, true);
    }
}
