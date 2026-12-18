<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Surat Bukti Gadai - <?= esc($g['no_sbg']) ?></title>
    <style>
        body { font-family: 'Courier New', Courier, monospace; width: 340px; margin: auto; font-size: 12px; }
        .text-center { text-align: center; }
        .text-right { text-align: right; }
        .line { border-bottom: 1px dashed #000; margin: 5px 0; }
        table { width: 100%; border-collapse: collapse; }
        @media print { .no-print { display: none; } }
    </style>
</head>

<body onload="window.print()">
    <div class="no-print" style="margin-bottom: 10px;">
        <button onclick="window.print()">Cetak</button>
        <a href="<?= base_url('gadai') ?>">Kembali</a>
    </div>

    <div class="text-center">
        <h3 style="margin: 0;">PEGADAIAN SINAR PAPUA</h3>
        <p style="margin: 2px 0;">Surat Bukti Gadai (SBG)</p>
        <p style="margin: 2px 0;">Jl. Contoh No. 1, Jayapura</p>
    </div>

    <div class="line"></div>
    <p>No. SBG: <?= esc($g['no_sbg']) ?><br>
        Tanggal: <?= esc(date('d-m-Y', strtotime($g['tanggal_gadai']))) ?><br>
        Jatuh tempo: <?= esc(date('d-m-Y', strtotime($g['jatuh_tempo']))) ?><br>
        Nasabah: <?= esc($g['nama_nasabah']) ?><br>
        NIK: <?= esc($g['nik']) ?><br>
        Kasir: <?= esc((string) ($g['nama_kasir'] ?? '-')) ?></p>
    <div class="line"></div>

    <table>
        <tr><td colspan="2"><?= esc($g['nama_barang']) ?> (<?= esc($g['nama_kategori']) ?>)</td></tr>
        <tr><td>Taksiran</td><td class="text-right"><?= rupiah($g['taksiran']) ?></td></tr>
        <tr><td>Uang pinjaman</td><td class="text-right"><?= rupiah($g['pinjaman']) ?></td></tr>
        <tr><td>Sewa modal</td><td class="text-right"><?= esc(rtrim(rtrim(number_format((float) $g['tarif_persen'], 2, ',', '.'), '0'), ',')) ?>% / 15 hari</td></tr>
    </table>
    <div class="line"></div>

    <p style="font-size: 11px;">Barang yang tidak ditebus atau diperpanjang sampai jatuh tempo dapat dilelang. Kelebihan hasil lelang dikembalikan kepada nasabah.</p>
    <p class="text-center">-- Simpan SBG ini dengan baik --</p>
</body>

</html>
