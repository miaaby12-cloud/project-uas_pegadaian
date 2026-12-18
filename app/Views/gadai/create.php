<?= $this->extend('layout/template') ?>

<?= $this->section('content') ?>
<div class="card shadow-sm col-md-9">
    <div class="card-header bg-white"><h5 class="mb-0 fw-bold">Gadai Baru</h5></div>
    <div class="card-body">
        <form action="<?= base_url('gadai/store') ?>" method="post">
            <?= csrf_field() ?>
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Nasabah</label>
                    <select name="nasabah_id" class="form-select" required>
                        <option value="">-- Pilih Nasabah --</option>
                        <?php foreach ($nasabah as $n): ?>
                            <option value="<?= $n['id'] ?>" <?= (string) old('nasabah_id', null, false) === (string) $n['id'] ? 'selected' : '' ?>><?= esc($n['nama']) ?> - <?= esc($n['nik']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Kategori Barang</label>
                    <select name="kategori_id" id="kategori_id" class="form-select" required>
                        <option value="">-- Pilih Kategori --</option>
                        <?php foreach ($kategori as $k): ?>
                            <option value="<?= $k['id'] ?>" data-ltv="<?= (float) $k['ltv_persen'] ?>" data-tarif="<?= (float) $k['tarif_persen'] ?>" <?= (string) old('kategori_id', null, false) === (string) $k['id'] ? 'selected' : '' ?>><?= esc($k['nama']) ?> (maks. <?= (float) $k['ltv_persen'] ?>%)</option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Nama Barang</label>
                    <input type="text" name="nama_barang" class="form-control" maxlength="120" value="<?= esc((string) old('nama_barang'), 'attr') ?>" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Keterangan / Kondisi</label>
                    <input type="text" name="keterangan" class="form-control" maxlength="500" value="<?= esc((string) old('keterangan'), 'attr') ?>">
                </div>
            </div>
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Nilai Taksiran (Rp)</label>
                    <input type="number" name="taksiran" id="taksiran" class="form-control" min="0" step="1" value="<?= esc((string) old('taksiran'), 'attr') ?>" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Uang Pinjaman (Rp)</label>
                    <input type="number" name="pinjaman" id="pinjaman" class="form-control" min="0" step="1" value="<?= esc((string) old('pinjaman'), 'attr') ?>" required>
                    <div class="form-text">Minimal <?= rupiah($minimal) ?>. Maksimal mengikuti persentase kategori.</div>
                </div>
            </div>

            <div class="border rounded p-3 mb-3 bg-light">
                <div class="row">
                    <div class="col-md-4"><small class="text-muted">Pinjaman maksimal</small><div class="fw-bold fs-5" id="out_maks">Rp 0</div></div>
                    <div class="col-md-4"><small class="text-muted">Sewa modal per 15 hari</small><div class="fw-bold fs-5" id="out_sewa">Rp 0</div></div>
                    <div class="col-md-4"><small class="text-muted">Jatuh tempo (<?= (int) $tenor ?> hari)</small><div class="fw-bold fs-5" id="out_tempo">-</div></div>
                </div>
            </div>

            <button type="submit" class="btn btn-success"><i class="bi bi-save"></i> Simpan Gadai</button>
            <a href="<?= base_url('gadai') ?>" class="btn btn-secondary">Batal</a>
        </form>
    </div>
</div>

<script>
const TENOR = <?= (int) $tenor ?>;
const fmt = (n) => 'Rp ' + Math.round(n).toLocaleString('id-ID');

function hitung() {
    const opt = document.getElementById('kategori_id').selectedOptions[0];
    const ltv = opt ? parseFloat(opt.dataset.ltv) || 0 : 0;
    const tarif = opt ? parseFloat(opt.dataset.tarif) || 0 : 0;
    const taksiran = parseFloat(document.getElementById('taksiran').value) || 0;
    const pinjaman = parseFloat(document.getElementById('pinjaman').value) || 0;

    document.getElementById('out_maks').textContent = fmt(Math.floor(taksiran * ltv / 100 / 1000) * 1000);
    document.getElementById('out_sewa').textContent = fmt(Math.ceil(pinjaman * tarif / 100 / 1000) * 1000);
    const d = new Date(); d.setDate(d.getDate() + TENOR);
    document.getElementById('out_tempo').textContent = d.toLocaleDateString('id-ID', { day: '2-digit', month: '2-digit', year: 'numeric' });
}
['kategori_id', 'taksiran', 'pinjaman'].forEach(function (id) {
    const el = document.getElementById(id);
    el.addEventListener('input', hitung);
    el.addEventListener('change', hitung);
});
hitung();
</script>
<?= $this->endSection() ?>
