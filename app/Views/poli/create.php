<?= $this->include('layout/header') ?>

<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2"><i class="fas fa-clinic-medical"></i> <?= $title ?></h1>
    <a href="<?= base_url('poli') ?>" class="btn btn-secondary">
        <i class="fas fa-arrow-left"></i> Kembali
    </a>
</div>

<div class="card">
    <div class="card-body">
        <form action="<?= base_url('poli/store') ?>" method="post">
            <?= csrf_field() ?>
            
            <div class="mb-3">
                <label for="nm_poli" class="form-label">Nama Poli <span class="text-danger">*</span></label>
                <input type="text" class="form-control <?= session('errors.nm_poli') ? 'is-invalid' : '' ?>" 
                       id="nm_poli" name="nm_poli" value="<?= old('nm_poli') ?>" 
                       placeholder="contoh: Poli Gigi" required>
                <?php if (session('errors.nm_poli')): ?>
                    <div class="invalid-feedback"><?= session('errors.nm_poli') ?></div>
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
