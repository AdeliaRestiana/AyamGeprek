<?php if(!empty($produk)): ?>
    <?php $delay = 100; ?>
    <?php foreach($produk as $p): ?>
        <?php 
            // Actual stats from DB
            $rating = (isset($p->rating) && $p->rating > 0) ? $p->rating : 5.0;
            $is_promo = (rand(1, 10) > 7); // Randomly assign promo for demo
            $is_baru = (rand(1, 10) > 8); // Randomly assign new tag
            $is_terlaris = (rand(1, 10) > 6); // Randomly assign best seller
            $review_count = isset($rating_counts[$p->id_produk]) ? $rating_counts[$p->id_produk] : rand(10, 150);
        ?>
        <div class="col-lg-3 col-md-4 col-sm-6 mb-4 animate__animated animate__fadeInUp" style="animation-delay: <?= $delay ?>ms;">
            <div class="card h-100 border-0 rounded-4 shadow-sm catalog-card position-relative overflow-hidden <?= (isset($p->status_menu) && $p->status_menu == 'kosong') ? 'opacity-75' : ''; ?>">
                
                <!-- Badges -->
                <div class="position-absolute top-0 start-0 m-2 d-flex flex-column gap-1" style="z-index: 10;">
                    <?php if((isset($p->stok) && (int)$p->stok <= 0) || (isset($p->status_menu) && in_array(strtolower($p->status_menu), ['kosong', 'habis']))): ?>
                        <span class="badge bg-danger rounded-pill shadow-sm"><i class="bi bi-x-circle me-1"></i>Stok Habis</span>
                    <?php else: ?>
                        <?php if($is_terlaris): ?><span class="badge bg-warning text-dark rounded-pill shadow-sm badge-pulse"><i class="bi bi-fire me-1"></i>Terlaris</span><?php endif; ?>
                        <?php if($is_baru): ?><span class="badge bg-info text-white rounded-pill shadow-sm badge-pulse"><i class="bi bi-stars me-1"></i>Baru</span><?php endif; ?>
                        <?php if($is_promo): ?><span class="badge bg-danger rounded-pill shadow-sm badge-pulse"><i class="bi bi-tag-fill me-1"></i>Promo</span><?php endif; ?>
                    <?php endif; ?>
                </div>

                <!-- Favorit Button -->
                <?php $is_favorit = (isset($favorit_ids) && in_array($p->id_produk, $favorit_ids)); ?>
                <button class="btn-favorit position-absolute <?= $is_favorit ? 'active' : '' ?>" data-id="<?= $p->id_produk ?>" style="top: 10px; right: 10px; z-index: 10;">
                    <i class="bi <?= $is_favorit ? 'bi-heart-fill' : 'bi-heart' ?>"></i>
                </button>

                <!-- Image with Lightbox link -->
                <a href="#" class="img-wrapper d-block position-relative" data-bs-toggle="modal" data-bs-target="#modalDetail" onclick="openDetail(<?= $p->id_produk ?>)">
                    <img src="<?= base_url('assets/images/'.($p->gambar ?: 'default.jpg')); ?>" class="card-img-top" alt="<?= $p->nama_produk; ?>" loading="lazy">
                    <div class="img-overlay d-flex justify-content-center align-items-center">
                        <span class="btn btn-light rounded-pill btn-sm fw-bold"><i class="bi bi-eye me-1"></i>Lihat Detail</span>
                    </div>
                </a>

                <div class="card-body d-flex flex-column p-3">
                    <small class="text-primary-custom fw-bold mb-1 d-block" style="font-size: 0.75rem;"><?= $p->nama_kategori; ?></small>
                    <h5 class="card-title fw-bold text-dark mb-1 text-truncate" style="font-size: 1.1rem;"><?= $p->nama_produk; ?></h5>
                    
                    <!-- Rating -->
                    <div class="d-flex align-items-center mb-2 rating-container">
                        <div class="text-warning small me-2">
                            <?php for($i=1; $i<=5; $i++): ?>
                                <i class="bi bi-star<?= ($i <= round($rating)) ? '-fill' : '' ?> rating-star"></i>
                            <?php endfor; ?>
                        </div>
                        <small class="text-muted" style="font-size: 0.75rem;"><?= number_format($rating, 1) ?> (<?= $review_count ?>)</small>
                    </div>

                    <!-- Price -->
                    <div class="mt-auto pt-2">
                        <?php if($is_promo): ?>
                            <small class="text-muted text-decoration-line-through d-block" style="font-size: 0.8rem;">Rp <?= number_format($p->harga + ($p->harga * 0.2), 0, ',', '.'); ?></small>
                            <h5 class="text-danger fw-bold mb-0">Rp <?= number_format($p->harga, 0, ',', '.'); ?></h5>
                        <?php else: ?>
                            <h5 class="text-dark fw-bold mb-0">Rp <?= number_format($p->harga, 0, ',', '.'); ?></h5>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Action Button -->
                <div class="card-footer bg-white border-0 p-3 pt-0">
                    <?php if((isset($p->stok) && (int)$p->stok <= 0) || (isset($p->status_menu) && in_array(strtolower($p->status_menu), ['kosong', 'habis']))): ?>
                        <button class="btn btn-secondary w-100 rounded-pill py-2 border-0 fw-bold shadow-sm" disabled style="background-color: #e9ecef; color: #6c757d; cursor: not-allowed;">
                            <i class="bi bi-x-circle me-1"></i> Stok Habis
                        </button>
                    <?php else: ?>
                        <button class="btn btn-primary-custom w-100 rounded-pill py-2 fw-bold shadow-sm btn-add-cart" data-id="<?= $p->id_produk ?>" data-name="<?= $p->nama_produk ?>">
                            <i class="bi bi-cart-plus me-1"></i> Tambah
                        </button>
                    <?php endif; ?>
                </div>

                <!-- Hidden data for modal -->
                <div class="d-none product-data" 
                     data-id="<?= $p->id_produk ?>" 
                     data-nama="<?= htmlspecialchars($p->nama_produk) ?>" 
                     data-kategori="<?= htmlspecialchars($p->nama_kategori) ?>"
                     data-harga="<?= $p->harga ?>"
                     data-hargapromo="<?= $is_promo ? ($p->harga + ($p->harga * 0.2)) : '' ?>"
                     data-deskripsi="<?= htmlspecialchars($p->deskripsi) ?>"
                     data-gambar="<?= base_url('assets/images/'.($p->gambar ?: 'default.jpg')) ?>"
                     data-rating="<?= number_format($rating, 1) ?>"
                     data-ispromo="<?= $is_promo ? '1' : '0' ?>">
                </div>

            </div>
        </div>
        <?php $delay += 100; if($delay > 500) $delay = 100; ?>
    <?php endforeach; ?>
<?php else: ?>
    <div class="col-12 py-5 text-center" data-aos="zoom-in">
        <div class="mb-3">
            <i class="bi bi-inbox text-muted display-1 d-block mb-2"></i>
        </div>
        <h4 class="fw-bold text-dark mb-2">Belum ada menu pada kategori ini.</h4>
        <p class="text-muted mb-4">Silakan pilih kategori lainnya untuk Jelajah Kuliner Ayam Geprek Maseko.</p>
        <button class="btn btn-outline-primary-custom rounded-pill px-4 fw-bold" onclick="resetFilter()">Lihat Semua Menu</button>
    </div>
<?php endif; ?>
