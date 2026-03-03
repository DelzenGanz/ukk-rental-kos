<?php global $baseUrl; ?>
<div class="container py-4" style="max-width:780px;">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h5 class="mb-0"><?= isset($property) && $property ? 'Edit Properti' : 'Tambah Properti'; ?></h5>
        <a href="<?= $baseUrl; ?>?url=admin/dashboard" class="btn btn-sm btn-outline-secondary rounded-pill">Kembali</a>
    </div>
    <div class="card border-0 shadow-sm">
        <div class="card-body">
            <form method="post" action="<?= $baseUrl; ?>?url=admin/propertySave" enctype="multipart/form-data">
                <?php if (!empty($property['id'])): ?>
                    <input type="hidden" name="id" value="<?= $property['id']; ?>">
                <?php endif; ?>
                <div class="mb-3">
                    <label class="form-label small">Nama Properti</label>
                    <input type="text" name="name" class="form-control" required value="<?= htmlspecialchars($property['name'] ?? ''); ?>">
                </div>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label small">Kota</label>
                        <input type="text" name="city" class="form-control" required value="<?= htmlspecialchars($property['city'] ?? ''); ?>">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label small">Tipe</label>
                        <select name="property_type" class="form-select">
                            <?php $type = $property['property_type'] ?? 'kos'; ?>
                            <option value="kos" <?= $type === 'kos' ? 'selected' : ''; ?>>Kos</option>
                            <option value="kontrakan" <?= $type === 'kontrakan' ? 'selected' : ''; ?>>Kontrakan</option>
                        </select>
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label small">Alamat Lengkap</label>
                    <textarea name="address" class="form-control" rows="2" required><?= htmlspecialchars($property['address'] ?? ''); ?></textarea>
                </div>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label small">Harga per bulan (Rp)</label>
                        <input type="number" name="price_month" class="form-control" required value="<?= htmlspecialchars($property['price_month'] ?? ''); ?>">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label small">Tersedia Mulai</label>
                        <input type="date" name="available_from" class="form-control" value="<?= htmlspecialchars($property['available_from'] ?? ''); ?>">
                        <div class="form-text small">Kosongkan jika tersedia sekarang</div>
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label small">Deskripsi</label>
                    <textarea name="description" class="form-control" rows="3"><?= htmlspecialchars($property['description'] ?? ''); ?></textarea>
                </div>
                <div class="mb-3">
                    <label class="form-label small d-block">Fasilitas</label>
                    <div class="d-flex flex-wrap gap-2">
                        <?php foreach ($facilities as $f): ?>
                            <?php $checked = in_array($f['id'], $selectedFacilities ?? [], true); ?>
                            <label class="badge rounded-pill bg-soft-primary text-primary fw-normal facility-pill">
                                <input type="checkbox" name="facility_ids[]" value="<?= $f['id']; ?>" <?= $checked ? 'checked' : ''; ?>>
                                <?= htmlspecialchars($f['name']); ?>
                            </label>
                        <?php endforeach; ?>
                    </div>
                </div>
                <?php if (!empty($existingPhotos)): ?>
                    <div class="mb-3 existing-photos">
                        <label class="form-label small d-block">Foto yang sudah ada <span id="photoCount" class="photo-count"><?= count($existingPhotos); ?> foto</span></label>
                        <div class="photo-grid">
                            <?php foreach ($existingPhotos as $photo): ?>
                                <div class="photo-item <?= $photo['is_primary'] ? 'primary' : ''; ?>">
                                    <?php if ($photo['is_primary']): ?>
                                        <span class="photo-badge">Primary</span>
                                    <?php endif; ?>
                                    <img src="<?= $baseUrl; ?>public/uploads/<?= htmlspecialchars($photo['filename']); ?>" alt="Photo">
                                    <div class="photo-actions">
                                        <button type="button" class="photo-btn btn-danger delete-photo-btn" data-photo-id="<?= $photo['id']; ?>">Hapus</button>
                                        <?php if (!$photo['is_primary']): ?>
                                            <button type="button" class="photo-btn btn-primary set-primary-btn" data-photo-id="<?= $photo['id']; ?>" data-property-id="<?= $property['id']; ?>">Primary</button>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                <?php endif; ?>
                <div class="mb-3">
                    <label class="form-label small">Upload Foto <?= !empty($existingPhotos) ? '(Tambahan)' : '(minimal 3, maksimal 5)'; ?></label>
                    <input type="file" 
                           id="photoUploadInput"
                           name="photos[]" 
                           class="form-control" 
                           multiple 
                           accept="image/jpeg,image/png,image/jpg,image/webp"
                           <?= empty($existingPhotos) ? 'required' : ''; ?>>
                    <div class="form-text small">
                        <?php if (!empty($existingPhotos)): ?>
                            📷 <strong>Pilih beberapa foto sekaligus</strong> - Upload foto baru akan ditambahkan ke foto yang sudah ada.
                        <?php else: ?>
                            📷 <strong>Pilih minimal 3 foto sekaligus</strong> - Tekan Ctrl (Windows) atau Cmd (Mac) untuk pilih banyak file, atau drag & drop.
                        <?php endif; ?>
                    </div>
                    <div id="fileCount" class="mt-2 small text-muted" style="display:none;">
                        <strong>File terpilih: <span id="fileCountNumber">0</span></strong>
                    </div>
                    <!-- Upload Preview -->
                    <div id="uploadPreview" class="upload-preview">
                        <div class="preview-label">Preview foto yang akan diupload:</div>
                        <div id="previewGrid" class="preview-grid"></div>
                    </div>
                </div>
                <div class="text-end">
                    <button type="submit" id="submitBtn" class="btn btn-primary rounded-pill px-4">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>
<link rel="stylesheet" href="<?= $baseUrl; ?>public/css/admin.css">
<script src="<?= $baseUrl; ?>public/js/admin-photos.js"></script>
