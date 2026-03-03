<?php global $baseUrl; ?>
<section class="search-hero py-5">
    <div class="container">
        <!-- Modern Unified Search Bar -->
        <div class="modern-search-bar">
            <form id="searchForm" method="get" class="d-flex align-items-center gap-0">
                
                <!-- Location Input -->
                <div class="search-input-group location-input">
                    <svg class="search-icon" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path>
                        <circle cx="12" cy="10" r="3"></circle>
                    </svg>
                    <input type="text" 
                           class="search-input" 
                           name="location" 
                           placeholder="Lokasi Anda" 
                           value="<?= htmlspecialchars($filters['location'] ?? '') ?>">
                </div>

                <div class="search-divider"></div>

                <!-- Date Picker (Availability) -->
                <div class="search-input-group date-input">
                    <svg class="search-icon" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect>
                        <line x1="16" y1="2" x2="16" y2="6"></line>
                        <line x1="8" y1="2" x2="8" y2="6"></line>
                        <line x1="3" y1="10" x2="21" y2="10"></line>
                    </svg>
                    <input type="date" 
                           class="search-input date-input-field" 
                           name="available_from" 
                           placeholder="Kapan mulai ngekos?" 
                           value="<?= htmlspecialchars($filters['available_from'] ?? '') ?>">
                </div>

                <div class="search-divider"></div>

                <!-- Filter Icon (Opens Modal) -->
                <div class="search-input-group filter-icon-wrapper" id="openFilterBtn">
                    <svg class="filter-icon" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <line x1="4" y1="21" x2="4" y2="14"></line>
                        <line x1="4" y1="10" x2="4" y2="3"></line>
                        <line x1="12" y1="21" x2="12" y2="12"></line>
                        <line x1="12" y1="8" x2="12" y2="3"></line>
                        <line x1="20" y1="21" x2="20" y2="16"></line>
                        <line x1="20" y1="12" x2="20" y2="3"></line>
                        <line x1="1" y1="14" x2="7" y2="14"></line>
                        <line x1="9" y1="8" x2="15" y2="8"></line>
                        <line x1="17" y1="16" x2="23" y2="16"></line>
                    </svg>
                </div>

                <!-- Search Button -->
                <button type="submit" class="search-button">
                    <svg class="me-2" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                        <circle cx="11" cy="11" r="8"></circle>
                        <path d="m21 21-4.35-4.35"></path>
                    </svg>
                    Search Residence
                </button>
            </form>
        </div>
    </div>
</section>

