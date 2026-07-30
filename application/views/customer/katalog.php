<style>
/* Hero Section */
.hero-catalog {
    background: linear-gradient(135deg, #FCE4EC 0%, #F8BBD0 100%);
    border-radius: 20px;
    padding: 3rem 2rem;
    position: relative;
    overflow: hidden;
    transition: background 0.5s ease;
}
.hero-bg-anim {
    position: absolute;
    top: 0; left: 0; width: 100%; height: 100%;
    background: url('https://www.transparenttextures.com/patterns/food.png');
    opacity: 0.1;
    animation: zoomBg 20s infinite alternate;
}
@keyframes zoomBg {
    from { transform: scale(1); }
    to { transform: scale(1.1); }
}

/* Category Filter */
.btn-kategori {
    border: 2px solid transparent;
    transition: all 0.3s ease;
    border-radius: 30px !important;
    background-color: white;
    color: #555;
    font-weight: 500;
}
.btn-kategori:hover {
    transform: scale(1.05);
    box-shadow: 0 4px 10px rgba(244, 143, 177, 0.2);
}
.btn-kategori.active {
    background-color: #F48FB1;
    color: white;
    border-color: #F48FB1;
    box-shadow: 0 4px 15px rgba(244, 143, 177, 0.4);
}

/* Search Bar */
.search-wrapper {
    position: relative;
    max-width: 500px;
    margin: 0 auto;
}
.search-wrapper .form-control {
    border-radius: 30px;
    padding-left: 45px;
    padding-right: 20px;
    border: 2px solid #fff;
    box-shadow: 0 5px 15px rgba(0,0,0,0.05);
    transition: all 0.3s ease;
}
.search-wrapper .form-control:focus {
    border-color: #F48FB1;
    box-shadow: 0 5px 20px rgba(244, 143, 177, 0.3);
}
.search-wrapper .bi-search {
    position: absolute;
    left: 18px;
    top: 50%;
    transform: translateY(-50%);
    color: #F48FB1;
    font-size: 1.2rem;
}

/* Product Card */
.catalog-card {
    transition: all 0.3s cubic-bezier(0.25, 0.8, 0.25, 1);
    border: 2px solid transparent !important;
    background: #fff;
}
.catalog-card:hover {
    transform: translateY(-8px);
    box-shadow: 0 15px 30px rgba(244, 143, 177, 0.2) !important;
    border-color: #F8BBD0 !important;
}
.img-wrapper {
    overflow: hidden;
    border-radius: 15px 15px 0 0;
}
.img-wrapper img {
    height: 220px;
    object-fit: cover;
    transition: all 0.4s ease;
}
.catalog-card:hover .img-wrapper img {
    transform: scale(1.08) rotate(1deg);
}
.img-overlay {
    position: absolute;
    top: 0; left: 0; right: 0; bottom: 0;
    background: rgba(244, 143, 177, 0.2);
    opacity: 0;
    transition: 0.3s ease;
}
.catalog-card:hover .img-overlay {
    opacity: 1;
}

/* Hover Buttons */
.btn-favorit {
    background: white;
    border: none;
    width: 40px; height: 40px;
    border-radius: 50%;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    transition: all 0.3s ease;
    display: flex;
    align-items: center;
    justify-content: center;
}
.btn-favorit i {
    color: #ccc;
    font-size: 1.2rem;
    transition: all 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275);
}
.btn-favorit:hover {
    transform: scale(1.1);
}
.btn-favorit.active i {
    color: #F48FB1;
    transform: scale(1.1);
    animation: bounceHeart 0.5s;
}
@keyframes bounceHeart {
    0% { transform: scale(1); }
    50% { transform: scale(1.4); }
    100% { transform: scale(1.1); }
}

.btn-add-cart {
    opacity: 0.8;
    transform: translateY(10px);
    transition: all 0.3s ease;
}
.catalog-card:hover .btn-add-cart {
    opacity: 1;
    transform: translateY(0);
}
.btn-add-cart:active {
    transform: scale(0.95) !important;
}

/* Rating Hover */
.rating-container:hover .rating-star {
    transform: scale(1.2);
    color: #ffc107 !important;
}
.rating-star {
    transition: all 0.2s ease;
    display: inline-block;
}

