<?= $this->include('layout/header') ?>

<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2"><i class="fas fa-clipboard-list"></i> <?= $title ?></h1>
    <a href="<?= base_url('registrasi') ?>" class="btn btn-secondary">
        <i class="fas fa-arrow-left"></i> Kembali
    </a>
</div>

<div class="card">
    <div class="card-body">
        <div class="alert alert-info">
            <i class="fas fa-info-circle"></i> Nomor antrian akan digenerate otomatis berdasarkan tanggal dan poli yang dipilih (Format: 001-999)
        </div>
        
        <form action="<?= base_url('registrasi/store') ?>" method="post">
            <?= csrf_field() ?>
            
            <div class="mb-3">
                <label for="no_rekam_medis" class="form-label">Pasien <span class="text-danger">*</span></label>
                <select class="form-select <?= session('errors.no_rekam_medis') ? 'is-invalid' : '' ?>" 
                        id="no_rekam_medis" name="no_rekam_medis" required>
                    <option value="">-- Pilih Pasien --</option>
                    <?php foreach ($pasien as $p): ?>
                        <option value="<?= $p['no_rekam_medis'] ?>" <?= old('no_rekam_medis') == $p['no_rekam_medis'] ? 'selected' : '' ?>>
                            <?= $p['no_rekam_medis'] ?> - <?= $p['nama_pasien'] ?> (NIK: <?= $p['NIK'] ?>)
                        </option>
                    <?php endforeach; ?>
                </select>
                <?php if (session('errors.no_rekam_medis')): ?>
                    <div class="invalid-feedback"><?= session('errors.no_rekam_medis') ?></div>
                <?php endif; ?>
            </div>

            <div class="mb-3">
                <label for="tgl_registrasi" class="form-label">Tanggal Registrasi <span class="text-danger">*</span></label>
                <input type="date" class="form-control <?= session('errors.tgl_registrasi') ? 'is-invalid' : '' ?>" 
                       id="tgl_registrasi" name="tgl_registrasi" 
                       value="<?= old('tgl_registrasi', date('Y-m-d')) ?>" required>
                <?php if (session('errors.tgl_registrasi')): ?>
                    <div class="invalid-feedback"><?= session('errors.tgl_registrasi') ?></div>
                <?php endif; ?>
            </div>

            <div class="mb-3">
                <label for="id_poli_tujuan" class="form-label">Poli Tujuan <span class="text-danger">*</span></label>
                <select class="form-select <?= session('errors.id_poli_tujuan') ? 'is-invalid' : '' ?>" 
                        id="id_poli_tujuan" name="id_poli_tujuan" required>
                    <option value="">-- Pilih Poli --</option>
                    <?php foreach ($poli as $p): ?>
                        <option value="<?= $p['id_poli'] ?>" <?= old('id_poli_tujuan') == $p['id_poli'] ? 'selected' : '' ?>>
                            <?= $p['nm_poli'] ?>
                        </option>
                    <?php endforeach; ?>
                </select>
                <?php if (session('errors.id_poli_tujuan')): ?>
                    <div class="invalid-feedback"><?= session('errors.id_poli_tujuan') ?></div>
                <?php endif; ?>
            </div>

            <div class="d-grid gap-2">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save"></i> Simpan Registrasi
                </button>
            </div>
        </form>
    </div>
</div>

<?= $this->include('layout/footer') ?>
