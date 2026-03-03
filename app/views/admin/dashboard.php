<?php global $baseUrl; ?>
<div class="container py-4">
    <?php if (isset($_SESSION['upload_message'])): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <?= htmlspecialchars($_SESSION['upload_message']); ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
        <?php unset($_SESSION['upload_message']); ?>
    <?php endif; ?>
    
    <?php if (isset($_SESSION['upload_errors'])): ?>
        <div class="alert alert-warning alert-dismissible fade show" role="alert">
            <strong>Beberapa foto gagal diupload:</strong>
            <ul class="mb-0 mt-2">
                <?php foreach ($_SESSION['upload_errors'] as $error): ?>
                    <li><?= htmlspecialchars($error); ?></li>
                <?php endforeach; ?>
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
        <?php unset($_SESSION['upload_errors']); ?>
    <?php endif; ?>
    
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h5 class="mb-0">Kelola Properti</h5>
        <div class="d-flex gap-2">
            <a href="<?= $baseUrl; ?>?url=admin/propertyForm" class="btn btn-sm btn-primary rounded-pill">+ Tambah Properti</a>
            <a href="<?= $baseUrl; ?>?url=admin/logout" class="btn btn-sm btn-outline-secondary rounded-pill">Logout</a>
        </div>
    </div>
    <div class="card border-0 shadow-sm">
        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>#</th>
                        <th>Nama</th>
                        <th>Kota</th>
                        <th>Harga / bulan</th>
                        <th>Tipe</th>
                        <th>Foto</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($properties)): ?>
                        <tr>
                            <td colspan="7" class="text-center text-muted small py-4">Belum ada data properti.</td>
                        </tr>
                    <?php else: ?>
                        <?php 
                        global $dbConfig;
                        $propertyModel = new \App\Models\Property($dbConfig);
                        foreach ($properties as $i => $p): 
                            $photoCount = $propertyModel->getPhotoCount($p['id']);
                        ?>
                            <tr>
                                <td><?= $i + 1; ?></td>
                                <td><?= htmlspecialchars($p['name']); ?></td>
                                <td><?= htmlspecialchars($p['city']); ?></td>
                                <td>Rp <?= number_format($p['price_month'], 0, ',', '.'); ?></td>
                                <td><?= htmlspecialchars(ucfirst($p['property_type'])); ?></td>
                                <td>
                                    <span class="badge <?= $photoCount >= 3 ? 'bg-success' : 'bg-warning text-dark'; ?>">
                                        <?= $photoCount; ?> foto
                                    </span>
                                </td>
                                <td>
                                    <a href="<?= $baseUrl; ?>?url=admin/propertyForm/<?= $p['id']; ?>" class="btn btn-sm btn-outline-primary">Edit</a>
                                    <a href="<?= $baseUrl; ?>?url=admin/propertyDelete/<?= $p['id']; ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Hapus properti ini?');">Hapus</a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
