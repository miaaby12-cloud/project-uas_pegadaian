<?= $this->extend('layout/template') ?>

<?= $this->section('content') ?>
<div class="row g-3">
    <div class="col-md-3">
        <div class="card bg-success text-white p-3 shadow-sm rounded-3">
            <h5>Gadai Aktif</h5>
            <h2 class="fw-bold mb-0"><?= $gadai_aktif ?></h2>
            <small>Pinjaman berjalan <?= rupiah($pinjaman_aktif) ?></small>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card bg-primary text-white p-3 shadow-sm rounded-3">
            <h5>Nasabah</h5>
            <h2 class="fw-bold mb-0"><?= $total_nasabah ?></h2>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card bg-warning text-dark p-3 shadow-sm rounded-3">
            <h5>Segera Jatuh Tempo</h5>
            <h2 class="fw-bold mb-0"><?= $segera_tempo ?></h2>
            <small>dalam 7 hari</small>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card bg-danger text-white p-3 shadow-sm rounded-3">
            <h5>Lewat Jatuh Tempo</h5>
            <h2 class="fw-bold mb-0"><?= $terlambat ?></h2>
        </div>
    </div>
</div>

<div class="row g-3 mt-1">
    <div class="col-md-6">
        <div class="card border-success shadow-sm p-3 rounded-3">
            <h5 class="text-success"><i class="bi bi-cash-coin"></i> Pinjaman Cair Bulan Ini</h5>
            <h2 class="fw-bold mb-0"><?= rupiah($cair_bulan) ?></h2>
            <small class="text-muted"><?= $cair_bulan_jml ?> gadai baru bulan ini</small>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card border-primary shadow-sm p-3 rounded-3">
            <h5 class="text-primary"><i class="bi bi-percent"></i> Pendapatan Sewa Modal Bulan Ini</h5>
            <h2 class="fw-bold mb-0"><?= rupiah($sewa_bulan) ?></h2>
            <small class="text-muted"><?= $sewa_bulan_jml ?> transaksi perpanjangan/penebusan</small>
        </div>
    </div>
</div>

<div class="row g-3 mt-1">
    <div class="col-lg-7">
        <div class="card shadow-sm h-100">
            <div class="card-header bg-white d-flex justify-content-between align-items-center">
                <h5 class="mb-0 fw-bold"><i class="bi bi-exclamation-triangle"></i> Perlu Perhatian</h5>
                <a href="<?= base_url('gadai') ?>" class="btn btn-outline-primary btn-sm">Lihat Semua</a>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped align-middle mb-0">
                        <thead><tr><th>No. SBG</th><th>Nasabah</th><th>Barang</th><th>Jatuh Tempo</th></tr></thead>
                        <tbody>
                            <?php if (empty($perlu_perhatian)): ?>
                                <tr><td colspan="4" class="text-center text-muted py-3">Tidak ada gadai yang mendekati jatuh tempo.</td></tr>
                            <?php else: foreach ($perlu_perhatian as $g): ?>
                                <tr>
                                    <td><a href="<?= base_url('gadai/detail/' . $g['id']) ?>"><span class="badge bg-dark"><?= esc($g['no_sbg']) ?></span></a></td>
                                    <td><?= esc($g['nama_nasabah']) ?></td>
                                    <td><?= esc($g['nama_barang']) ?></td>
                                    <td><?= esc(date('d-m-Y', strtotime($g['jatuh_tempo']))) ?>
                                        <?php if ($g['jatuh_tempo'] < $hariIni): ?><span class="badge bg-danger">Lewat</span><?php endif; ?></td>
                                </tr>
                            <?php endforeach; endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    <div class="col-lg-5">
        <div class="card shadow-sm h-100">
            <div class="card-header bg-white"><h5 class="mb-0 fw-bold"><i class="bi bi-clock-history"></i> Transaksi Terbaru</h5></div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped align-middle mb-0">
                        <thead><tr><th>Kode</th><th>Jenis</th><th class="text-end">Total</th></tr></thead>
                        <tbody>
                            <?php if (empty($transaksi_baru)): ?>
                                <tr><td colspan="3" class="text-center text-muted py-3">Belum ada transaksi.</td></tr>
                            <?php else: foreach ($transaksi_baru as $t): ?>
                                <tr>
                                    <td><span class="badge bg-dark"><?= esc($t['kode']) ?></span></td>
                                    <td><?= esc(ucfirst($t['jenis'])) ?></td>
                                    <td class="text-end"><?= rupiah($t['total_bayar']) ?></td>
                                </tr>
                            <?php endforeach; endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
