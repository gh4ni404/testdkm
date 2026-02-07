<?= $this->include('layout/header') ?>

<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2"><i class="fas fa-user-injured"></i> <?= $title ?></h1>
    <a href="<?= base_url('pasien') ?>" class="btn btn-secondary">
        <i class="fas fa-arrow-left"></i> Kembali
    </a>
</div>

<div class="card">
    <div class="card-body">
        <form action="<?= base_url('pasien/store') ?>" method="post">
            <?= csrf_field() ?>
            
            <div class="mb-3">
                <label for="no_rekam_medis" class="form-label">No. Rekam Medis <span class="text-danger">*</span></label>
                <input type="text" class="form-control <?= session('errors.no_rekam_medis') ? 'is-invalid' : '' ?>" 
                       id="no_rekam_medis" name="no_rekam_medis" value="<?= old('no_rekam_medis') ?>" required>
                <?php if (session('errors.no_rekam_medis')): ?>
                    <div class="invalid-feedback"><?= session('errors.no_rekam_medis') ?></div>
                <?php endif; ?>
            </div>

            <div class="mb-3">
                <label for="nama_pasien" class="form-label">Nama Pasien <span class="text-danger">*</span></label>
                <input type="text" class="form-control <?= session('errors.nama_pasien') ? 'is-invalid' : '' ?>" 
                       id="nama_pasien" name="nama_pasien" value="<?= old('nama_pasien') ?>" required>
                <?php if (session('errors.nama_pasien')): ?>
                    <div class="invalid-feedback"><?= session('errors.nama_pasien') ?></div>
                <?php endif; ?>
            </div>

            <div class="mb-3">
                <label for="NIK" class="form-label">NIK (16 digit) <span class="text-danger">*</span></label>
                <input type="text" class="form-control <?= session('errors.NIK') ? 'is-invalid' : '' ?>" 
                       id="NIK" name="NIK" value="<?= old('NIK') ?>" maxlength="16" required>
                <?php if (session('errors.NIK')): ?>
                    <div class="invalid-feedback"><?= session('errors.NIK') ?></div>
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
