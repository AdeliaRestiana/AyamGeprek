<style>
.cart-card {
    border-radius: 18px;
    box-shadow: 0 4px 12px rgba(0,0,0,0.05);
    border: none;
    transition: all 0.3s ease;
    animation: fadeInUp 0.5s ease;
}
.cart-card:hover {
    box-shadow: 0 6px 16px rgba(0,0,0,0.1);
}
@keyframes fadeInUp {
    from { opacity: 0; transform: translateY(20px); }
    to { opacity: 1; transform: translateY(0); }
}
.fade-out {
    animation: fadeOut 0.4s ease forwards;
}
@keyframes fadeOut {
    from { opacity: 1; transform: scale(1); }
    to { opacity: 0; transform: scale(0.9); }
}
.form-check-input-custom {
    width: 1.5em;
    height: 1.5em;
    cursor: pointer;
    transition: transform 0.2s;
}
.form-check-input-custom:checked {
    transform: scale(1.1);
}
.qty-btn {
    border-radius: 50%;
    width: 32px;
    height: 32px;
    padding: 0;
    display: flex;
    align-items: center;
    justify-content: center;
    transition: transform 0.1s;
}
.qty-btn:active {
    transform: scale(0.9);
}
.qty-input {
    width: 50px;
    text-align: center;
    border: none;
    background: transparent;
    font-weight: bold;
}
</style>