/* Badge Pulse */
.badge-pulse {
    animation: pulseBadge 2s infinite;
}
@keyframes pulseBadge {
    0% { transform: scale(1); }
    50% { transform: scale(1.05); }
    100% { transform: scale(1); }
}

/* Skeleton Loading */
.skeleton {
    background: linear-gradient(90deg, #f0f0f0 25%, #e0e0e0 50%, #f0f0f0 75%);
    background-size: 200% 100%;
    animation: loading 1.5s infinite;
    border-radius: 10px;
}
@keyframes loading {
    0% { background-position: 200% 0; }
    100% { background-position: -200% 0; }
}
.skeleton-img { height: 220px; border-radius: 15px 15px 0 0; }
.skeleton-title { height: 20px; width: 70%; margin-bottom: 10px; }
.skeleton-price { height: 25px; width: 50%; margin-bottom: 15px; }
.skeleton-btn { height: 40px; width: 100%; border-radius: 20px; }

/* Modal Zoom */
.modal.fade .modal-dialog {
    transform: scale(0.8);
    transition: transform 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275);
}
.modal.show .modal-dialog {
    transform: scale(1);
}

/* Floating Cart */
.floating-cart {
    position: fixed;
    bottom: 30px;
    right: 30px;
    background: #F48FB1;
    color: white;
    border-radius: 50px;
    padding: 12px 25px;
    box-shadow: 0 10px 25px rgba(244, 143, 177, 0.5);
    z-index: 999;
    display: flex;
    align-items: center;
    gap: 15px;
    text-decoration: none;
    transition: all 0.3s ease;
    animation: floatAnim 3s infinite ease-in-out;
}
.floating-cart:hover {
    color: white;
    transform: translateY(-5px) scale(1.05);
    box-shadow: 0 15px 30px rgba(244, 143, 177, 0.6);
}
@keyframes floatAnim {
    0% { transform: translateY(0px); }
    50% { transform: translateY(-10px); }
    100% { transform: translateY(0px); }
}

/* Shake Animation for Cart Icon */
@keyframes shakeCart {
    0% { transform: rotate(0deg); }
    25% { transform: rotate(-15deg); }
    50% { transform: rotate(15deg); }
    75% { transform: rotate(-15deg); }
    100% { transform: rotate(0deg); }
}
.shake-anim {
    animation: shakeCart 0.5s ease;
}
</style>

<div class="container py-4 pb-5">
    <!-- Hero Section -->
    <div class="hero-catalog text-center mb-5 shadow-sm">
        <div class="hero-bg-anim"></div>
        <div class="position-relative" style="z-index: 1;">
            <h2 class="fw-bold text-dark mb-2">🍗 Menu Favorit Ayam Geprek Maseko</h2>
            <p class="text-dark opacity-75 mb-4">"Pilih menu favorit Anda dan nikmati cita rasa terbaik dengan harga terjangkau."</p>
        </div>
    </div>

    <!-- Filter Kategori -->
    <div class="d-flex flex-wrap justify-content-center gap-2 mb-5">
        <button class="btn btn-kategori <?= empty($selected_kategori) ? 'active' : ''; ?>" data-id="">Semua</button>
        <?php if(!empty($kategori)): foreach($kategori as $k): ?>
            <?php $isActive = ($selected_kategori == $k->id_kategori || $selected_kategori == $k->nama_kategori); ?>
            <button class="btn btn-kategori shadow-sm px-3 py-2 <?= $isActive ? 'active' : ''; ?>" data-id="<?= $k->id_kategori ?>" data-nama="<?= htmlspecialchars($k->nama_kategori); ?>">
                <?= $k->icon; ?> <?= htmlspecialchars($k->nama_kategori); ?> <span class="badge bg-light text-dark rounded-pill ms-1"><?= (int)$k->total_produk; ?></span>
            </button>
        <?php endforeach; endif; ?>
    </div>

    <!-- Skeleton Loading Structure (Hidden initially) -->
    <div class="row" id="skeletonContainer" style="display: none;">
        <?php for($i=0; $i<8; $i++): ?>
        <div class="col-lg-3 col-md-4 col-sm-6 mb-4">
            <div class="card h-100 border-0 rounded-4 shadow-sm p-0">
                <div class="skeleton skeleton-img w-100"></div>
                <div class="card-body p-3">
                    <div class="skeleton skeleton-title w-50 mb-2" style="height:12px;"></div>
                    <div class="skeleton skeleton-title w-100"></div>
                    <div class="skeleton skeleton-title w-75 mb-4"></div>
                    <div class="skeleton skeleton-price"></div>
                </div>
                <div class="card-footer bg-white border-0 p-3 pt-0">
                    <div class="skeleton skeleton-btn"></div>
                </div>
            </div>
        </div>
        <?php endfor; ?>
    </div>

    <!-- Product Container -->
    <div class="row" id="productContainer">
        <!-- Rendered by AJAX -->
    </div>
