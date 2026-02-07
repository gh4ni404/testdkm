<?= $this->include('layout/header') ?>

<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2"><i class="fas fa-user-injured"></i> <?= $title ?></h1>
    <a href="<?= base_url('pasien/create') ?>" class="btn btn-primary">
        <i class="fas fa-plus"></i> Tambah Pasien
    </a>
</div>

<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-striped table-hover">
                <thead class="table-dark">
                    <tr>
                        <th>No. Rekam Medis</th>
                        <th>Nama Pasien</th>
                        <th>NIK</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($pasien)): ?>
                        <?php foreach ($pasien as $p): ?>
                            <tr>
                                <td><strong><?= esc($p['no_rekam_medis']) ?></strong></td>
                                <td><?= esc($p['nama_pasien']) ?></td>
                                <td><?= esc($p['NIK'] ?? '-') ?></td>
                                <td>
                                    <a href="<?= base_url('pasien/edit/' . $p['no_rekam_medis']) ?>" 
                                       class="btn btn-sm btn-warning btn-action">
                                        <i class="fas fa-edit"></i> Edit
                                    </a>
                                    <a href="<?= base_url('pasien/delete/' . $p['no_rekam_medis']) ?>" 
                                       class="btn btn-sm btn-danger btn-action"
                                       onclick="return confirm('Yakin ingin menghapus data ini?')">
                                        <i class="fas fa-trash"></i> Hapus
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="4" class="text-center">Belum ada data pasien</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?= $this->include('layout/footer') ?>
