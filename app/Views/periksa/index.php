<?= $this->include('layout/header') ?>

<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2"><i class="fas fa-stethoscope"></i> <?= $title ?></h1>
    <a href="<?= base_url('periksa/create') ?>" class="btn btn-primary">
        <i class="fas fa-plus"></i> Tambah Data Pemeriksaan
    </a>
</div>

<!-- Filter -->
<div class="card mb-3">
    <div class="card-header">
        <i class="fas fa-filter"></i> Filter Data
    </div>
    <div class="card-body">
        <form action="<?= base_url('periksa') ?>" method="get">
            <div class="row">
                <div class="col-md-3">
                    <label for="tgl_dari" class="form-label">Tanggal Dari</label>
                    <input type="date" class="form-control" id="tgl_dari" name="tgl_dari" 
                           value="<?= $filters['tgl_dari'] ?? '' ?>">
                </div>
                <div class="col-md-3">
                    <label for="tgl_sampai" class="form-label">Tanggal Sampai</label>
                    <input type="date" class="form-control" id="tgl_sampai" name="tgl_sampai" 
                           value="<?= $filters['tgl_sampai'] ?? '' ?>">
                </div>
                <div class="col-md-3">
                    <label for="nama_pasien" class="form-label">Nama Pasien</label>
                    <input type="text" class="form-control" id="nama_pasien" name="nama_pasien" 
                           placeholder="Cari nama pasien..." value="<?= $filters['nama_pasien'] ?? '' ?>">
                </div>
                <div class="col-md-3">
                    <label for="nama_dokter" class="form-label">Nama Dokter</label>
                    <input type="text" class="form-control" id="nama_dokter" name="nama_dokter" 
                           placeholder="Cari nama dokter..." value="<?= $filters['nama_dokter'] ?? '' ?>">
                </div>
            </div>
            <div class="row mt-3">
                <div class="col-md-12">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-search"></i> Cari
                    </button>
                    <a href="<?= base_url('periksa') ?>" class="btn btn-secondary">
                        <i class="fas fa-redo"></i> Reset
                    </a>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Data Table -->
<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-striped table-hover">
                <thead class="table-dark">
                    <tr>
                        <th>No. RM</th>
                        <th>Nama Pasien</th>
                        <th>NIK</th>
                        <th>No. Antrian</th>
                        <th>Tanggal</th>
                        <th>Poli</th>
                        <th>Dokter</th>
                        <th>Diagnosa</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($periksa)): ?>
                        <?php foreach ($periksa as $p): ?>
                            <tr>
                                <td><strong><?= $p['no_rekam_medis'] ?></strong></td>
                                <td><?= $p['nama_pasien'] ?></td>
                                <td><?= $p['NIK'] ?></td>
                                <td><span class="badge bg-info"><?= $p['no_registrasi'] ?? '-' ?></span></td>
                                <td><?= $p['tgl_registrasi'] ? date('d/m/Y', strtotime($p['tgl_registrasi'])) : '-' ?></td>
                                <td><span class="badge bg-success"><?= $p['nm_poli'] ?? '-' ?></span></td>
                                <td><?= $p['nm_dokter'] ?? '-' ?></td>
                                <td><?= $p['ket_diagnosa'] ?? '-' ?></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="8" class="text-center">Tidak ada data pemeriksaan</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?= $this->include('layout/footer') ?>
