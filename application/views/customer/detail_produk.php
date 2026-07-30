<div class="container py-5">
    <?php if(!empty($produk)): ?>
    <div class="row">
        <div class="col-md-5 mb-4">
            <div class="card card-custom border-0 overflow-hidden shadow-sm position-relative">
                <?php if((isset($produk->stok) && (int)$produk->stok <= 0) || (isset($produk->status_menu) && in_array(strtolower($produk->status_menu), ['kosong', 'habis']))): ?>
                    <span class="badge bg-danger bg-opacity-75 text-white position-absolute m-3 px-3 py-2 rounded-pill shadow-sm fs-6" style="top: 0; left: 0; z-index: 10;">
                        <i class="bi bi-exclamation-triangle-fill me-1"></i> Stok Habis
                    </span>
                <?php endif; ?>
                <img src="<?= base_url('assets/images/'.($produk->gambar ?: 'default.jpg')); ?>" class="img-fluid" alt="<?= htmlspecialchars($produk->nama_produk); ?>">
            </div>
        </div>
        <div class="col-md-7">
            <span class="badge bg-pastel-pink text-dark mb-2 px-3 py-2 rounded-3 fs-6"><?= htmlspecialchars($produk->nama_kategori); ?></span>
            <h2 class="fw-bold text-dark mt-2"><?= htmlspecialchars($produk->nama_produk); ?></h2>
            <?php 
                $avg = isset($rating_stats['avg_rating']) ? $rating_stats['avg_rating'] : 0;
                $total_reviews = isset($rating_stats['total_reviews']) ? $rating_stats['total_reviews'] : 0;
            ?>
            <div class="mb-3 text-warning fs-5">
                <?php for($i=1; $i<=5; $i++): ?>
                    <?php if($i <= $avg): ?>
                        <i class="bi bi-star-fill"></i>
                    <?php elseif($i - 0.5 <= $avg): ?>
                        <i class="bi bi-star-half"></i>
                    <?php else: ?>
                        <i class="bi bi-star"></i>
                    <?php endif; ?>
                <?php endfor; ?>
                <span class="text-muted ms-2 fs-6">(<?= $avg; ?> / 5 dari <?= $total_reviews; ?> Review)</span>
            </div>
            
            <!-- Realtime Price Header -->
            <div class="d-flex align-items-baseline mb-4">
                <h3 class="text-primary-custom fw-bold mb-0 me-2" id="display_product_price">Rp <?= number_format($produk->harga, 0, ',', '.'); ?></h3>
                <small class="text-muted" style="font-size:0.85rem;">(Harga Total per Porsi)</small>
            </div>
            
            <p class="text-muted lh-lg"><?= nl2br(htmlspecialchars($produk->deskripsi)); ?></p>
            
            <hr>
            
            <form action="<?= base_url('keranjang/add'); ?>" method="post" id="form_detail_produk">
                <input type="hidden" name="id_produk" value="<?= $produk->id_produk; ?>">
                
                <div class="row mb-4">
                    <?php 
                    $cat_id = $produk->id_kategori;
                    $cat_name = strtolower($produk->nama_kategori);
                    $is_beverage = ($cat_id == 4 || strpos($cat_name, 'minuman') !== false);
                    $is_snack = ($cat_id == 5 || strpos($cat_name, 'snack') !== false);
                    $is_spicy_cat = (!$is_beverage && !$is_snack && (in_array($cat_id, [1, 2]) || in_array($cat_name, ['ayam', 'ikan'])));
                    ?>

                    <?php if($is_beverage): ?>
                    <!-- A. Opsi khusus Minuman -->
                    <!-- 1. Pilihan Suhu (Ice / Hot) -->
                    <div class="col-12 mb-3">
                        <label class="fw-bold mb-2 text-dark"><i class="bi bi-snow text-info me-1"></i> Pilihan Suhu Minuman <span class="text-danger">*</span></label>
                        <div class="row g-2">
                            <div class="col-6">
                                <input type="radio" class="btn-check" name="jenis_minuman" id="suhu_ice" value="Ice" data-price="0" checked required <?= (isset($produk->status_menu) && $produk->status_menu == 'kosong') ? 'disabled' : ''; ?>>
                                <label class="btn btn-outline-info text-dark w-100 rounded-3 text-center p-2 shadow-none" for="suhu_ice">
                                    <span class="d-block fw-bold">🧊 Ice</span>
                                    <small class="text-muted" style="font-size:0.75rem;">+Rp0</small>
                                </label>
                            </div>
                            <div class="col-6">
                                <input type="radio" class="btn-check" name="jenis_minuman" id="suhu_hot" value="Hot" data-price="0" <?= (isset($produk->status_menu) && $produk->status_menu == 'kosong') ? 'disabled' : ''; ?>>
                                <label class="btn btn-outline-info text-dark w-100 rounded-3 text-center p-2 shadow-none" for="suhu_hot">
                                    <span class="d-block fw-bold">☕ Hot</span>
                                    <small class="text-muted" style="font-size:0.75rem;">+Rp0</small>
                                </label>
                            </div>
                        </div>
                    </div>

                    <!-- 2. Tingkat Kemanisan -->
                    <div class="col-12 mb-3">
                        <label class="fw-bold mb-2 text-dark"><i class="bi bi-droplet-fill text-warning me-1"></i> Tingkat Kemanisan <span class="text-danger">*</span></label>
                        <div class="row g-2">
                            <div class="col-4">
                                <input type="radio" class="btn-check" name="tingkat_gula" id="gula_less" value="Less Sugar (30%)" data-price="0" required <?= (isset($produk->status_menu) && $produk->status_menu == 'kosong') ? 'disabled' : ''; ?>>
                                <label class="btn btn-outline-warning text-dark w-100 rounded-3 text-center p-2 shadow-none" for="gula_less">
                                    <span class="d-block fw-bold" style="font-size:0.82rem;">🍃 Less Sugar (30%)</span>
                                    <small class="text-muted" style="font-size:0.75rem;">+Rp0</small>
                                </label>
                            </div>
                            <div class="col-4">
                                <input type="radio" class="btn-check" name="tingkat_gula" id="gula_normal" value="Normal Sugar (100%)" data-price="0" checked <?= (isset($produk->status_menu) && $produk->status_menu == 'kosong') ? 'disabled' : ''; ?>>
                                <label class="btn btn-outline-warning text-dark w-100 rounded-3 text-center p-2 shadow-none" for="gula_normal">
                                    <span class="d-block fw-bold" style="font-size:0.82rem;">🥄 Normal (100%)</span>
                                    <small class="text-muted" style="font-size:0.75rem;">+Rp0</small>
                                </label>
                            </div>
                            <div class="col-4">
                                <input type="radio" class="btn-check" name="tingkat_gula" id="gula_sweet" value="Sweet (150%)" data-price="1000" <?= (isset($produk->status_menu) && $produk->status_menu == 'kosong') ? 'disabled' : ''; ?>>
                                <label class="btn btn-outline-warning text-dark w-100 rounded-3 text-center p-2 shadow-none" for="gula_sweet">
                                    <span class="d-block fw-bold" style="font-size:0.82rem;">🍯 Sweet (150%)</span>
                                    <small class="text-success fw-semibold" style="font-size:0.75rem;">+Rp1.000</small>
                                </label>
                            </div>
                        </div>
                    </div>

                    <input type="hidden" name="level_sambal" value="">
                    <input type="hidden" name="jenis_nasi" value="">
                    <input type="hidden" name="bagian_menu" value="">
                    <input type="hidden" name="id_topping" value="">

                    <?php elseif($is_snack): ?>
                    <!-- B. Opsi khusus Snack -->
                    <div class="col-12 mb-3">
                        <label class="fw-bold mb-2 text-dark"><i class="bi bi-fire text-danger me-1"></i> Tingkat Kepedasan <span class="text-danger">*</span></label>
                        <div class="row g-2">
                            <div class="col-6">
                                <input type="radio" class="btn-check" name="level_sambal" id="snack_pedas" value="Pedas" checked required <?= (isset($produk->status_menu) && $produk->status_menu == 'kosong') ? 'disabled' : ''; ?>>
                                <label class="btn btn-outline-danger w-100 rounded-3 text-center p-2 shadow-none" for="snack_pedas">
                                    <span class="d-block fw-bold">🌶️ Pedas</span>
                                </label>
                            </div>
                            <div class="col-6">
                                <input type="radio" class="btn-check" name="level_sambal" id="snack_tidak_pedas" value="Tidak Pedas" <?= (isset($produk->status_menu) && $produk->status_menu == 'kosong') ? 'disabled' : ''; ?>>
                                <label class="btn btn-outline-danger w-100 rounded-3 text-center p-2 shadow-none" for="snack_tidak_pedas">
                                    <span class="d-block fw-bold">😊 Tidak Pedas</span>
                                </label>
                            </div>
                        </div>
                    </div>
                    <input type="hidden" name="jenis_nasi" value="">
                    <input type="hidden" name="bagian_menu" value="">
                    <input type="hidden" name="jenis_minuman" value="">
                    <input type="hidden" name="tingkat_gula" value="">
                    <input type="hidden" name="id_topping" value="">

                    <?php else: ?>
                    <!-- C. Opsi khusus Makanan (Ayam / Ikan) -->
                    <input type="hidden" name="jenis_minuman" value="">
                    <input type="hidden" name="tingkat_gula" value="">

                    <?php if($is_spicy_cat || (isset($produk->level_sambal) && $produk->level_sambal == 'Ya')): ?>
                    <!-- 1. Level Sambal (Kepedasan) -->
                    <div class="col-12 mb-3">
                        <label class="fw-bold mb-2 text-dark"><i class="bi bi-fire text-danger me-1"></i> Level Sambal (Kepedasan) <span class="text-danger">*</span></label>
                        <div class="row g-2">
                            <div class="col-6 col-md-4">
                                <input type="radio" class="btn-check" name="level_sambal" id="lvl0" value="0" checked required <?= (isset($produk->status_menu) && $produk->status_menu == 'kosong') ? 'disabled' : ''; ?>>
                                <label class="btn btn-outline-danger w-100 rounded-3 text-start p-2 shadow-none" for="lvl0">
                                    <span class="d-block fw-bold">🌱 Level 0</span>
                                    <small class="text-muted" style="font-size:0.75rem;">Tidak Pedas</small>
                                </label>
                            </div>
                            <div class="col-6 col-md-4">
                                <input type="radio" class="btn-check" name="level_sambal" id="lvl1" value="1" <?= (isset($produk->status_menu) && $produk->status_menu == 'kosong') ? 'disabled' : ''; ?>>
                                <label class="btn btn-outline-danger w-100 rounded-3 text-start p-2 shadow-none" for="lvl1">
                                    <span class="d-block fw-bold">🌶️ Level 1</span>
                                    <small class="text-muted" style="font-size:0.75rem;">Pedas Sedikit</small>
                                </label>
                            </div>
                            <div class="col-6 col-md-4">
                                <input type="radio" class="btn-check" name="level_sambal" id="lvl2" value="2" <?= (isset($produk->status_menu) && $produk->status_menu == 'kosong') ? 'disabled' : ''; ?>>
                                <label class="btn btn-outline-danger w-100 rounded-3 text-start p-2 shadow-none" for="lvl2">
                                    <span class="d-block fw-bold">🌶️🌶️ Level 2</span>
                                    <small class="text-muted" style="font-size:0.75rem;">Sedang</small>
                                </label>
                            </div>
                            <div class="col-6 col-md-4">
                                <input type="radio" class="btn-check" name="level_sambal" id="lvl3" value="3" <?= (isset($produk->status_menu) && $produk->status_menu == 'kosong') ? 'disabled' : ''; ?>>
                                <label class="btn btn-outline-danger w-100 rounded-3 text-start p-2 shadow-none" for="lvl3">
                                    <span class="d-block fw-bold">🌶️🌶️🌶️ Level 3</span>
                                    <small class="text-muted" style="font-size:0.75rem;">Pedas Mantap</small>
                                </label>
                            </div>
                            <div class="col-6 col-md-4">
                                <input type="radio" class="btn-check" name="level_sambal" id="lvl4" value="4" <?= (isset($produk->status_menu) && $produk->status_menu == 'kosong') ? 'disabled' : ''; ?>>
                                <label class="btn btn-outline-danger w-100 rounded-3 text-start p-2 shadow-none" for="lvl4">
                                    <span class="d-block fw-bold">🌶️🌶️🌶️🌶️ Level 4</span>
                                    <small class="text-muted" style="font-size:0.75rem;">Extra Pedas</small>
                                </label>
                            </div>
                            <div class="col-6 col-md-4">
                                <input type="radio" class="btn-check" name="level_sambal" id="lvl5" value="5" <?= (isset($produk->status_menu) && $produk->status_menu == 'kosong') ? 'disabled' : ''; ?>>
                                <label class="btn btn-outline-danger w-100 rounded-3 text-start p-2 shadow-none" for="lvl5">
                                    <span class="d-block fw-bold">🌶️🌶️🌶️🌶️🌶️ Level 5</span>
                                    <small class="text-muted" style="font-size:0.75rem;">Super Pedas</small>
                                </label>
                            </div>
                        </div>
                    </div>
                    <?php else: ?>
                        <input type="hidden" name="level_sambal" value="">
                    <?php endif; ?>

                    <!-- 2. Pilihan Jenis Nasi -->
                    <?php 
                    $p_name = $produk->nama_produk;
                    $is_fixed_daun_jeruk = (stripos($p_name, 'Nasi Daun Jeruk') !== false);
                    $is_fixed_uduk = (stripos($p_name, 'Nasi Uduk') !== false);
                    $is_fixed_mie = (stripos($p_name, 'Mie') !== false);
                    ?>

                    <?php if($is_fixed_daun_jeruk): ?>
                    <div class="col-12 mb-3">
                        <label class="fw-bold mb-2 text-dark"><i class="bi bi-disc text-primary me-1"></i> Pilihan Jenis Nasi <span class="badge bg-secondary-custom text-dark ms-1">Paket Khusus</span></label>
                        <div class="row g-2">
                            <div class="col-12">
                                <input type="radio" class="btn-check" name="jenis_nasi" id="nasi_daun_jeruk_fixed" value="Nasi Daun Jeruk" data-price="0" checked required>
                                <label class="btn btn-outline-primary w-100 rounded-3 text-center p-2 shadow-none active" for="nasi_daun_jeruk_fixed">
                                    <span class="d-block fw-bold">🍃 Nasi Daun Jeruk</span>
                                    <small class="text-muted" style="font-size:0.75rem;">(Sudah Termasuk dalam Paket Menu)</small>
                                </label>
                            </div>
                        </div>
                    </div>
                    <?php elseif($is_fixed_uduk): ?>
                    <div class="col-12 mb-3">
                        <label class="fw-bold mb-2 text-dark"><i class="bi bi-disc text-primary me-1"></i> Pilihan Jenis Nasi <span class="badge bg-secondary-custom text-dark ms-1">Paket Khusus</span></label>
                        <div class="row g-2">
                            <div class="col-12">
                                <input type="radio" class="btn-check" name="jenis_nasi" id="nasi_uduk_fixed" value="Nasi Uduk" data-price="0" checked required>
                                <label class="btn btn-outline-primary w-100 rounded-3 text-center p-2 shadow-none active" for="nasi_uduk_fixed">
                                    <span class="d-block fw-bold">🍛 Nasi Uduk</span>
                                    <small class="text-muted" style="font-size:0.75rem;">(Sudah Termasuk dalam Paket Menu)</small>
                                </label>
                            </div>
                        </div>
                    </div>
                    <?php elseif($is_fixed_mie): ?>
                        <input type="hidden" name="jenis_nasi" value="Mie Goreng">
                    <?php elseif($is_spicy_cat): ?>
                    <div class="col-12 mb-3">
                        <label class="fw-bold mb-2 text-dark"><i class="bi bi-disc text-primary me-1"></i> Pilihan Jenis Nasi <span class="text-danger">*</span></label>
                        <div class="row g-2">
                            <div class="col-4">
                                <input type="radio" class="btn-check" name="jenis_nasi" id="nasi_putih" value="Nasi Putih" data-price="0" checked required <?= (isset($produk->status_menu) && $produk->status_menu == 'kosong') ? 'disabled' : ''; ?>>
                                <label class="btn btn-outline-primary w-100 rounded-3 text-center p-2 shadow-none" for="nasi_putih">
                                    <span class="d-block fw-bold">🍚 Nasi Putih</span>
                                    <small class="text-muted" style="font-size:0.75rem;">+Rp0</small>
                                </label>
                            </div>
                            <div class="col-4">
                                <input type="radio" class="btn-check" name="jenis_nasi" id="nasi_uduk" value="Nasi Uduk" data-price="3000" <?= (isset($produk->status_menu) && $produk->status_menu == 'kosong') ? 'disabled' : ''; ?>>
                                <label class="btn btn-outline-primary w-100 rounded-3 text-center p-2 shadow-none" for="nasi_uduk">
                                    <span class="d-block fw-bold">🍛 Nasi Uduk</span>
                                    <small class="text-success fw-semibold" style="font-size:0.75rem;">+Rp3.000</small>
                                </label>
                            </div>
                            <div class="col-4">
                                <input type="radio" class="btn-check" name="jenis_nasi" id="nasi_daun_jeruk" value="Nasi Daun Jeruk" data-price="5000" <?= (isset($produk->status_menu) && $produk->status_menu == 'kosong') ? 'disabled' : ''; ?>>
                                <label class="btn btn-outline-primary w-100 rounded-3 text-center p-2 shadow-none" for="nasi_daun_jeruk">
                                    <span class="d-block fw-bold">🍃 Nasi Daun Jeruk</span>
                                    <small class="text-success fw-semibold" style="font-size:0.75rem;">+Rp5.000</small>
                                </label>
                            </div>
                        </div>
                    </div>
                    <?php else: ?>
                        <input type="hidden" name="jenis_nasi" value="">
                    <?php endif; ?>

                    <!-- 3. Pilihan Bagian Menu (Ayam / Ikan) -->
                    <?php if($is_spicy_cat): 
                        $is_ayam = ($cat_id == 1 || strpos($cat_name, 'ayam') !== false);
                        $is_ikan = ($cat_id == 2 || strpos($cat_name, 'ikan') !== false);
                    ?>
                    <div class="col-12 mb-3">
                        <label class="fw-bold mb-2 text-dark">
                            <i class="bi bi-pie-chart-fill text-warning me-1"></i> 
                            Pilihan Bagian <?= $is_ayam ? 'Ayam' : 'Ikan' ?> <span class="text-danger">*</span>
                        </label>
                        <div class="row g-2">
                            <?php if($is_ayam): ?>
                                <div class="col-3">
                                    <input type="radio" class="btn-check" name="bagian_menu" id="bg_sayap" value="Sayap" data-price="0" checked required <?= (isset($produk->status_menu) && $produk->status_menu == 'kosong') ? 'disabled' : ''; ?>>
                                    <label class="btn btn-outline-warning text-dark w-100 rounded-3 text-center p-2 shadow-none" for="bg_sayap">
                                        <span class="d-block fw-bold">Sayap</span>
                                        <small class="text-muted" style="font-size:0.75rem;">+Rp0</small>
                                    </label>
                                </div>
                                <div class="col-3">
                                    <input type="radio" class="btn-check" name="bagian_menu" id="bg_paha_bawah" value="Paha Bawah" data-price="0" <?= (isset($produk->status_menu) && $produk->status_menu == 'kosong') ? 'disabled' : ''; ?>>
                                    <label class="btn btn-outline-warning text-dark w-100 rounded-3 text-center p-2 shadow-none" for="bg_paha_bawah">
                                        <span class="d-block fw-bold">Paha Bawah</span>
                                        <small class="text-muted" style="font-size:0.75rem;">+Rp0</small>
                                    </label>
                                </div>
                                <div class="col-3">
                                    <input type="radio" class="btn-check" name="bagian_menu" id="bg_paha_atas" value="Paha Atas" data-price="2000" <?= (isset($produk->status_menu) && $produk->status_menu == 'kosong') ? 'disabled' : ''; ?>>
                                    <label class="btn btn-outline-warning text-dark w-100 rounded-3 text-center p-2 shadow-none" for="bg_paha_atas">
                                        <span class="d-block fw-bold">Paha Atas</span>
                                        <small class="text-success fw-semibold" style="font-size:0.75rem;">+Rp2.000</small>
                                    </label>
                                </div>
                                <div class="col-3">
                                    <input type="radio" class="btn-check" name="bagian_menu" id="bg_dada" value="Dada" data-price="2000" <?= (isset($produk->status_menu) && $produk->status_menu == 'kosong') ? 'disabled' : ''; ?>>
                                    <label class="btn btn-outline-warning text-dark w-100 rounded-3 text-center p-2 shadow-none" for="bg_dada">
                                        <span class="d-block fw-bold">Dada</span>
                                        <small class="text-success fw-semibold" style="font-size:0.75rem;">+Rp2.000</small>
                                    </label>
                                </div>

                            <?php elseif($is_ikan): ?>
                                <div class="col-4">
                                    <input type="radio" class="btn-check" name="bagian_menu" id="bg_lele" value="Lele" data-price="0" checked required <?= (isset($produk->status_menu) && $produk->status_menu == 'kosong') ? 'disabled' : ''; ?>>
                                    <label class="btn btn-outline-warning text-dark w-100 rounded-3 text-center p-2 shadow-none" for="bg_lele">
                                        <span class="d-block fw-bold">Lele</span>
                                        <small class="text-muted" style="font-size:0.75rem;">+Rp0</small>
                                    </label>
                                </div>
                                <div class="col-4">
                                    <input type="radio" class="btn-check" name="bagian_menu" id="bg_nila" value="Nila" data-price="3000" <?= (isset($produk->status_menu) && $produk->status_menu == 'kosong') ? 'disabled' : ''; ?>>
                                    <label class="btn btn-outline-warning text-dark w-100 rounded-3 text-center p-2 shadow-none" for="bg_nila">
                                        <span class="d-block fw-bold">Nila</span>
                                        <small class="text-success fw-semibold" style="font-size:0.75rem;">+Rp3.000</small>
                                    </label>
                                </div>
                                <div class="col-4">
                                    <input type="radio" class="btn-check" name="bagian_menu" id="bg_mujair" value="Mujair" data-price="4000" <?= (isset($produk->status_menu) && $produk->status_menu == 'kosong') ? 'disabled' : ''; ?>>
                                    <label class="btn btn-outline-warning text-dark w-100 rounded-3 text-center p-2 shadow-none" for="bg_mujair">
                                        <span class="d-block fw-bold">Mujair</span>
                                        <small class="text-success fw-semibold" style="font-size:0.75rem;">+Rp4.000</small>
                                    </label>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                    <?php else: ?>
                        <input type="hidden" name="bagian_menu" value="">
                    <?php endif; ?>

                    <!-- 4. Topping Tambahan -->
                    <?php if(isset($produk->topping) && ($produk->topping == 'Ya' || strtolower($produk->topping) == 'aktif')): ?>
                    <div class="col-12 mb-3">
                        <label class="fw-bold mb-2 text-dark"><i class="bi bi-plus-circle-fill text-muted me-1"></i> Pilih Topping Tambahan</label>
                        <select class="form-select border-2" name="id_topping" id="id_topping" <?= (isset($produk->status_menu) && $produk->status_menu == 'kosong') ? 'disabled' : ''; ?>>
                            <option value="" data-price="0">-- Tanpa Topping --</option>
                            <?php if(!empty($topping)): foreach($topping as $t): ?>
                                <?php if(!isset($t->status) || strtolower($t->status) == 'aktif' || $t->status == 1): ?>
                                    <option value="<?= $t->id_topping; ?>" data-price="<?= $t->harga_topping; ?>"><?= htmlspecialchars($t->nama_topping); ?> (+Rp <?= number_format($t->harga_topping, 0, ',', '.'); ?>)</option>
                                <?php else: ?>
                                    <option value="" disabled class="bg-light text-muted"><?= htmlspecialchars($t->nama_topping); ?> (Nonaktif)</option>
                                <?php endif; ?>
                            <?php endforeach; endif; ?>
                        </select>
                    </div>
                    <?php else: ?>
                    <div class="col-12 mb-3">
                        <label class="fw-bold mb-2 text-muted"><i class="bi bi-plus-circle text-muted me-1"></i> Pilih Topping Tambahan</label>
                        <select class="form-select border-2 bg-light text-muted" disabled style="cursor: not-allowed;">
                            <option value="">Opsi Topping Nonaktif</option>
                        </select>
                        <input type="hidden" name="id_topping" value="">
                    </div>
                    <?php endif; ?>
                    <?php endif; ?>
                </div>

                <!-- 5. Jumlah Pesanan -->
                <div class="row align-items-center mb-4">
                    <div class="col-md-4">
                        <label class="fw-bold mb-2">Jumlah Pesanan</label>
                        <div class="input-group">
                            <button class="btn btn-outline-secondary" type="button" onclick="updateQty('<?= $produk->id_produk; ?>', -1)" <?= (isset($produk->status_menu) && $produk->status_menu == 'kosong') ? 'disabled' : ''; ?>>-</button>
                            <input type="number" class="form-control text-center border-secondary-subtotal" name="qty" id="qty_<?= $produk->id_produk; ?>" value="1" min="1" readonly>
                            <button class="btn btn-outline-secondary" type="button" onclick="updateQty('<?= $produk->id_produk; ?>', 1)" <?= (isset($produk->status_menu) && $produk->status_menu == 'kosong') ? 'disabled' : ''; ?>>+</button>
                        </div>
                    </div>
                </div>

                <?php if((isset($produk->stok) && (int)$produk->stok <= 0) || (isset($produk->status_menu) && in_array(strtolower($produk->status_menu), ['kosong', 'habis']))): ?>
                    <button type="button" class="btn btn-secondary btn-lg px-5 border-0 text-white" disabled style="background-color: #6c757d; cursor: not-allowed;">
                        <i class="bi bi-cart-x me-2"></i> Stok Habis
                    </button>
                <?php else: ?>
                    <button type="submit" class="btn btn-primary-custom btn-lg px-5 shadow-sm rounded-3 py-2"><i class="bi bi-cart-plus me-2"></i> Tambah ke Keranjang</button>
                <?php endif; ?>
            </form>
        </div>
    </div>
    
    <!-- Rating Customer Section -->
    <div class="row mt-5">
        <div class="col-12">
            <h3 class="fw-bold mb-4" style="color:#4E342E;">Rating Customer</h3>
        </div>
        
        <div class="col-md-4 mb-4">
            <div class="card border-0 shadow-sm rounded-4 p-4 text-center h-100">
                <h1 class="display-3 fw-bold text-dark mb-0"><?= $avg; ?></h1>
                <div class="text-warning fs-4 mb-2">
                    <?php for($i=1; $i<=5; $i++): ?>
                        <?php if($i <= $avg): ?>
                            <i class="bi bi-star-fill"></i>
                        <?php elseif($i - 0.5 <= $avg): ?>
                            <i class="bi bi-star-half"></i>
                        <?php else: ?>
                            <i class="bi bi-star"></i>
                        <?php endif; ?>
                    <?php endfor; ?>
                </div>
                <p class="text-muted mb-4"><?= $total_reviews; ?> Review</p>
                
                <?php 
                $rating_counts = isset($rating_stats['rating_counts']) ? $rating_stats['rating_counts'] : [5=>0, 4=>0, 3=>0, 2=>0, 1=>0];
                for($r=5; $r>=1; $r--): 
                    $pct = $total_reviews > 0 ? round(($rating_counts[$r] / $total_reviews) * 100) : 0;
                ?>
                <div class="d-flex align-items-center mb-2">
                    <div class="text-warning small me-2" style="width: 45px;"><i class="bi bi-star-fill"></i> <?= $r; ?></div>
                    <div class="progress flex-grow-1" style="height: 8px;">
                        <div class="progress-bar" role="progressbar" style="width: <?= $pct; ?>%; background-color: #F48FB1;" aria-valuenow="<?= $pct; ?>" aria-valuemin="0" aria-valuemax="100"></div>
                    </div>
                    <div class="text-muted small ms-2" style="width: 35px;"><?= $pct; ?>%</div>
                </div>
                <?php endfor; ?>
            </div>
        </div>
        
        <div class="col-md-8">
            <div class="card border-0 shadow-sm rounded-4 p-4 h-100">
                
                <!-- Filter Rating Bintang -->
                <div class="d-flex flex-wrap gap-2 mb-4 pb-3 border-bottom" id="ratingFilterContainer">
                    <button class="btn btn-sm btn-primary-custom rounded-pill px-3 filter-star-btn active" data-star="semua">Semua Review</button>
                    <button class="btn btn-sm btn-outline-warning rounded-pill px-3 filter-star-btn" data-star="5">⭐ 5 Bintang</button>
                    <button class="btn btn-sm btn-outline-warning rounded-pill px-3 filter-star-btn" data-star="4">⭐ 4 Bintang</button>
                    <button class="btn btn-sm btn-outline-warning rounded-pill px-3 filter-star-btn" data-star="3">⭐ 3 Bintang</button>
                    <button class="btn btn-sm btn-outline-warning rounded-pill px-3 filter-star-btn" data-star="2">⭐ 2 Bintang</button>
                    <button class="btn btn-sm btn-outline-warning rounded-pill px-3 filter-star-btn" data-star="1">⭐ 1 Bintang</button>
                </div>

                <div class="review-list" id="reviewContainerList" style="max-height: 550px; overflow-y: auto;">
                    <?php if(!empty($reviews)): ?>
                        <?php foreach($reviews as $r): ?>
                        <div class="border-bottom pb-3 mb-3" data-aos="fade-up">
                            <div class="d-flex align-items-center mb-2">
                                <img src="<?= !empty($r->foto) ? base_url('assets/img/profil/' . $r->foto) : 'https://ui-avatars.com/api/?name=' . urlencode($r->nama_customer ?: 'User'); ?>" class="rounded-circle me-3 border" width="48" height="48" style="object-fit: cover;">
                                <div>
                                    <h6 class="fw-bold mb-0 text-dark"><?= htmlspecialchars($r->nama_customer ?: 'Pelanggan Maseko'); ?></h6>
                                    <div class="text-warning small">
                                        <?php for($i=1; $i<=5; $i++): ?>
                                            <i class="bi bi-star<?= ($i <= $r->rating) ? '-fill' : ''; ?>"></i>
                                        <?php endfor; ?>
                                        <span class="text-muted ms-2" style="font-size:0.75rem;"><?= date('d M Y', strtotime($r->created_at)); ?></span>
                                    </div>
                                </div>
                            </div>
                            <?php if(!empty($r->review)): ?>
                                <p class="text-dark mb-2 small lh-base">"<?= htmlspecialchars($r->review); ?>"</p>
                            <?php endif; ?>

                            <?php if(!empty($r->gambar)): ?>
                                <div class="mb-2">
                                    <a href="<?= base_url('assets/images/reviews/' . $r->gambar); ?>" target="_blank">
                                        <img src="<?= base_url('assets/images/reviews/' . $r->gambar); ?>" class="rounded-3 border" width="80" height="80" style="object-fit:cover;">
                                    </a>
                                </div>
                            <?php endif; ?>

                            <?php if(!empty($r->balasan_admin)): ?>
                                <div class="bg-pastel-pink bg-opacity-25 border-start border-4 border-primary p-3 rounded-3 mt-2">
                                    <strong class="text-primary-custom d-block small mb-1"><i class="bi bi-reply-fill me-1"></i> Balasan Admin Maseko:</strong>
                                    <span class="text-dark small mb-0 d-block"><?= htmlspecialchars($r->balasan_admin); ?></span>
                                    <small class="text-muted" style="font-size:0.7rem;"><?= date('d M Y H:i', strtotime($r->tgl_balasan ?: $r->created_at)); ?></small>
                                </div>
                            <?php endif; ?>
                        </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <div class="text-center py-5">
                            <i class="bi bi-chat-square-dots text-muted fs-1 mb-3 d-block opacity-50"></i>
                            <p class="text-muted mb-0">Belum ada review untuk menu ini.</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
    <?php else: ?>
        <div class="alert alert-danger text-center p-4 fs-5 rounded-3 border-0 bg-danger bg-opacity-10 text-danger"><i class="bi bi-exclamation-circle-fill me-2"></i> Produk tidak ditemukan!</div>
    <?php endif; ?>