</div>

<!-- Modal Detail Produk -->
<div class="modal fade" id="modalDetail" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0 rounded-4 overflow-hidden shadow-lg">
            <button type="button" class="btn-close position-absolute top-0 end-0 m-3 shadow-none bg-white p-2 rounded-circle" style="z-index:10;" data-bs-dismiss="modal"></button>
            
            <div class="row g-0">
                <div class="col-md-6">
                    <img src="" id="modalImg" class="w-100 h-100" style="object-fit: cover; min-height: 300px;" alt="Product Image">
                </div>
                <div class="col-md-6 d-flex flex-column">
                    <div class="p-4 p-md-5 flex-grow-1">
                        <span class="badge bg-secondary-custom text-dark mb-2 px-3 py-2 rounded-pill" id="modalKategori">Kategori</span>
                        <h3 class="fw-bold text-dark mb-2" id="modalNama">Nama Produk</h3>
                        
                        <div class="d-flex align-items-center mb-3">
                            <div class="text-warning me-2" id="modalRatingStars"></div>
                            <span class="text-muted fw-medium" id="modalRatingText">5.0</span>
                        </div>
                        
                        <div class="mb-4" id="modalPriceContainer">
                            <!-- Injected via JS -->
                        </div>
                        
                        <h6 class="fw-bold mb-2">Deskripsi</h6>
                        <p class="text-muted small lh-lg" id="modalDeskripsi">Deskripsi lengkap produk.</p>
                    </div>
                    
                    <div class="p-4 bg-light mt-auto border-top">
                        <button class="btn btn-primary-custom w-100 rounded-pill py-3 fw-bold shadow btn-add-cart-modal" id="modalBtnAdd">
                            <i class="bi bi-cart-plus me-2 fs-5"></i> Tambah ke Keranjang
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Floating Cart Button -->
<a href="<?= base_url('keranjang') ?>" class="floating-cart" id="floatingCart" style="display: none;">
    <div class="position-relative">
        <i class="bi bi-cart3 fs-3" id="floatingCartIcon"></i>
        <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger shadow" id="floatingCartCount" style="font-size:0.6rem;">0</span>
    </div>
    <div class="d-flex flex-column align-items-start ms-2">
        <small class="fw-bold mb-0" style="font-size:0.7rem; line-height:1;">Total Harga</small>
        <span class="fw-bold fs-6 mb-0" id="floatingCartPrice">Rp 0</span>
    </div>
</a>

<!-- SweetAlert2 -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
let currentKategori = '';
let currentSearch = '';
let searchTimeout = null;

document.addEventListener('DOMContentLoaded', function() {
    // Initial Load
    fetchProduk();

    // Category Click
    document.querySelectorAll('.btn-kategori').forEach(btn => {
        btn.addEventListener('click', function() {
            document.querySelectorAll('.btn-kategori').forEach(b => b.classList.remove('active'));
            this.classList.add('active');
            currentKategori = this.getAttribute('data-id');
            fetchProduk();
        });
    });
});

// Function to reset filter from Empty State
function resetFilter() {
    document.querySelectorAll('.btn-kategori').forEach(b => b.classList.remove('active'));
    document.querySelector('.btn-kategori[data-id=""]').classList.add('active');
    currentKategori = '';
    currentSearch = '';
    fetchProduk();
}

