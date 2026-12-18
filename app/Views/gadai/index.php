<?= $this->extend('layout/template') ?>

<?= $this->section('content') ?>
<?php
$adminOwner = in_array((string) session()->get('role'), ['admin', 'owner'], true);
$filter = ['' => 'Semua', 'aktif' => 'Aktif', 'jatuh_tempo' => 'Lewat Jatuh Tempo', 'lunas' => 'Lunas', 'lelang' => 'Dilelang'];
$badge  = ['aktif' => 'bg-success', 'lunas' => 'bg-secondary', 'lelang' => 'bg-danger'];
?>
<div class="card shadow-sm">
    <div class="card-header bg-white d-flex justify-content-between align-items-center flex-wrap gap-2">
        <h5 class="mb-0 fw-bold"><i class="bi bi-cash-coin"></i> Daftar Gadai Barang</h5>
        <a href="<?= base_url('gadai/create') ?>" class="btn btn-primary btn-sm"><i class="bi bi-plus-lg"></i> Gadai Baru</a>
    </div>
    <div class="card-body">
        <ul class="nav nav-pills mb-3">
            <?php foreach ($filter as $k => $label): ?>
                <li class="nav-item"><a class="nav-link py-1 <?= $status === $k ? 'active' : '' ?>" href="<?= base_url('gadai' . ($k !== '' ? '?status=' . $k : '')) ?>"><?= esc($label) ?></a></li>
            <?php endforeach; ?>
        </ul>
        <div class="table-responsive">
            <table class="table table-striped align-middle">
                <thead>
                    <tr><th>#</th><th>No. SBG</th><th>Nasabah</th><th>Barang</th><th class="text-end">Pinjaman</th><th>Jatuh Tempo</th><th>Status</th><th width="150">Aksi</th></tr>
                </thead>
                <tbody>
                    <?php if (empty($gadai)): ?>
                        <tr><td colspan="8" class="text-center text-muted py-4">Belum ada data gadai.</td></tr>
                    <?php endif; ?>
                    <?php foreach ($gadai as $i => $g): $telat = $g['status'] === 'aktif' && $g['jatuh_tempo'] < $hariIni; ?>
                        <tr>
                            <td><?= $i + 1 ?></td>
                            <td><span class="badge bg-dark"><?= esc($g['no_sbg']) ?></span></td>
                            <td><?= esc($g['nama_nasabah']) ?></td>
                            <td><?= esc($g['nama_barang']) ?> <small class="text-muted">(<?= esc($g['nama_kategori']) ?>)</small></td>
                            <td class="text-end"><?= rupiah($g['pinjaman']) ?></td>
                            <td><?= esc(date('d-m-Y', strtotime($g['jatuh_tempo']))) ?><?php if ($telat): ?> <span class="badge bg-danger">Lewat</span><?php endif; ?></td>
                            <td><span class="badge <?= $badge[$g['status']] ?? 'bg-secondary' ?>"><?= esc(ucfirst($g['status'])) ?></span></td>
                            <td>
                                <a href="<?= base_url('gadai/detail/' . $g['id']) ?>" class="btn btn-info btn-sm text-white" title="Detail"><i class="bi bi-eye"></i></a>
                                <a href="<?= base_url('gadai/cetak/' . $g['id']) ?>" class="btn btn-outline-secondary btn-sm" target="_blank" title="Cetak SBG"><i class="bi bi-printer"></i></a>
                                <?php if ($adminOwner && $g['status'] === 'aktif' && (int) $g['perpanjangan_ke'] === 0): ?>
                                    <?= tombol_hapus(base_url('gadai/delete/' . $g['id']), 'Batalkan gadai ini? Hanya untuk kesalahan input yang belum memiliki transaksi.') ?>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
