<?= $this->extend('layout/template') ?>

<?= $this->section('content') ?>
<div class="card shadow-sm col-md-8">
    <div class="card-header bg-white">
        <h5 class="mb-0 fw-bold"><?= esc($title) ?></h5>
    </div>
    <div class="card-body">
        <form action="<?= $action ?>" method="post">
            <?= csrf_field() ?>
            <?php foreach ($fields as $nama => $f): ?>
                <?php
                $nilai   = $f['type'] === 'password' ? '' : old($nama, $row[$nama] ?? '');
                $wajib   = str_contains((string) ($f['rules'] ?? ''), 'required');
                $isEdit  = ! empty($row);
                ?>
                <div class="mb-3">
                    <label class="form-label"><?= esc($f['label']) ?></label>
                    <?php if ($f['type'] === 'textarea'): ?>
                        <textarea name="<?= $nama ?>" class="form-control" rows="3"><?= esc((string) $nilai) ?></textarea>
                    <?php elseif ($f['type'] === 'select'): ?>
                        <select name="<?= $nama ?>" class="form-select" required>
                            <?php foreach ($f['options'] as $v => $label): ?>
                                <option value="<?= esc($v, 'attr') ?>" <?= (string) $nilai === (string) $v ? 'selected' : '' ?>><?= esc($label) ?></option>
                            <?php endforeach; ?>
                        </select>
                    <?php elseif ($f['type'] === 'password'): ?>
                        <input type="password" name="<?= $nama ?>" class="form-control" autocomplete="new-password" <?= $isEdit ? '' : 'required' ?>>
                        <?php if ($isEdit): ?><div class="form-text">Kosongkan jika tidak ingin mengganti password.</div><?php endif; ?>
                    <?php else: ?>
                        <input type="<?= $f['type'] ?>" name="<?= $nama ?>" class="form-control" value="<?= esc((string) $nilai, 'attr') ?>"
                            <?= $f['type'] === 'number' ? 'min="0" step="' . esc((string) ($f['step'] ?? '1'), 'attr') . '"' : '' ?> <?= $wajib ? 'required' : '' ?>>
                    <?php endif; ?>
                </div>
            <?php endforeach; ?>
            <button type="submit" class="btn btn-success"><i class="bi bi-save"></i> Simpan Data</button>
            <a href="<?= base_url($route) ?>" class="btn btn-secondary">Batal</a>
        </form>
    </div>
</div>
<?= $this->endSection() ?>
