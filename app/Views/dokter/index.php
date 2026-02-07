<?= $this->include('layout/header') ?>

<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2"><i class="fas fa-user-md"></i> <?= $title ?></h1>
    <a href="<?= base_url('dokter/create') ?>" class="btn btn-primary">
        <i class="fas fa-plus"></i> Tambah Dokter
    </a>
</div>

<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-striped table-hover">
                <thead class="table-dark">
                    <tr>
                        <th>Kode Dokter</th>
                        <th>Nama Dokter</th>
                        <th>Poli</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($dokter)): ?>
                        <?php foreach ($dokter as $d): ?>
                            <tr>
                                <td><strong><?= $d['kd_dokter'] ?></strong></td>
                                <td><?= $d['nm_dokter'] ?></td>
                                <td><span class="badge bg-info"><?= $d['nm_poli'] ?? '-' ?></span></td>
                                <td>
                                    <a href="<?= base_url('dokter/edit/' . $d['kd_dokter']) ?>" 
                                       class="btn btn-sm btn-warning btn-action">
                                        <i class="fas fa-edit"></i> Edit
                                    </a>
                                    <a href="<?= base_url('dokter/delete/' . $d['kd_dokter']) ?>" 
                                       class="btn btn-sm btn-danger btn-action"
                                       onclick="return confirm('Yakin ingin menghapus data ini?')">
                                        <i class="fas fa-trash"></i> Hapus
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="4" class="text-center">Belum ada data dokter</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?= $this->include('layout/footer') ?>
