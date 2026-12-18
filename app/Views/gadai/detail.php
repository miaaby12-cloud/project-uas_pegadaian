<?= $this->extend('layout/template') ?>

<?= $this->section('content') ?>
<?php
$adminOwner = in_array((string) session()->get('role'), ['admin', 'owner'], true);
$aktif      = $g['status'] === 'aktif';
$badge      = ['aktif' => 'bg-success', 'lunas' => 'bg-secondary', 'lelang' => 'bg-danger'];
$persen     = static fn ($v): string => rtrim(rtrim(number_format((float) $v, 2, ',', '.'), '0'), ',');
?>
<div class="card shadow-sm border-0 mb-3">
    <div class="card-header bg-white d-flex justify-content-between align-items-center">
        <h5 class="mb-0 fw-bold"><i class="bi bi-receipt-cutoff me-2"></i>Gadai <?= esc($g['no_sbg']) ?></h5>
        <a href="<?= base_url('gadai') ?>" class="btn btn-outline-secondary btn-sm"><i class="bi bi-arrow-left me-1"></i>Kembali</a>
    </div>
    <div class="card-body">
        <div class="row g-3 mb-3">
            <div class="col-md-6">
                <div class="border rounded p-3 h-100">
                    <small class="text-muted">Nasabah</small>
                    <div class="fw-semibold"><?= esc($g['nama_nasabah']) ?></div>
                    <small class="text-muted">NIK / Telepon</small>
                    <div><?= esc($g['nik']) ?> · <?= esc($g['telepon_nasabah']) ?></div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="border rounded p-3 h-100">
                    <small class="text-muted">Barang jaminan</small>
                    <div class="fw-semibold"><?= esc($g['nama_barang']) ?> <span class="badge bg-info text-dark"><?= esc($g['nama_kategori']) ?></span></div>
                    <small class="text-muted">Keterangan</small>
                    <div><?= esc((string) ($g['keterangan'] ?: '-')) ?></div>
                </div>
            </div>
        </div>
        <table class="table table-bordered">
            <tr><th width="35%">Status</th><td><span class="badge <?= $badge[$g['status']] ?? 'bg-secondary' ?>"><?= esc(ucfirst($g['status'])) ?></span>
                <?php if ($terlambat): ?><span class="badge bg-danger">Lewat jatuh tempo</span><?php endif; ?></td></tr>
            <tr><th>Nilai taksiran</th><td><?= rupiah($g['taksiran']) ?></td></tr>
            <tr class="table-success"><th>Uang pinjaman</th><td class="fw-bold"><?= rupiah($g['pinjaman']) ?></td></tr>
            <tr><th>Tarif sewa modal</th><td><?= esc($persen($g['tarif_persen'])) ?>% per 15 hari</td></tr>
            <tr><th>Tanggal gadai</th><td><?= esc(date('d-m-Y', strtotime($g['tanggal_gadai']))) ?></td></tr>
            <tr><th>Jatuh tempo</th><td><?= esc(date('d-m-Y', strtotime($g['jatuh_tempo']))) ?> (<?= (int) $tenor ?> hari sejak tanggal gadai)</td></tr>
            <tr><th>Perpanjangan</th><td><?= (int) $g['perpanjangan_ke'] ?> dari maksimal <?= (int) $maksPerpanjangan ?> kali</td></tr>
            <tr><th>Kasir</th><td><?= esc((string) ($g['nama_kasir'] ?? '-')) ?></td></tr>
        </table>
        <a href="<?= base_url('gadai/cetak/' . $g['id']) ?>" class="btn btn-outline-primary btn-sm" target="_blank"><i class="bi bi-printer"></i> Cetak SBG</a>
    </div>
</div>

