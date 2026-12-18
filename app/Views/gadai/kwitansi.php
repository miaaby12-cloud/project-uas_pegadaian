<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Kwitansi - <?= esc($t['kode']) ?></title>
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
        <a href="<?= base_url('gadai/detail/' . $t['gadai_id']) ?>">Kembali</a>
    </div>

    <div class="text-center">
        <h3 style="margin: 0;">PEGADAIAN SINAR PAPUA</h3>
        <p style="margin: 2px 0;">Kwitansi <?= $t['jenis'] === 'tebus' ? 'Penebusan' : 'Perpanjangan' ?></p>
    </div>

    <div class="line"></div>
    <p>Kode: <?= esc($t['kode']) ?><br>
        Tanggal: <?= esc(date('d-m-Y H:i', strtotime($t['created_at']))) ?><br>
        No. SBG: <?= esc($t['no_sbg']) ?><br>
        Nasabah: <?= esc($t['nama_nasabah']) ?><br>
        Barang: <?= esc($t['nama_barang']) ?><br>
        Kasir: <?= esc((string) ($t['nama_kasir'] ?? '-')) ?></p>
    <div class="line"></div>

    <table>
        <tr><td>Lama gadai</td><td class="text-right"><?= (int) $t['lama_hari'] ?> hari (<?= (int) $t['periode'] ?> periode)</td></tr>
        <tr><td>Sewa modal</td><td class="text-right"><?= rupiah($t['sewa_modal']) ?></td></tr>
        <?php if ($t['jenis'] === 'tebus'): ?>
            <tr><td>Pokok pinjaman</td><td class="text-right"><?= rupiah($t['pokok_dibayar']) ?></td></tr>
        <?php endif; ?>
    </table>
    <div class="line"></div>
    <table>
        <tr><td>Total</td><td class="text-right"><?= rupiah($t['total_bayar']) ?></td></tr>
        <tr><td>Dibayar</td><td class="text-right"><?= rupiah($t['jumlah_bayar']) ?></td></tr>
        <tr><td>Kembalian</td><td class="text-right"><?= rupiah($t['kembalian']) ?></td></tr>
    </table>
    <div class="line"></div>

    <p class="text-center">-- Terima Kasih --</p>
</body>

</html>
