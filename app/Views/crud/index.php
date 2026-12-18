<?= $this->extend('layout/template') ?>

<?= $this->section('content') ?>
<?php
$badge = [
    'admin' => 'bg-dark', 'kasir' => 'bg-info text-dark', 'aktif' => 'bg-success', 'lunas' => 'bg-secondary', 'lelang' => 'bg-danger', 'owner' => 'bg-secondary',
];
?>
<div class="card shadow-sm">
    <div class="card-header bg-white d-flex justify-content-between align-items-center flex-wrap gap-2">
        <h5 class="mb-0 fw-bold"><?= esc($title) ?></h5>
        <div class="d-flex gap-2">
            <?php if ($cariAktif): ?>
                <form method="get" action="<?= base_url($route) ?>" class="d-flex gap-2">
                    <input type="search" name="q" value="<?= esc($q) ?>" class="form-control form-control-sm" placeholder="Cari...">
                    <button class="btn btn-outline-secondary btn-sm" type="submit"><i class="bi bi-search"></i></button>
                </form>
            <?php endif; ?>
            <a href="<?= base_url($route . '/create') ?>" class="btn btn-primary btn-sm"><i class="bi bi-plus-lg"></i> Tambah <?= esc($single) ?></a>
        </div>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-striped align-middle">
                <thead>
                    <tr>
                        <th>#</th>
                        <?php foreach ($columns as $c): ?><th><?= esc($c['label']) ?></th><?php endforeach; ?>
                        <th width="150">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($rows)): ?>
                        <tr><td colspan="<?= count($columns) + 2 ?>" class="text-center text-muted py-4">Belum ada data.</td></tr>
                    <?php endif; ?>
                    <?php foreach ($rows as $i => $r): ?>
                        <tr>
                            <td><?= $i + 1 ?></td>
                            <?php foreach ($columns as $nama => $c): $v = $r[$nama] ?? ''; ?>
                                <td>
                                    <?php if ($c['format'] === 'rupiah'): ?>
                                        <?= rupiah($v) ?>
                                    <?php elseif ($c['format'] === 'persen'): ?>
                                        <?= esc(rtrim(rtrim(number_format((float) $v, 2, ',', '.'), '0'), ',')) ?>%
                                    <?php elseif ($c['format'] === 'angka'): ?>
                                        <?= (int) $v ?>
                                    <?php elseif ($c['format'] === 'badge'): ?>
                                        <span class="badge <?= $badge[$v] ?? 'bg-secondary' ?>"><?= esc(ucfirst((string) $v)) ?></span>
                                    <?php else: ?>
                                        <?= esc((string) $v) ?>
                                    <?php endif; ?>
                                </td>
                            <?php endforeach; ?>
                            <td>
                                <a href="<?= base_url($route . '/edit/' . $r['id']) ?>" class="btn btn-warning btn-sm text-white"><i class="bi bi-pencil"></i> Edit</a>
                                <?php if ($bolehHapus($r)): ?>
                                    <?= tombol_hapus(base_url($route . '/delete/' . $r['id']), 'Hapus data ' . strtolower($single) . ' ini?') ?>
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
