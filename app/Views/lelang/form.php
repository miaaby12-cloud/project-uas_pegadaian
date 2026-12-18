<?= $this->extend('layout/template') ?>

<?= $this->section('content') ?>
<div class="card shadow-sm col-md-8">
    <div class="card-header bg-white"><h5 class="mb-0 fw-bold">Proses Lelang <?= esc($g['no_sbg']) ?></h5></div>
    <div class="card-body">
        <table class="table table-bordered">
            <tr><th width="40%">Nasabah</th><td><?= esc($g['nama_nasabah']) ?></td></tr>
            <tr><th>Barang</th><td><?= esc($g['nama_barang']) ?> (<?= esc($g['nama_kategori']) ?>)</td></tr>
            <tr><th>Jatuh tempo</th><td><?= esc(date('d-m-Y', strtotime($g['jatuh_tempo']))) ?></td></tr>
            <tr><th>Uang pinjaman</th><td><?= rupiah($g['pinjaman']) ?></td></tr>
            <tr><th>Sewa modal (<?= (int) $h['hari'] ?> hari, <?= (int) $h['periode'] ?> periode)</th><td><?= rupiah($h['sewa_modal']) ?></td></tr>
            <tr class="table-success"><th>Kewajiban nasabah</th><td class="fw-bold"><?= rupiah($h['kewajiban']) ?></td></tr>
        </table>
        <form action="<?= base_url('lelang/store/' . $g['id']) ?>" method="post">
            <?= csrf_field() ?>
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Nama Pembeli</label>
                    <input type="text" name="pembeli" class="form-control" maxlength="100" value="<?= esc((string) old('pembeli'), 'attr') ?>" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Harga Jual (Rp)</label>
                    <input type="number" name="harga_jual" id="harga_jual" class="form-control" min="0" step="1" value="<?= esc((string) old('harga_jual'), 'attr') ?>" required>
                    <div class="form-text">Minimal sebesar uang pinjaman.</div>
                </div>
            </div>
            <div class="border rounded p-3 mb-3 bg-light">
                <small class="text-muted">Kelebihan yang dikembalikan kepada nasabah</small>
                <div class="fw-bold fs-5" id="out_lebih">Rp 0</div>
            </div>
            <button type="submit" class="btn btn-danger"><i class="bi bi-hammer"></i> Simpan Hasil Lelang</button>
            <a href="<?= base_url('lelang') ?>" class="btn btn-secondary">Batal</a>
        </form>
    </div>
</div>
<script>
const KEWAJIBAN = <?= json_encode((float) $h['kewajiban']) ?>;
document.getElementById('harga_jual').addEventListener('input', function () {
    const lebih = Math.max(0, (parseFloat(this.value) || 0) - KEWAJIBAN);
    document.getElementById('out_lebih').textContent = 'Rp ' + Math.round(lebih).toLocaleString('id-ID');
});
</script>
<?= $this->endSection() ?>
