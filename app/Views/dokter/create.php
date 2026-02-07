<?= $this->include('layout/header') ?>

<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2"><i class="fas fa-user-md"></i> <?= $title ?></h1>
    <a href="<?= base_url('dokter') ?>" class="btn btn-secondary">
        <i class="fas fa-arrow-left"></i> Kembali
    </a>
</div>

<div class="card">
    <div class="card-body">
        <form action="<?= base_url('dokter/store') ?>" method="post">
            <?= csrf_field() ?>
            
            <div class="mb-3">
                <label for="kd_dokter" class="form-label">Kode Dokter (4 karakter, contoh: D001) <span class="text-danger">*</span></label>
                <input type="text" class="form-control <?= session('errors.kd_dokter') ? 'is-invalid' : '' ?>" 
                       id="kd_dokter" name="kd_dokter" value="<?= old('kd_dokter') ?>" 
                       maxlength="4" placeholder="D001" required>
                <?php if (session('errors.kd_dokter')): ?>
                    <div class="invalid-feedback"><?= session('errors.kd_dokter') ?></div>
                <?php endif; ?>
            </div>

            <div class="mb-3">
                <label for="nm_dokter" class="form-label">Nama Dokter <span class="text-danger">*</span></label>
                <input type="text" class="form-control <?= session('errors.nm_dokter') ? 'is-invalid' : '' ?>" 
                       id="nm_dokter" name="nm_dokter" value="<?= old('nm_dokter') ?>" required>
                <?php if (session('errors.nm_dokter')): ?>
                    <div class="invalid-feedback"><?= session('errors.nm_dokter') ?></div>
                <?php endif; ?>
            </div>

            <div class="mb-3">
                <label for="id_poli" class="form-label">Poli <span class="text-danger">*</span></label>
                <select class="form-select <?= session('errors.id_poli') ? 'is-invalid' : '' ?>" 
                        id="id_poli" name="id_poli" required>
                    <option value="">-- Pilih Poli --</option>
                    <?php foreach ($poli as $p): ?>
                        <option value="<?= $p['id_poli'] ?>" <?= old('id_poli') == $p['id_poli'] ? 'selected' : '' ?>>
                            <?= $p['nm_poli'] ?>
                        </option>
                    <?php endforeach; ?>
                </select>
                <?php if (session('errors.id_poli')): ?>
                    <div class="invalid-feedback"><?= session('errors.id_poli') ?></div>
                <?php endif; ?>
            </div>

            <div class="d-grid gap-2">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save"></i> Simpan
                </button>
            </div>
        </form>
    </div>
</div>

<?= $this->include('layout/footer') ?>