<div class="container py-5">
    <h3 class="text-primary-custom fw-bold mb-4">Keranjang Belanja</h3>
    <form action="<?= base_url('keranjang/process_checkout'); ?>" method="POST" id="checkout-form">
    <div class="row">
        <div class="col-md-8">
            
            <?php if(!empty($keranjang)): ?>
                <div class="d-flex justify-content-between align-items-center mb-3 px-2" id="cart-header-actions">
                    <div class="form-check">
                        <input class="form-check-input form-check-input-custom" type="checkbox" id="select-all" checked>
                        <label class="form-check-label fw-bold ms-2" for="select-all">
                            Pilih Semua
                        </label>
                    </div>
                    <button type="button" class="btn btn-outline-danger btn-sm" id="btn-delete-selected" style="display:none;">
                        <i class="bi bi-trash"></i> Hapus Terpilih
                    </button>
                </div>

                <div id="cart-items-container">
                <?php $grand_total = 0; foreach($keranjang as $item): 
                    $h_nasi = (int)($item->harga_jenis_nasi ?? 0);
                    $h_bagian = (int)($item->harga_bagian_menu ?? 0);
                    $h_topping = (int)($item->harga_topping ?? 0);
                    $h_minuman = (int)($item->harga_tambahan_minuman ?? 0);
                    $harga_item = $item->harga + $h_nasi + $h_bagian + $h_topping + $h_minuman;
                    $subtotal = $harga_item * $item->qty;
                    $grand_total += $subtotal;
                ?>
                <div class="card cart-card item-card p-3 mb-3" id="cart-item-<?= $item->id_keranjang; ?>">
                    <div class="d-flex align-items-center">
                        <div class="form-check me-3">
                            <input class="form-check-input form-check-input-custom item-checkbox" type="checkbox" name="selected_items[]" value="<?= $item->id_keranjang; ?>" checked>
                        </div>
                        <img src="<?= base_url('assets/images/'.($item->gambar ?: 'default.jpg')); ?>" width="80" class="rounded" style="object-fit: cover;">
                        
                        <div class="ms-3 flex-grow-1">
                            <h5 class="fw-bold mb-1"><?= $item->nama_produk; ?></h5>
                            <small class="text-muted d-block mb-1">Harga Dasar : Rp <?= number_format($item->harga, 0, ',', '.'); ?></small>
                            
                            <?php if($item->level_sambal !== null && $item->level_sambal !== ''): ?>
                                <?php if(is_numeric($item->level_sambal)): ?>
                                    <small class="text-danger fw-semibold d-block"><i class="bi bi-fire me-1"></i>Level Sambal : Level <?= $item->level_sambal; ?></small>
                                <?php else: ?>
                                    <small class="text-danger fw-semibold d-block"><i class="bi bi-fire me-1"></i>Kepedasan : <?= $item->level_sambal; ?></small>
                                <?php endif; ?>
                            <?php endif; ?>
                            <?php if(!empty($item->jenis_nasi)): ?>
                                <small class="text-primary fw-semibold d-block"><i class="bi bi-disc me-1"></i><?= $item->jenis_nasi; ?> : Rp <?= number_format($h_nasi, 0, ',', '.'); ?></small>
                            <?php endif; ?>
                            <?php if(!empty($item->bagian_menu)): ?>
                                <small class="text-dark fw-semibold d-block"><i class="bi bi-pie-chart-fill text-warning me-1"></i><?= $item->bagian_menu; ?> : Rp <?= number_format($h_bagian, 0, ',', '.'); ?></small>
                            <?php endif; ?>
                            <?php if(!empty($item->jenis_minuman)): ?>
                                <small class="text-info fw-semibold d-block"><i class="bi bi-snow me-1"></i>Suhu : <?= $item->jenis_minuman; ?></small>
                            <?php endif; ?>
                            <?php if(!empty($item->tingkat_gula)): ?>
                                <small class="text-warning fw-semibold d-block"><i class="bi bi-droplet-fill me-1"></i>Gula : <?= $item->tingkat_gula; ?> <?= $h_minuman > 0 ? '(+Rp '.number_format($h_minuman, 0, ',', '.').')' : ''; ?></small>
                            <?php endif; ?>
                            <?php if(!empty($item->nama_topping)): ?>
                                <small class="text-muted fw-semibold d-block"><i class="bi bi-plus-circle me-1"></i>Topping <?= $item->nama_topping; ?> : Rp <?= number_format($h_topping, 0, ',', '.'); ?></small>
                            <?php endif; ?>
                            
                            <h6 class="fw-bold text-primary-custom mb-0 mt-2 subtotal-text" id="subtotal-<?= $item->id_keranjang; ?>" data-harga="<?= $harga_item; ?>">Subtotal : Rp <?= number_format($subtotal, 0, ',', '.'); ?></h6>
                        </div>

                        <div class="d-flex flex-column align-items-end justify-content-between" style="min-height: 80px;">
                            <button type="button" class="btn btn-sm text-danger btn-delete-item" data-id="<?= $item->id_keranjang; ?>">
                                <i class="bi bi-trash fs-5"></i>
                            </button>
                            
                            <div class="d-flex align-items-center border rounded-pill px-2 py-1 mt-2">
                                <button type="button" class="btn btn-sm text-muted qty-btn btn-minus" data-id="<?= $item->id_keranjang; ?>"><i class="bi bi-dash"></i></button>
                                <input type="number" class="qty-input" id="qty-<?= $item->id_keranjang; ?>" value="<?= $item->qty; ?>" readonly>
                                <button type="button" class="btn btn-sm text-muted qty-btn btn-plus" data-id="<?= $item->id_keranjang; ?>"><i class="bi bi-plus"></i></button>
                            </div>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
                </div>

                <div id="empty-cart-state" class="card card-custom p-5 text-center" style="display:none;">
                    <i class="bi bi-cart-x text-muted" style="font-size: 5rem; margin-bottom: 15px; display: block;"></i>
                    <h5 class="fw-bold text-muted mb-3">Keranjang Anda masih kosong</h5>
                    <a href="<?= base_url('home'); ?>" class="btn btn-primary-custom px-4">Mulai Belanja</a>
                </div>
            <?php else: ?>
                <div class="card card-custom p-5 text-center">
                    <i class="bi bi-cart-x text-muted" style="font-size: 5rem; margin-bottom: 15px; display: block;"></i>
                    <h5 class="fw-bold text-muted mb-3">Keranjang Anda masih kosong</h5>
                    <a href="<?= base_url('home'); ?>" class="btn btn-primary-custom px-4">Mulai Belanja</a>
                </div>
            <?php endif; ?>
        </div>

        <div class="col-md-4">
            <div class="card cart-card p-4 sticky-top" style="top: 20px;">
                <h5 class="fw-bold mb-3">Ringkasan Belanja</h5>
                <div class="d-flex justify-content-between mb-2">
                    <span class="text-muted">Total Harga</span>
                    <span class="fw-bold" id="summary-total-harga" data-value="<?= $grand_total ?? 0 ?>">Rp <?= isset($grand_total) ? number_format($grand_total, 0, ',', '.') : '0'; ?></span>
                </div>
                <hr>
                <div class="d-flex justify-content-between mb-4">
                    <span class="fw-bold fs-5">Total Tagihan</span>
                    <span class="fw-bold fs-5 text-primary-custom" id="summary-total-tagihan" data-value="<?= $grand_total ?? 0 ?>">Rp <?= isset($grand_total) ? number_format($grand_total, 0, ',', '.') : '0'; ?></span>
                </div>
                <?php if(!empty($keranjang)): ?>
                    <button type="submit" class="btn btn-primary-custom w-100 btn-lg shadow-sm" id="btn-checkout">Lanjut ke Checkout</button>
                <?php else: ?>
                    <button type="button" class="btn btn-secondary w-100 btn-lg" disabled>Lanjut ke Checkout</button>
                <?php endif; ?>
            </div>
        </div>
    </div>
    </form>
