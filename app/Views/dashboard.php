<?= $this->include('layout/header') ?>

<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2"><i class="fas fa-tachometer-alt"></i> <?= $title ?></h1>
</div>

<!-- Statistics Cards -->
<div class="row">
    <div class="col-md-3">
        <div class="card stat-card border-primary">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h6 class="text-muted">Total Pasien</h6>
                        <h2 class="mb-0"><?= $total_pasien ?></h2>
                    </div>
                    <div class="text-primary">
                        <i class="fas fa-user-injured fa-3x"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card stat-card border-success">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h6 class="text-muted">Total Dokter</h6>
                        <h2 class="mb-0"><?= $total_dokter ?></h2>
                    </div>
                    <div class="text-success">
                        <i class="fas fa-user-md fa-3x"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card stat-card border-info">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h6 class="text-muted">Total Poli</h6>
                        <h2 class="mb-0"><?= $total_poli ?></h2>
                    </div>
                    <div class="text-info">
                        <i class="fas fa-clinic-medical fa-3x"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card stat-card border-warning">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h6 class="text-muted">Total Registrasi</h6>
                        <h2 class="mb-0"><?= $total_registrasi ?></h2>
                    </div>
                    <div class="text-warning">
                        <i class="fas fa-clipboard-list fa-3x"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Recent Registrations -->
<div class="row mt-4">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <i class="fas fa-list"></i> Registrasi Terakhir
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>No. Antrian</th>
                                <th>Tanggal</th>
                                <th>Nama Pasien</th>
                                <th>Poli</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($recent_registrasi)): ?>
                                <?php foreach (array_slice($recent_registrasi, 0, 5) as $reg): ?>
                                    <tr>
                                        <td><span class="badge bg-info"><?= $reg['no_registrasi'] ?></span></td>
                                        <td><?= date('d/m/Y', strtotime($reg['tgl_registrasi'])) ?></td>
                                        <td><?= $reg['nama_pasien'] ?></td>
                                        <td><?= $reg['nm_poli'] ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="4" class="text-center">Belum ada data registrasi</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-4">
        <div class="card">
            <div class="card-header">
                <i class="fas fa-chart-pie"></i> Statistik Pasien Per Dokter
            </div>
            <div class="card-body">
                <?php if (!empty($statistik_dokter)): ?>
                    <?php foreach ($statistik_dokter as $stat): ?>
                        <div class="mb-3">
                            <div class="d-flex justify-content-between mb-1">
                                <small><strong><?= $stat['nm_dokter'] ?></strong></small>
                                <small class="text-muted"><?= $stat['jumlah_pasien'] ?> pasien</small>
                            </div>
                            <div class="progress" style="height: 20px;">
                                <div class="progress-bar bg-primary" role="progressbar" 
                                     style="width: <?= ($stat['jumlah_pasien'] / max(array_column($statistik_dokter, 'jumlah_pasien'))) * 100 ?>%">
                                    <?= $stat['jumlah_pasien'] ?>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <p class="text-center text-muted">Belum ada data</p>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?= $this->include('layout/footer') ?>