<!-- Filter Modal -->
<div id="filterModal" class="filter-modal">
    <div class="filter-modal-overlay" id="filterModalOverlay"></div>
    <div class="filter-modal-content">
        <form id="filterForm" method="get">
            <!-- Keep location and date from main search -->
            <input type="hidden" name="location" id="filter_location" value="<?= htmlspecialchars($filters['location'] ?? '') ?>">
            <input type="hidden" name="available_from" id="filter_available_from" value="<?= htmlspecialchars($filters['available_from'] ?? '') ?>">
            
            <!-- Modal Header -->
            <div class="filter-header">
                <h5 class="filter-title">Filter</h5>
                <button type="button" class="filter-close" id="closeFilterBtn">&times;</button>
            </div>

            <!-- Modal Body -->
            <div class="filter-body">
                
                <!-- Sort Options -->
                <div class="filter-section">
                    <h6 class="filter-section-title">Urutkan</h6>
                    <div class="sort-options">
                        <label class="radio-option">
                            <input type="radio" name="sort" value="popular" <?= ($filters['sort'] ?? '') === 'popular' ? 'checked' : '' ?>>
                            <span>Paling populer</span>
                        </label>
                        <label class="radio-option">
                            <input type="radio" name="sort" value="newest" <?= ($filters['sort'] ?? 'newest') === 'newest' ? 'checked' : '' ?>>
                            <span>Hunian terbaru</span>
                        </label>
                        <label class="radio-option">
                            <input type="radio" name="sort" value="price_low" <?= ($filters['sort'] ?? '') === 'price_low' ? 'checked' : '' ?>>
                            <span>Harga terendah</span>
                        </label>
                        <label class="radio-option">
                            <input type="radio" name="sort" value="price_high" <?= ($filters['sort'] ?? '') === 'price_high' ? 'checked' : '' ?>>
                            <span>Harga tertinggi</span>
                        </label>
                    </div>
                </div>

                <!-- Property Type -->
                <div class="filter-section">
                    <h6 class="filter-section-title">Tipe Hunian</h6>
                    <div class="property-type-grid">
                        <?php
                        $selectedTypes = is_array($filters['type']) ? $filters['type'] : (!empty($filters['type']) ? [$filters['type']] : []);
                        ?>
                        <label class="type-card <?= in_array('kos', $selectedTypes) ? 'active' : '' ?>">
                            <input type="checkbox" name="type[]" value="kos" <?= in_array('kos', $selectedTypes) ? 'checked' : '' ?>>
                            <div class="type-card-content">
                                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path>
                                </svg>
                                <span>Kos</span>
                            </div>
                        </label>
                        <label class="type-card <?= in_array('kontrakan', $selectedTypes) ? 'active' : '' ?>">
                            <input type="checkbox" name="type[]" value="kontrakan" <?= in_array('kontrakan', $selectedTypes) ? 'checked' : '' ?>>
                            <div class="type-card-content">
                                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <rect x="4" y="2" width="16" height="20" rx="2" ry="2"></rect>
                                    <path d="M9 22v-6h6v6"></path>
                                    <path d="M8 6h.01M16 6h.01M8 10h.01M16 10h.01M8 14h.01M16 14h.01"></path>
                                </svg>
                                <span>Kontrakan</span>
                            </div>
                        </label>
                    </div>
                </div>

                <!-- Price Range -->
                <div class="filter-section">
                    <h6 class="filter-section-title">Rentang Harga / bulan</h6>
                    <div class="price-inputs">
                        <input type="number" 
                               class="price-input-box" 
                               name="min_price" 
                               placeholder="Harga minimum" 
                               value="<?= htmlspecialchars($filters['min_price'] ?? '') ?>">
                        <span class="price-separator">-</span>
                        <input type="number" 
                               class="price-input-box" 
                               name="max_price" 
                               placeholder="Harga maximum" 
                               value="<?= htmlspecialchars($filters['max_price'] ?? '') ?>">
                    </div>
                </div>

                <!-- Facilities -->
                <div class="filter-section">
                    <h6 class="filter-section-title">Fasilitas</h6>
                    <div class="facilities-grid">
                        <?php
                        $selectedFacilities = $filters['facilities'] ?? [];
                        foreach ($allFacilities as $facility):
                        ?>
                            <label class="facility-checkbox">
                                <input type="checkbox" 
                                       name="facilities[]" 
                                       value="<?= $facility['id'] ?>" 
                                       <?= in_array($facility['id'], $selectedFacilities) ? 'checked' : '' ?>>
                                <span><?= htmlspecialchars($facility['name']) ?></span>
                            </label>
                        <?php endforeach; ?>
                    </div>
                </div>

            </div>

            <!-- Modal Footer -->
            <div class="filter-footer">
                <button type="button" class="btn-reset" id="resetFilterBtn">Reset</button>
                <button type="submit" class="btn-apply">Terapkan Filter</button>
            </div>
        </form>
    </div>
</div>


<section class="py-4">
    <div class="container">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h5 class="mb-0">Rekomendasi di sekitar Anda</h5>
            <span class="small text-muted"><?= count($properties); ?> hunian ditemukan</span>
        </div>
        <div class="row g-3">
            <?php if (empty($properties)): ?>
                <div class="col-12 text-center text-muted py-5">Belum ada data properti. Silakan tambahkan dari halaman admin.</div>
            <?php else: ?>
                <?php foreach ($properties as $p): ?>
                    <div class="col-12 col-md-6 col-lg-3">
                        <a href="<?= $baseUrl; ?>?url=property/detail/<?= $p['id']; ?>" class="card property-card h-100 text-decoration-none text-dark">
                            <div class="ratio ratio-4x3 rounded-top overflow-hidden">
                                <?php if (!empty($p['primary_photo'])): ?>
                                    <img src="<?= $baseUrl; ?>public/uploads/<?= htmlspecialchars($p['primary_photo']); ?>" class="object-fit-cover" alt="<?= htmlspecialchars($p['name']); ?>">
                                <?php else: ?>
                                    <div class="placeholder-img d-flex align-items-center justify-content-center bg-light text-muted">Foto belum tersedia</div>
                                <?php endif; ?>
                            </div>
                            <div class="card-body">
                                <div class="small text-muted mb-1">Co-living  b7 <?= htmlspecialchars(ucfirst($p['property_type'])); ?></div>
                                <h6 class="card-title text-truncate-2 mb-1"><?= htmlspecialchars($p['name']); ?></h6>
                                <div class="small text-muted mb-2 text-truncate"><?= htmlspecialchars($p['city']); ?>  b7 <?= htmlspecialchars($p['address']); ?></div>
                                <div class="price-highlight mb-1">
                                    <span class="fw-bold text-danger">Rp <?= number_format($p['price_month'], 0, ',', '.'); ?></span>
                                    <span class="small text-muted">/ bulan</span>
                                </div>
                                <?php if (!empty($p['facilities'])): ?>
                                    <div class="small text-muted text-truncate">Fasilitas: <?= htmlspecialchars($p['facilities']); ?></div>
                                <?php endif; ?>
                            </div>
                        </a>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>
</section>
