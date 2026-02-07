<?= $this->include('layout/header') ?>

<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2"><i class="fas fa-clinic-medical"></i> <?= $title ?></h1>
    <a href="<?= base_url('poli/create') ?>" class="btn btn-primary">
        <i class="fas fa-plus"></i> Tambah Poli
    </a>
</div>

<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-striped table-hover">
                <thead class="table-dark">
                    <tr>
                        <th>ID Poli</th>
                        <th>Nama Poli</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($poli)): ?>
                        <?php foreach ($poli as $p): ?>
                            <tr>
                                <td><strong><?= $p['id_poli'] ?></strong></td>
                                <td><?= $p['nm_poli'] ?></td>
                                <td>
                                    <a href="<?= base_url('poli/edit/' . $p['id_poli']) ?>" 
                                       class="btn btn-sm btn-warning btn-action">
                                        <i class="fas fa-edit"></i> Edit
                                    </a>
                                    <a href="<?= base_url('poli/delete/' . $p['id_poli']) ?>" 
                                       class="btn btn-sm btn-danger btn-action"
                                       onclick="return confirm('Yakin ingin menghapus data ini?')">
                                        <i class="fas fa-trash"></i> Hapus
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="3" class="text-center">Belum ada data poli</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?= $this->include('layout/footer') ?>
