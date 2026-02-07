<?= $this->include('layout/header') ?>

<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2"><i class="fas fa-clipboard-list"></i> <?= $title ?></h1>
    <a href="<?= base_url('registrasi/create') ?>" class="btn btn-primary">
        <i class="fas fa-plus"></i> Registrasi Pasien
    </a>
</div>

<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-striped table-hover">
                <thead class="table-dark">
                    <tr>
                        <th>No. Antrian</th>
                        <th>Tanggal Registrasi</th>
                        <th>No. Rekam Medis</th>
                        <th>Nama Pasien</th>
                        <th>NIK</th>
                        <th>Poli Tujuan</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($registrasi)): ?>
                        <?php foreach ($registrasi as $r): ?>
                            <tr>
                                <td><span class="badge bg-info fs-6"><?= $r['no_registrasi'] ?></span></td>
                                <td><?= date('d/m/Y', strtotime($r['tgl_registrasi'])) ?></td>
                                <td><?= $r['no_rekam_medis'] ?></td>
                                <td><?= $r['nama_pasien'] ?></td>
                                <td><?= $r['NIK'] ?></td>
                                <td><span class="badge bg-success"><?= $r['nm_poli'] ?></span></td>
                                <td>
                                    <a href="<?= base_url('registrasi/delete/' . $r['id']) ?>" 
                                       class="btn btn-sm btn-danger btn-action"
                                       onclick="return confirm('Yakin ingin menghapus data ini?')">
                                        <i class="fas fa-trash"></i> Hapus
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="7" class="text-center">Belum ada data registrasi</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?= $this->include('layout/footer') ?>