</div>

<script>
function updateQty(id, val) {
    var input = document.getElementById('qty_' + id);
    var currentVal = parseInt(input.value);
    var newVal = currentVal + val;
    if (newVal >= 1) {
        input.value = newVal;
        calculateLivePrice();
    }
}

function calculateLivePrice() {
    var basePrice = parseInt("<?= isset($produk->harga) ? $produk->harga : 0; ?>") || 0;
    
    var nasiEl = document.querySelector('input[name="jenis_nasi"]:checked');
    var nasiPrice = nasiEl ? (parseInt(nasiEl.getAttribute('data-price')) || 0) : 0;

    var bagianEl = document.querySelector('input[name="bagian_menu"]:checked');
    var bagianPrice = bagianEl ? (parseInt(bagianEl.getAttribute('data-price')) || 0) : 0;

    var gulaEl = document.querySelector('input[name="tingkat_gula"]:checked');
    var gulaPrice = gulaEl ? (parseInt(gulaEl.getAttribute('data-price')) || 0) : 0;

    var toppingEl = document.querySelector('select[name="id_topping"]');
    var toppingPrice = 0;
    if (toppingEl && toppingEl.selectedIndex >= 0) {
        var opt = toppingEl.options[toppingEl.selectedIndex];
        if (opt) {
            toppingPrice = parseInt(opt.getAttribute('data-price')) || 0;
        }
    }

    var qtyInput = document.getElementById('qty_<?= isset($produk->id_produk) ? $produk->id_produk : 0; ?>');
    var qty = qtyInput ? (parseInt(qtyInput.value) || 1) : 1;

    var unitPrice = basePrice + nasiPrice + bagianPrice + gulaPrice + toppingPrice;
    var totalPrice = unitPrice * qty;

    var priceDisplay = document.getElementById('display_product_price');
    if (priceDisplay) {
        priceDisplay.textContent = 'Rp ' + new Intl.NumberFormat('id-ID').format(totalPrice);
    }
}

