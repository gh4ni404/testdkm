<?= $this->include('layout/header') ?>

<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2"><i class="fas fa-stethoscope"></i> <?= $title ?></h1>
    <a href="<?= base_url('periksa') ?>" class="btn btn-secondary">
        <i class="fas fa-arrow-left"></i> Kembali
    </a>
</div>

<div class="card">
    <div class="card-body">
        <form action="<?= base_url('periksa/store') ?>" method="post">
            <?= csrf_field() ?>
            
            <div class="mb-3">
                <label for="no_rekam_medis" class="form-label">Pasien <span class="text-danger">*</span></label>
                <select class="form-select <?= session('errors.no_rekam_medis') ? 'is-invalid' : '' ?>" 
                        id="no_rekam_medis" name="no_rekam_medis" required>
                    <option value="">-- Pilih Pasien --</option>
                    <?php foreach ($pasien as $p): ?>
                        <option value="<?= $p['no_rekam_medis'] ?>" <?= old('no_rekam_medis') == $p['no_rekam_medis'] ? 'selected' : '' ?>>
                            <?= $p['no_rekam_medis'] ?> - <?= $p['nama_pasien'] ?>
                        </option>
                    <?php endforeach; ?>
                </select>
                <?php if (session('errors.no_rekam_medis')): ?>
                    <div class="invalid-feedback"><?= session('errors.no_rekam_medis') ?></div>
                <?php endif; ?>
            </div>

            <div class="mb-3">
                <label for="kd_dokter" class="form-label">Dokter <span class="text-danger">*</span></label>
                <select class="form-select <?= session('errors.kd_dokter') ? 'is-invalid' : '' ?>" 
                        id="kd_dokter" name="kd_dokter" required>
                    <option value="">-- Pilih Dokter --</option>
                    <?php foreach ($dokter as $d): ?>
                        <option value="<?= $d['kd_dokter'] ?>" <?= old('kd_dokter') == $d['kd_dokter'] ? 'selected' : '' ?>>
                            <?= $d['kd_dokter'] ?> - <?= $d['nm_dokter'] ?>
                        </option>
                    <?php endforeach; ?>
                </select>
                <?php if (session('errors.kd_dokter')): ?>
                    <div class="invalid-feedback"><?= session('errors.kd_dokter') ?></div>
                <?php endif; ?>
            </div>

            <div class="mb-3">
                <label for="ket_diagnosa" class="form-label">Keterangan Diagnosa <span class="text-danger">*</span></label>
                <textarea class="form-control <?= session('errors.ket_diagnosa') ? 'is-invalid' : '' ?>" 
                          id="ket_diagnosa" name="ket_diagnosa" rows="4" 
                          placeholder="Masukkan keterangan diagnosa pasien..." required><?= old('ket_diagnosa') ?></textarea>
                <?php if (session('errors.ket_diagnosa')): ?>
                    <div class="invalid-feedback"><?= session('errors.ket_diagnosa') ?></div>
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
