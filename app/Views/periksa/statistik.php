<?= $this->include('layout/header') ?>

<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2"><i class="fas fa-chart-bar"></i> <?= $title ?></h1>
</div>

<!-- Filter -->
<div class="card mb-3">
    <div class="card-header">
        <i class="fas fa-filter"></i> Filter Data
    </div>
    <div class="card-body">
        <form action="<?= base_url('periksa/statistik') ?>" method="get">
            <div class="row">
                <div class="col-md-4">
                    <label for="tgl_dari" class="form-label">Tanggal Dari</label>
                    <input type="date" class="form-control" id="tgl_dari" name="tgl_dari" 
                           value="<?= $filters['tgl_dari'] ?? '' ?>">
                </div>
                <div class="col-md-4">
                    <label for="tgl_sampai" class="form-label">Tanggal Sampai</label>
                    <input type="date" class="form-control" id="tgl_sampai" name="tgl_sampai" 
                           value="<?= $filters['tgl_sampai'] ?? '' ?>">
                </div>
                <div class="col-md-4">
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
                    <a href="<?= base_url('periksa/statistik') ?>" class="btn btn-secondary">
                        <i class="fas fa-redo"></i> Reset
                    </a>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Statistik Table -->
<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-striped table-hover">
                <thead class="table-dark">
                    <tr>
                        <th>Kode Dokter</th>
                        <th>Nama Dokter</th>
                        <th>Poli</th>
                        <th>Jumlah Pasien</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($statistik)): ?>
                        <?php $total = 0; ?>
                        <?php foreach ($statistik as $s): ?>
                            <tr>
                                <td><strong><?= $s['kd_dokter'] ?></strong></td>
                                <td><?= $s['nm_dokter'] ?></td>
                                <td><span class="badge bg-info"><?= $s['nm_poli'] ?? '-' ?></span></td>
                                <td>
                                    <span class="badge bg-success fs-6"><?= $s['jumlah_pasien'] ?> pasien</span>
                                </td>
                            </tr>
                            <?php $total += $s['jumlah_pasien']; ?>
                        <?php endforeach; ?>
                        <tr class="table-info">
                            <td colspan="3" class="text-end"><strong>TOTAL</strong></td>
                            <td><strong><span class="badge bg-primary fs-6"><?= $total ?> pasien</span></strong></td>
                        </tr>
                    <?php else: ?>
                        <tr>
                            <td colspan="4" class="text-center">Tidak ada data statistik</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?= $this->include('layout/footer') ?>
