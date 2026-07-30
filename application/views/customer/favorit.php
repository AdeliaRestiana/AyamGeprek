<style>
    .favorit-hero {
        background: linear-gradient(135deg, #FFF8FA 0%, #FDCEDF 50%, #F78FB3 100%);
        padding: 4rem 0;
        text-align: center;
        border-radius: 0 0 30px 30px;
        margin-bottom: 3rem;
        box-shadow: 0 5px 15px rgba(0,0,0,0.05);
    }
    .favorit-title {
        color: #fff;
        font-weight: 800;
        font-size: 2.5rem;
        text-shadow: 0 2px 10px rgba(0,0,0,0.1);
    }
    .card-product {
        border: none;
        border-radius: 15px;
        overflow: hidden;
        transition: transform 0.3s ease, box-shadow 0.3s ease;
        box-shadow: 0 5px 15px rgba(0,0,0,0.05);
        height: 100%;
    }
    .card-product:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 25px rgba(247, 143, 179, 0.2);
    }
    .card-img-wrapper {
        position: relative;
        padding-top: 75%; /* 4:3 Aspect Ratio */
        overflow: hidden;
    }
    .card-img-wrapper img {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.5s ease;
    }
    .card-product:hover .card-img-wrapper img {
        transform: scale(1.05);
    }
    .btn-remove-favorit {
        position: absolute;
        top: 10px;
        right: 10px;
        background: white;
        border: none;
        width: 40px;
        height: 40px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #F48FB1;
        font-size: 1.2rem;
        box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        cursor: pointer;
        transition: 0.3s;
        z-index: 2;
    }
    .btn-remove-favorit:hover {
        transform: scale(1.1);
        background: #FDF4F6;
        color: #dc3545;
    }
    .empty-state {
        text-align: center;
        padding: 5rem 0;
    }
    .empty-state i {
        font-size: 5rem;
        color: #FDCEDF;
        margin-bottom: 1rem;
    }
</style>

<div class="favorit-hero">
    <div class="container">
        <h1 class="favorit-title"><i class="bi bi-heart-fill"></i> Favorit Saya</h1>
        <p class="text-white mb-0" style="opacity: 0.9;">Kumpulan menu pilihan yang paling Anda sukai.</p>
    </div>
</div>

<div class="container mb-5 pb-5">
    <?php if(empty($favorit)): ?>
        <div class="empty-state">
            <i class="bi bi-heart-break"></i>
            <h4 class="fw-bold text-dark mb-2">Belum ada menu favorit</h4>
            <p class="text-muted mb-4">Anda belum memiliki menu yang difavoritkan. Yuk, jelajahi katalog kami!</p>
            <a href="<?= base_url('katalog'); ?>" class="btn btn-primary-custom px-4 py-2 rounded-pill shadow-sm">Lihat Menu</a>
        </div>
    <?php else: ?>
        <div class="row row-cols-1 row-cols-md-2 row-cols-lg-4 g-4" id="favoritContainer">
            <?php foreach($favorit as $f): ?>
            <div class="col" id="fav-card-<?= $f->id_produk; ?>">
                <div class="card card-product h-100">
                    <div class="card-img-wrapper">
                        <img src="<?= base_url('assets/images/'.($f->gambar ? $f->gambar : 'default.jpg')); ?>" alt="<?= $f->nama_produk; ?>">
                        <button class="btn-remove-favorit btn-toggle-favorit" data-id="<?= $f->id_produk; ?>" title="Hapus dari Favorit">
                            <i class="bi bi-heart-fill"></i>
                        </button>
                    </div>
                    <div class="card-body d-flex flex-column p-4">
                        <div class="d-flex justify-content-between align-items-start mb-2">
                            <h5 class="card-title fw-bold mb-0 text-dark"><?= $f->nama_produk; ?></h5>
                        </div>
                        <p class="text-muted small mb-3"><?= $f->nama_kategori; ?></p>
                        <h5 class="text-primary-custom fw-bold mb-4 mt-auto">Rp <?= number_format($f->harga, 0, ',', '.'); ?></h5>
                        
                        <button class="btn btn-outline-primary-custom w-100 rounded-pill btn-add-cart" data-id="<?= $f->id_produk; ?>" data-nama="<?= $f->nama_produk; ?>" data-harga="<?= $f->harga; ?>">
                            <i class="bi bi-cart-plus"></i> Tambah ke Keranjang
                        </button>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>

<!-- SweetAlert2 -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const btnToggleFavorits = document.querySelectorAll('.btn-toggle-favorit');
    
    btnToggleFavorits.forEach(btn => {
        btn.addEventListener('click', function(e) {
            e.preventDefault();
            const productId = this.getAttribute('data-id');
            const card = document.getElementById('fav-card-' + productId);
            
            // Pop Animation
            this.style.transform = 'scale(1.3)';
            setTimeout(() => {
                this.style.transform = '';
            }, 200);

            // AJAX Request
            fetch('<?= base_url('favorit/toggle'); ?>', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                },
                body: 'product_id=' + productId
            })
            .then(response => response.json())
            .then(data => {
                if(data.status === 'success') {
                    if(data.total_favorit !== undefined) {
                        const favCountEl = document.getElementById('count-favorit');
                        if (favCountEl) favCountEl.innerText = data.total_favorit;
                    }
                    if(data.action === 'removed') {
                        // Remove Card with fade out
                        card.style.transition = '0.5s';
                        card.style.opacity = '0';
                        card.style.transform = 'scale(0.9)';
                        
                        setTimeout(() => {
                            card.remove();
                            // Check if empty
                            const container = document.getElementById('favoritContainer');
                            if(container.children.length === 0) {
                                container.innerHTML = `
                                    <div class="col-12 text-center py-5">
                                        <i class="bi bi-heart text-muted display-1 mb-3"></i>
                                        <h4>Belum ada favorit</h4>
                                        <p class="text-muted">Simpan menu favorit Anda agar lebih mudah dipesan kembali.</p>
                                        <a href="<?= base_url('katalog'); ?>" class="btn btn-primary-custom rounded-pill px-4 mt-2">Jelajahi Menu</a>
                                    </div>
                                `;
                            }
                        }, 500);

                        Swal.fire({
                            icon: 'success',
                            title: 'Dihapus',
                            text: 'Menu berhasil dihapus dari favorit.',
                            timer: 2000,
                            showConfirmButton: false,
                            toast: true,
                            position: 'top-end'
                        });
                    }
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Oops...',
                        text: data.message
                    });
                }
            })
            .catch(error => console.error('Error:', error));
        });
    });

    // Add to cart functionality
    const btnAddCarts = document.querySelectorAll('.btn-add-cart');
    btnAddCarts.forEach(btn => {
        btn.addEventListener('click', function(e) {
            e.preventDefault();
            const id = this.getAttribute('data-id');
            
            // Fetch add to cart endpoint
            fetch('<?= base_url('keranjang/add'); ?>', {
                method: 'POST',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                body: 'id_produk=' + id + '&qty=1'
            })
            .then(response => response.json())
            .then(data => {
                if(data.status === 'success') {
                    Swal.fire({
                        icon: 'success',
                        title: 'Berhasil',
                        text: data.message,
                        timer: 2000,
                        showConfirmButton: false,
                        toast: true,
                        position: 'top-end'
                    });
                } else if(data.status === 'redirect') {
                    window.location.href = data.url;
                }
            });
        });
    });
});
</script>