document.addEventListener('DOMContentLoaded', function() {
    calculateLivePrice();
    
    var form = document.getElementById('form_detail_produk');
    if (form) {
        form.addEventListener('change', function(e) {
            calculateLivePrice();
        });
    }

    // Filter Review Bintang via AJAX
    document.querySelectorAll('.filter-star-btn').forEach(btn => {
        btn.addEventListener('click', function(e) {
            e.preventDefault();
            document.querySelectorAll('.filter-star-btn').forEach(b => {
                b.classList.remove('active', 'btn-primary-custom');
                b.classList.add('btn-outline-warning');
            });
            this.classList.add('active', 'btn-primary-custom');
            this.classList.remove('btn-outline-warning');

            const star = this.getAttribute('data-star');
            const productId = '<?= isset($produk->id_produk) ? $produk->id_produk : 0; ?>';
            const container = document.getElementById('reviewContainerList');

            container.innerHTML = '<div class="text-center py-4"><span class="spinner-border spinner-border-sm me-2"></span> Memuat review...</div>';

            fetch('<?= base_url("review/filter_ajax"); ?>', {
                method: 'POST',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                body: `product_id=${productId}&rating_star=${star}`
            })
            .then(res => res.json())
            .then(res => {
                if (res.status === 'success' && res.reviews.length > 0) {
                    let html = '';
                    res.reviews.forEach(r => {
                        let starsHtml = '';
                        for (let i = 1; i <= 5; i++) {
                            starsHtml += `<i class="bi bi-star${i <= r.rating ? '-fill' : ''}"></i>`;
                        }

                        let gambarHtml = r.gambar ? `<div class="mb-2"><a href="${r.gambar}" target="_blank"><img src="${r.gambar}" class="rounded-3 border" width="80" height="80" style="object-fit:cover;"></a></div>` : '';
                        
                        let adminReplyHtml = r.balasan_admin ? `
                            <div class="bg-pastel-pink bg-opacity-25 border-start border-4 border-primary p-3 rounded-3 mt-2">
                                <strong class="text-primary-custom d-block small mb-1"><i class="bi bi-reply-fill me-1"></i> Balasan Admin Maseko:</strong>
                                <span class="text-dark small mb-0 d-block">${r.balasan_admin}</span>
                                <small class="text-muted" style="font-size:0.7rem;">${r.tgl_balasan || r.tgl_review}</small>
                            </div>` : '';

                        html += `
                        <div class="border-bottom pb-3 mb-3">
                            <div class="d-flex align-items-center mb-2">
                                <img src="${r.foto_customer}" class="rounded-circle me-3 border" width="48" height="48" style="object-fit: cover;">
                                <div>
                                    <h6 class="fw-bold mb-0 text-dark">${r.nama_customer}</h6>
                                    <div class="text-warning small">
                                        ${starsHtml}
                                        <span class="text-muted ms-2" style="font-size:0.75rem;">${r.tgl_review}</span>
                                    </div>
                                </div>
                            </div>
                            <p class="text-dark mb-2 small lh-base">"${r.review}"</p>
                            ${gambarHtml}
                            ${adminReplyHtml}
                        </div>`;
                    });
                    container.innerHTML = html;
                } else {
                    container.innerHTML = `
                    <div class="text-center py-5">
                        <i class="bi bi-chat-square-dots text-muted fs-1 mb-3 d-block opacity-50"></i>
                        <p class="text-muted mb-0">Belum ada review untuk rating ini.</p>
                    </div>`;
                }
            })
            .catch(err => {
                container.innerHTML = '<div class="alert alert-danger text-center">Gagal memuat review.</div>';
            });
        });
    });
});
</script>