function fetchProduk() {
    const container = document.getElementById('productContainer');
    
    // Smooth Fade Out & Slide Down
    container.style.transition = 'all 0.25s ease';
    container.style.opacity = '0';
    container.style.transform = 'translateY(20px)';
    
    setTimeout(() => {
        const formData = new FormData();
        formData.append('kategori', currentKategori);
        formData.append('search', currentSearch);

        fetch('<?= base_url('katalog/fetch_produk') ?>', {
            method: 'POST',
            body: formData,
            headers: { 'X-Requested-With': 'XMLHttpRequest' }
        })
        .then(res => res.json())
        .then(data => {
            container.innerHTML = data.html;
            
            // Smooth Fade In & Slide Up
            requestAnimationFrame(() => {
                container.style.opacity = '1';
                container.style.transform = 'translateY(0)';
            });
            
            if(typeof AOS !== 'undefined') AOS.refresh();
            bindEvents();
        })
        .catch(err => {
            console.error(err);
            container.innerHTML = '<div class="col-12 text-center text-danger py-4">Gagal memuat produk.</div>';
            container.style.opacity = '1';
            container.style.transform = 'translateY(0)';
        });
    }, 150);
}

function bindEvents() {
    // Favorit Toggle
    document.querySelectorAll('.btn-favorit').forEach(btn => {
        btn.addEventListener('click', function(e) {
            e.preventDefault();
            e.stopPropagation();
            
            <?php if(!$this->session->userdata('customer_login')): ?>
                window.location.href = '<?= base_url('login') ?>';
                return;
            <?php endif; ?>

            const productId = this.getAttribute('data-id');
            const icon = this.querySelector('i');
            
            fetch('<?= base_url('favorit/toggle'); ?>', {
                method: 'POST',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                body: 'product_id=' + productId
            })
            .then(res => res.json())
            .then(data => {
                if(data.status === 'success') {
                    if(data.total_favorit !== undefined) {
                        const favCountEl = document.getElementById('count-favorit');
                        if (favCountEl) favCountEl.innerText = data.total_favorit;
                    }
                    if(data.action === 'added') {
                        this.classList.add('active');
                        icon.classList.remove('bi-heart');
                        icon.classList.add('bi-heart-fill');
                        Swal.fire({
                            icon: 'success', title: 'Berhasil', text: 'Menu berhasil ditambahkan ke favorit.',
                            timer: 2000, showConfirmButton: false, toast: true, position: 'top-end'
                        });
                    } else {
                        this.classList.remove('active');
                        icon.classList.remove('bi-heart-fill');
                        icon.classList.add('bi-heart');
                        Swal.fire({
                            icon: 'success', title: 'Dihapus', text: 'Menu berhasil dihapus dari favorit.',
                            timer: 2000, showConfirmButton: false, toast: true, position: 'top-end'
                        });
                    }
                } else {
                    Swal.fire('Error', data.message, 'error');
                }
            });
        });
    });

    // Add to Cart Logic
    document.querySelectorAll('.btn-add-cart').forEach(btn => {
        btn.addEventListener('click', function(e) {
            e.preventDefault();
            e.stopPropagation();
            const productId = this.getAttribute('data-id');
            addToCart(productId, this);
        });
    });
}

function addToCart(productId, btnElement) {
    <?php if(!$this->session->userdata('customer_login')): ?>
        Swal.fire({
            title: 'Login Diperlukan',
            text: "Silakan login terlebih dahulu untuk menambah ke keranjang.",
            icon: 'info',
            confirmButtonText: 'Login Sekarang',
            confirmButtonColor: '#F48FB1'
        }).then((result) => {
            if (result.isConfirmed) {
                window.location.href = '<?= base_url('login') ?>';
            }
        });
        return;
    <?php endif; ?>

    const originalContent = btnElement.innerHTML;
    const card = btnElement.closest('.catalog-card');
    
    // Pressed effect visual
    btnElement.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Memproses...';
    btnElement.disabled = true;

    const formData = new FormData();
    formData.append('id_produk', productId);
    formData.append('qty', 1);

    fetch('<?= base_url('keranjang/add_ajax') ?>', {
        method: 'POST',
        body: formData
    })
    .then(res => res.json())
    .then(data => {
        if(data.status === 'success') {
            // Success animation
            btnElement.classList.remove('btn-primary-custom');
            btnElement.classList.add('btn-success');
            btnElement.innerHTML = '<i class="bi bi-check2-circle me-1"></i> Ditambahkan';
            
            // Pulse card
            if(card) {
                card.style.transform = 'scale(1.05)';
                setTimeout(() => { card.style.transform = ''; }, 300);
            }

            // Update floating cart
            updateFloatingCart(data.total_items, data.total_harga);

            Swal.fire({
                icon: 'success',
                title: 'Ditambahkan',
                text: 'Produk berhasil ditambahkan ke keranjang.',
                timer: 1500,
                showConfirmButton: false,
                toast: true,
                position: 'bottom-end'
            });

            // Revert button after 2s
            setTimeout(() => {
                btnElement.classList.remove('btn-success');
                btnElement.classList.add('btn-primary-custom');
                btnElement.innerHTML = originalContent;
                btnElement.disabled = false;
            }, 2000);
        } else {
            btnElement.innerHTML = originalContent;
            btnElement.disabled = false;
            if (data.message && (
                data.message.includes('level kepedasan') || 
                data.message.includes('jenis nasi') || 
                data.message.includes('bagian') ||
                data.message.includes('minuman') ||
                data.message.includes('kemanisan') ||
                data.message.includes('Suhu')
            )) {
                Swal.fire({
                    icon: 'warning',
                    title: 'Pilih Opsi Menu',
                    text: data.message,
                    showCancelButton: true,
                    confirmButtonText: 'Pilih Opsi Menu',
                    confirmButtonColor: '#F48FB1',
                    cancelButtonText: 'Batal'
                }).then((result) => {
                    if (result.isConfirmed) {
                        window.location.href = '<?= base_url('produk/detail/') ?>' + productId;
                    }
                });
            } else {
                Swal.fire('Error', data.message, 'error');
            }
        }
    });
}