<?php if ($aktif): ?>
<div class="card shadow-sm mb-3">
    <div class="card-header bg-white"><h5 class="mb-0 fw-bold"><i class="bi bi-calculator"></i> Perhitungan Hari Ini</h5></div>
    <div class="card-body">
        <div class="row text-center g-3 mb-3">
            <div class="col-md-3"><small class="text-muted">Lama gadai</small><div class="fs-5 fw-bold"><?= (int) $hitung['hari'] ?> hari</div></div>
            <div class="col-md-3"><small class="text-muted">Periode (per 15 hari)</small><div class="fs-5 fw-bold"><?= (int) $hitung['periode'] ?></div></div>
            <div class="col-md-3"><small class="text-muted">Sewa modal</small><div class="fs-5 fw-bold" id="v-sewa"><?= rupiah($hitung['sewa_modal']) ?></div></div>
            <div class="col-md-3"><small class="text-muted">Total tebus (pinjaman + sewa)</small><div class="fs-5 fw-bold text-success"><?= rupiah($hitung['total_tebus']) ?></div></div>
        </div>
        <div class="row g-3">
            <div class="col-md-6">
                <form action="<?= base_url('gadai/perpanjang/' . $g['id']) ?>" method="post" class="border rounded p-3 h-100">
                    <?= csrf_field() ?>
                    <h6 class="fw-bold">Perpanjang (Gadai Ulang)</h6>
                    <p class="small text-muted mb-2">Nasabah membayar sewa modal <?= rupiah($hitung['sewa_modal']) ?>; pinjaman tetap dan jatuh tempo dihitung ulang <?= (int) $tenor ?> hari dari hari ini.</p>
                    <label class="form-label">Jumlah Bayar (Rp)</label>
                    <input type="number" name="jumlah_bayar" class="form-control mb-2" min="0" step="1" required>
                    <button type="submit" class="btn btn-warning text-white" <?= ($terlambat || (int) $g['perpanjangan_ke'] >= $maksPerpanjangan) ? 'disabled' : '' ?>><i class="bi bi-arrow-repeat"></i> Proses Perpanjangan</button>
                </form>
            </div>
            <div class="col-md-6">
                <form action="<?= base_url('gadai/tebus/' . $g['id']) ?>" method="post" class="border rounded p-3 h-100">
                    <?= csrf_field() ?>
                    <h6 class="fw-bold">Tebus (Pelunasan)</h6>
                    <p class="small text-muted mb-2">Nasabah membayar pinjaman dan sewa modal sebesar <?= rupiah($hitung['total_tebus']) ?>; barang dikembalikan.</p>
                    <label class="form-label">Jumlah Bayar (Rp)</label>
                    <input type="number" name="jumlah_bayar" class="form-control mb-2" min="0" step="1" required>
                    <button type="submit" class="btn btn-success"><i class="bi bi-check2-circle"></i> Proses Penebusan</button>
                </form>
            </div>
        </div>
        <?php if ($terlambat && $adminOwner): ?>
            <a href="<?= base_url('lelang/create/' . $g['id']) ?>" class="btn btn-danger mt-3"><i class="bi bi-hammer"></i> Proses Lelang</a>
        <?php endif; ?>
    </div>
</div>
<?php endif; ?>

<?php if ($lelang): ?>
<div class="card shadow-sm mb-3 border-danger">
    <div class="card-header bg-white"><h5 class="mb-0 fw-bold text-danger"><i class="bi bi-hammer"></i> Hasil Lelang</h5></div>
    <div class="card-body">
        <table class="table table-bordered mb-0">
            <tr><th width="35%">Pembeli</th><td><?= esc($lelang['pembeli']) ?></td></tr>
            <tr><th>Tanggal lelang</th><td><?= esc(date('d-m-Y', strtotime($lelang['tanggal_lelang']))) ?></td></tr>
            <tr><th>Harga jual</th><td><?= rupiah($lelang['harga_jual']) ?></td></tr>
            <tr><th>Kewajiban nasabah</th><td><?= rupiah($lelang['kewajiban']) ?></td></tr>
            <tr class="table-success"><th>Kelebihan untuk nasabah</th><td class="fw-bold"><?= rupiah($lelang['kelebihan']) ?></td></tr>
        </table>
    </div>
</div>
<?php endif; ?>

<div class="card shadow-sm">
    <div class="card-header bg-white"><h5 class="mb-0 fw-bold"><i class="bi bi-clock-history"></i> Riwayat Transaksi</h5></div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-striped align-middle mb-0">
                <thead><tr><th>Kode</th><th>Jenis</th><th>Lama</th><th class="text-end">Sewa Modal</th><th class="text-end">Total Bayar</th><th>Tanggal</th><th></th></tr></thead>
                <tbody>
                    <?php if (empty($transaksi)): ?>
                        <tr><td colspan="7" class="text-center text-muted py-3">Belum ada perpanjangan atau penebusan.</td></tr>
                    <?php else: foreach ($transaksi as $t): ?>
                        <tr>
                            <td><span class="badge bg-dark"><?= esc($t['kode']) ?></span></td>
                            <td><span class="badge <?= $t['jenis'] === 'tebus' ? 'bg-success' : 'bg-warning text-dark' ?>"><?= esc(ucfirst($t['jenis'])) ?></span></td>
                            <td><?= (int) $t['lama_hari'] ?> hari</td>
                            <td class="text-end"><?= rupiah($t['sewa_modal']) ?></td>
                            <td class="text-end"><?= rupiah($t['total_bayar']) ?></td>
                            <td><?= esc(date('d-m-Y H:i', strtotime($t['created_at']))) ?></td>
                            <td><a href="<?= base_url('gadai/kwitansi/' . $t['id']) ?>" class="btn btn-outline-secondary btn-sm" target="_blank"><i class="bi bi-printer"></i></a></td>
                        </tr>
                    <?php endforeach; endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
