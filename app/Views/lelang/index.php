<?= $this->extend('layout/template') ?>

<?= $this->section('content') ?>
<div class="card shadow-sm mb-3">
    <div class="card-header bg-white"><h5 class="mb-0 fw-bold"><i class="bi bi-exclamation-triangle text-danger"></i> Siap Dilelang (Lewat Jatuh Tempo)</h5></div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-striped align-middle mb-0">
                <thead><tr><th>No. SBG</th><th>Nasabah</th><th>Barang</th><th class="text-end">Pinjaman</th><th>Jatuh Tempo</th><th>Terlambat</th><th></th></tr></thead>
                <tbody>
                    <?php if (empty($siap)): ?>
                        <tr><td colspan="7" class="text-center text-muted py-3">Tidak ada barang yang melewati jatuh tempo.</td></tr>
                    <?php else: foreach ($siap as $g): ?>
                        <tr>
                            <td><a href="<?= base_url('gadai/detail/' . $g['id']) ?>"><span class="badge bg-dark"><?= esc($g['no_sbg']) ?></span></a></td>
                            <td><?= esc($g['nama_nasabah']) ?></td>
                            <td><?= esc($g['nama_barang']) ?></td>
                            <td class="text-end"><?= rupiah($g['pinjaman']) ?></td>
                            <td><?= esc(date('d-m-Y', strtotime($g['jatuh_tempo']))) ?></td>
                            <td><?= (int) ((strtotime($hariIni) - strtotime($g['jatuh_tempo'])) / 86400) ?> hari</td>
                            <td><a href="<?= base_url('lelang/create/' . $g['id']) ?>" class="btn btn-danger btn-sm"><i class="bi bi-hammer"></i> Lelang</a></td>
                        </tr>
                    <?php endforeach; endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="card shadow-sm">
    <div class="card-header bg-white"><h5 class="mb-0 fw-bold"><i class="bi bi-clock-history"></i> Riwayat Lelang</h5></div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-striped align-middle mb-0">
                <thead><tr><th>No. SBG</th><th>Barang</th><th>Pembeli</th><th class="text-end">Harga Jual</th><th class="text-end">Kewajiban</th><th class="text-end">Kelebihan</th><th>Tanggal</th></tr></thead>
                <tbody>
                    <?php if (empty($riwayat)): ?>
                        <tr><td colspan="7" class="text-center text-muted py-3">Belum ada lelang.</td></tr>
                    <?php else: foreach ($riwayat as $l): ?>
                        <tr>
                            <td><a href="<?= base_url('gadai/detail/' . $l['gadai_id']) ?>"><span class="badge bg-dark"><?= esc($l['no_sbg']) ?></span></a></td>
                            <td><?= esc($l['nama_barang']) ?> <small class="text-muted">(<?= esc($l['nama_nasabah']) ?>)</small></td>
                            <td><?= esc($l['pembeli']) ?></td>
                            <td class="text-end"><?= rupiah($l['harga_jual']) ?></td>
                            <td class="text-end"><?= rupiah($l['kewajiban']) ?></td>
                            <td class="text-end"><?= rupiah($l['kelebihan']) ?></td>
                            <td><?= esc(date('d-m-Y', strtotime($l['tanggal_lelang']))) ?></td>
                        </tr>
                    <?php endforeach; endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