function updateFloatingCart(qty, price) {
    const floatingCart = document.getElementById('floatingCart');
    const icon = document.getElementById('floatingCartIcon');
    
    if(qty > 0) {
        floatingCart.style.display = 'flex';
        document.getElementById('floatingCartCount').textContent = qty;
        document.getElementById('floatingCartPrice').textContent = 'Rp ' + price.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".");
        
        // Shake anim
        icon.classList.add('shake-anim');
        setTimeout(() => { icon.classList.remove('shake-anim'); }, 500);
    } else {
        floatingCart.style.display = 'none';
    }
}

// Modal Data Populate
function openDetail(id) {
    // Find the hidden data element
    const dataEl = document.querySelector(`.product-data[data-id="${id}"]`);
    if(!dataEl) return;
    
    document.getElementById('modalImg').src = dataEl.getAttribute('data-gambar');
    document.getElementById('modalKategori').textContent = dataEl.getAttribute('data-kategori');
    document.getElementById('modalNama').textContent = dataEl.getAttribute('data-nama');
    document.getElementById('modalDeskripsi').textContent = dataEl.getAttribute('data-deskripsi');
    
    // Rating
    const rating = parseFloat(dataEl.getAttribute('data-rating'));
    document.getElementById('modalRatingText').textContent = rating.toFixed(1);
    let starsHtml = '';
    for(let i=1; i<=5; i++) {
        starsHtml += `<i class="bi bi-star${(i <= Math.round(rating)) ? '-fill' : ''}"></i> `;
    }
    document.getElementById('modalRatingStars').innerHTML = starsHtml;
    
    // Price
    const harga = parseInt(dataEl.getAttribute('data-harga'));
    const isPromo = dataEl.getAttribute('data-ispromo') === '1';
    let priceHtml = '';
    
    if(isPromo) {
        const hargaPromo = parseInt(dataEl.getAttribute('data-hargapromo'));
        priceHtml = `
            <small class="text-muted text-decoration-line-through d-block">Rp ${hargaPromo.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".")}</small>
            <h3 class="text-danger fw-bold mb-0">Rp ${harga.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".")}</h3>
            <span class="badge bg-danger rounded-pill mt-2 badge-pulse"><i class="bi bi-tag-fill me-1"></i>Harga Promo Spesial</span>
        `;
    } else {
        priceHtml = `<h3 class="text-dark fw-bold mb-0">Rp ${harga.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".")}</h3>`;
    }
    document.getElementById('modalPriceContainer').innerHTML = priceHtml;
    
    // Attach event to modal button
    const btnAdd = document.getElementById('modalBtnAdd');
    // Remove old listeners by cloning
    const newBtnAdd = btnAdd.cloneNode(true);
    btnAdd.parentNode.replaceChild(newBtnAdd, btnAdd);
    
    newBtnAdd.addEventListener('click', function() {
        addToCart(id, this);
    });
}
</script>
