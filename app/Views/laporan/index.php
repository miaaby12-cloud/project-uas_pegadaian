<?= $this->extend('layout/template') ?>

<?= $this->section('content') ?>
<div class="card shadow-sm col-md-6">
    <div class="card-header bg-white">
        <h5 class="mb-0 fw-bold">Export Laporan Transaksi Excel</h5>
    </div>
    <div class="card-body">
        <form action="<?= base_url('laporan/export') ?>" method="get">
            <div class="mb-3">
                <label class="form-label">Jenis Laporan</label>
                <select name="jenis" class="form-select" required>
                    <option value="gadai">Gadai Baru (Pencairan Pinjaman)</option>
                    <option value="transaksi">Perpanjangan dan Penebusan</option>
                </select>
            </div>
            <div class="mb-3">
                <label class="form-label">Pilih Periode Laporan</label>
                <select name="tipe" class="form-select" required>
                    <option value="harian">Laporan Harian (Hari Ini)</option>
                    <option value="mingguan">Laporan Mingguan (Minggu Ini)</option>
                    <option value="bulanan">Laporan Bulanan (Bulan Ini)</option>
                    <option value="tahunan">Laporan Tahunan (Tahun Ini)</option>
                </select>
            </div>
            <button type="submit" class="btn btn-success"><i class="bi bi-file-earmark-excel"></i> Download File Excel</button>
        </form>
    </div>
</div>
<?= $this->endSection() ?>