</div>

<!-- SweetAlert2 -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const selectAll = document.getElementById('select-all');
    const btnDeleteSelected = document.getElementById('btn-delete-selected');
    const btnCheckout = document.getElementById('btn-checkout');
    const cartHeaderActions = document.getElementById('cart-header-actions');
    const emptyCartState = document.getElementById('empty-cart-state');
    const checkoutForm = document.getElementById('checkout-form');
    
    const Toast = Swal.mixin({
        toast: true,
        position: 'top-end',
        showConfirmButton: false,
        timer: 3000,
        timerProgressBar: true
    });

    function getCheckboxes() {
        return document.querySelectorAll('.item-checkbox');
    }

    function updateCartTotal() {
        let selectedIds = [];
        const checkboxes = getCheckboxes();
        checkboxes.forEach(cb => {
            if(cb.checked) selectedIds.push(cb.value);
        });

        // Update UI state
        if (selectAll) {
            selectAll.checked = selectedIds.length === checkboxes.length && checkboxes.length > 0;
            if (btnDeleteSelected) btnDeleteSelected.style.display = selectedIds.length > 1 ? 'block' : 'none';
        }
        
        let params = new URLSearchParams();
        selectedIds.forEach(id => params.append('selected_ids[]', id));

        // Fetch new total
        fetch('<?= base_url('keranjang/get_cart_total') ?>', {
            method: 'POST',
            headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
            body: params.toString()
        })
        .then(response => response.json())
        .then(res => {
            if(res.status === 'success') {
                animateCountUp("summary-total-harga", res.total_harga);
                animateCountUp("summary-total-tagihan", res.total_harga);
                
                // Update global cart badge if exists
                const badge = document.querySelector('.cart-badge');
                if (badge) badge.innerText = res.total_items;
            }
        })
        .catch(err => console.error(err));
    }

    // Number formatter
    const formatRp = (num) => {
        return 'Rp ' + new Intl.NumberFormat('id-ID').format(num);
    };

    function animateCountUp(elementId, endValue) {
        const obj = document.getElementById(elementId);
        if(!obj) return;
        
        const startValue = parseInt(obj.getAttribute('data-value')) || 0;
        if (startValue === endValue) return;
        
        obj.setAttribute('data-value', endValue);
        
        const duration = 500;
        let startTimestamp = null;
        
        const step = (timestamp) => {
            if (!startTimestamp) startTimestamp = timestamp;
            const progress = Math.min((timestamp - startTimestamp) / duration, 1);
            const currentVal = Math.floor(progress * (endValue - startValue) + startValue);
            
            obj.innerText = formatRp(currentVal);
            
            if (progress < 1) {
                window.requestAnimationFrame(step);
            } else {
                obj.innerText = formatRp(endValue);
            }
        };
        window.requestAnimationFrame(step);
    }

    if (selectAll) {
        selectAll.addEventListener('change', function() {
            getCheckboxes().forEach(cb => {
                cb.checked = this.checked;
            });
            updateCartTotal();
        });
    }

    if (checkoutForm) {
        checkoutForm.addEventListener('submit', function(e) {
            let selectedIds = [];
            getCheckboxes().forEach(cb => {
                if(cb.checked) selectedIds.push(cb.value);
            });
            if (selectedIds.length === 0) {
                e.preventDefault();
                Swal.fire({
                    icon: 'warning',
                    title: 'Peringatan',
                    text: 'Silakan pilih minimal satu menu untuk melanjutkan checkout.'
                });
            }
        });
    }

    // Event delegation for dynamically added/removed items
    document.getElementById('cart-items-container')?.addEventListener('change', function(e) {
        if (e.target.classList.contains('item-checkbox')) {
            updateCartTotal();
        }
    });

    document.getElementById('cart-items-container')?.addEventListener('click', function(e) {
        // Delete single item
        if (e.target.closest('.btn-delete-item')) {
            const btn = e.target.closest('.btn-delete-item');
            const id = btn.getAttribute('data-id');
            const card = document.getElementById('cart-item-' + id);
            
            Swal.fire({
                title: 'Hapus Menu?',
                text: "Apakah Anda yakin ingin menghapus menu ini dari keranjang?",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#dc3545',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Ya, Hapus',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    fetch('<?= base_url('keranjang/delete_item') ?>', {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                        body: 'id_keranjang=' + id
                    })
                    .then(response => response.json())
                    .then(res => {
                        if (res.status === 'success') {
                            Toast.fire({
                                icon: 'success',
                                title: 'Menu berhasil dihapus.'
                            });
                            card.classList.add('fade-out');
                            setTimeout(() => {
                                card.remove();
                                updateCartTotal();
                                checkEmptyCart();
                            }, 400);
                        } else {
                            Toast.fire({
                                icon: 'error',
                                title: 'Gagal menghapus menu.'
                            });
                        }
                    });
                }
            });
        }

        // Plus quantity
        if (e.target.closest('.btn-plus')) {
            const btn = e.target.closest('.btn-plus');
            const id = btn.getAttribute('data-id');
            const input = document.getElementById('qty-' + id);
            let qty = parseInt(input.value) + 1;
            updateQtyAjax(id, qty, input);
        }

        // Minus quantity
        if (e.target.closest('.btn-minus')) {
            const btn = e.target.closest('.btn-minus');
            const id = btn.getAttribute('data-id');
            const input = document.getElementById('qty-' + id);
            let qty = parseInt(input.value) - 1;
            if (qty >= 1) {
                updateQtyAjax(id, qty, input);
            }
        }
    });

    // Delete selected items
    if (btnDeleteSelected) {
        btnDeleteSelected.addEventListener('click', function() {
            let selectedIds = [];
            getCheckboxes().forEach(cb => {
                if(cb.checked) selectedIds.push(cb.value);
            });

            Swal.fire({
                title: 'Hapus Semua?',
                text: "Hapus semua menu yang dipilih?",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#dc3545',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Ya, Hapus',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    let params = new URLSearchParams();
                    selectedIds.forEach(id => params.append('ids[]', id));
                    
                    fetch('<?= base_url('keranjang/delete_selected') ?>', {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                        body: params.toString()
                    })
                    .then(response => response.json())
                    .then(res => {
                        if (res.status === 'success') {
                            Toast.fire({
                                icon: 'success',
                                title: 'Menu berhasil dihapus.'
                            });
                            selectedIds.forEach(id => {
                                const card = document.getElementById('cart-item-' + id);
                                if(card) {
                                    card.classList.add('fade-out');
                                    setTimeout(() => card.remove(), 400);
                                }
                            });
                            setTimeout(() => {
                                updateCartTotal();
                                checkEmptyCart();
                            }, 450);
                        } else {
                            Toast.fire({
                                icon: 'error',
                                title: 'Gagal menghapus menu.'
                            });
                        }
                    });
                }
            });
        });
    }

    function updateQtyAjax(id, qty, inputEl) {
        fetch('<?= base_url('keranjang/update_qty') ?>', {
            method: 'POST',
            headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
            body: 'id_keranjang=' + id + '&qty=' + qty
        })
        .then(response => response.json())
        .then(res => {
            if (res.status === 'success') {
                inputEl.value = qty;
                // Update subtotal visually
                const subtotalEl = document.getElementById('subtotal-' + id);
                const harga = parseInt(subtotalEl.getAttribute('data-harga'));
                subtotalEl.innerText = formatRp(harga * qty);
                
                updateCartTotal(); // recalculate total
            }
        });
    }

    function checkEmptyCart() {
        const remainingItems = getCheckboxes().length;
        if (remainingItems <= 0) {
            if (cartHeaderActions) cartHeaderActions.style.display = 'none';
            if (emptyCartState) emptyCartState.style.display = 'block';
            if (btnCheckout) {
                btnCheckout.disabled = true;
                btnCheckout.className = 'btn btn-secondary w-100 btn-lg';
            }
        }
    }

    // Initial calculation
    updateCartTotal();
});
</script>
