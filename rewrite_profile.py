import os

file_path = r'c:\xampp\htdocs\AyamGeprek\application\views\customer\profile.php'

with open(file_path, 'r', encoding='utf-8') as f:
    content = f.read()

# 1. Update Sidebar Links
sidebar_old = '''<div class="list-group menu-list text-start">
                    <a href="#" class="list-group-item active"><i class="bi bi-person"></i> Profil Saya</a>
                    <a href="#" class="list-group-item"><i class="bi bi-bag"></i> Pesanan Saya</a>
                    <a href="<?= base_url('favorit'); ?>" class="list-group-item"><i class="bi bi-heart"></i> Favorit Saya</a>
                    <a href="#" class="list-group-item"><i class="bi bi-geo-alt"></i> Alamat Tersimpan</a>
                    <a href="#" class="list-group-item"><i class="bi bi-ticket-perforated"></i> Voucher Saya</a>
                    <a href="#review-section" class="list-group-item"><i class="bi bi-star"></i> Review Saya</a>
                    <a href="#" class="list-group-item" data-bs-toggle="modal" data-bs-target="#editProfileModal"><i class="bi bi-gear"></i> Pengaturan Akun</a>
                    <hr class="my-2" style="border-color:#eee;">
                    <a href="#" data-bs-toggle="modal" data-bs-target="#logoutModalCustomer" class="list-group-item text-danger"><i class="bi bi-box-arrow-right"></i> Keluar</a>
                </div>'''

sidebar_new = '''<div class="list-group menu-list text-start">
                    <a href="#" class="list-group-item tab-link active" onclick="switchTab('profil', this); return false;"><i class="bi bi-person"></i> Profil Saya</a>
                    <a href="#" class="list-group-item tab-link" onclick="switchTab('pesanan', this); return false;"><i class="bi bi-bag"></i> Pesanan Saya</a>
                    <a href="<?= base_url('favorit'); ?>" class="list-group-item"><i class="bi bi-heart"></i> Favorit Saya</a>
                    <a href="#" class="list-group-item tab-link" onclick="switchTab('alamat', this); return false;"><i class="bi bi-geo-alt"></i> Alamat Tersimpan</a>
                    <a href="#" class="list-group-item"><i class="bi bi-ticket-perforated"></i> Voucher Saya</a>
                    <a href="#" class="list-group-item tab-link" onclick="switchTab('review', this); return false;"><i class="bi bi-star"></i> Review Saya</a>
                    <a href="#" class="list-group-item" data-bs-toggle="modal" data-bs-target="#editProfileModal"><i class="bi bi-gear"></i> Pengaturan Akun</a>
                    <hr class="my-2" style="border-color:#eee;">
                    <a href="#" data-bs-toggle="modal" data-bs-target="#logoutModalCustomer" class="list-group-item text-danger"><i class="bi bi-box-arrow-right"></i> Keluar</a>
                </div>'''

content = content.replace(sidebar_old, sidebar_new)

# 2. Add id="tab-profil" to dashboard-content and add new tabs
dashboard_content_start = '<div id="dashboard-content" style="display: none;">'
dashboard_content_new = '''<div id="tab-profil" class="profile-tab" style="display: none;">'''
content = content.replace(dashboard_content_start, dashboard_content_new)

# 3. Insert new tabs before <!-- Modal Edit Profil -->
end_of_tabs = '''            </div>
            
        </div>
    </div>
</div>

<!-- Modal Edit Profil -->'''

new_tabs = '''            </div>
            
            <!-- TAB PESANAN -->
            <div id="tab-pesanan" class="profile-tab" style="display: none;">
                <h4 class="fw-bold mb-3" style="color:#4E342E;">Pesanan Saya</h4>
                
                <ul class="nav nav-pills mb-4" id="pesanan-filters">
                    <li class="nav-item"><a class="nav-link active" href="#" onclick="fetchPesanan('Semua', this); return false;">Semua</a></li>
                    <li class="nav-item"><a class="nav-link" href="#" onclick="fetchPesanan('Menunggu Pembayaran', this); return false;">Menunggu Bayar</a></li>
                    <li class="nav-item"><a class="nav-link" href="#" onclick="fetchPesanan('Diproses', this); return false;">Diproses</a></li>
                    <li class="nav-item"><a class="nav-link" href="#" onclick="fetchPesanan('Dikirim', this); return false;">Dikirim</a></li>
                    <li class="nav-item"><a class="nav-link" href="#" onclick="fetchPesanan('Selesai', this); return false;">Selesai</a></li>
                    <li class="nav-item"><a class="nav-link" href="#" onclick="fetchPesanan('Dibatalkan', this); return false;">Dibatalkan</a></li>
                </ul>
                <div id="container-pesanan-list"></div>
                <div class="text-center mt-3">
                    <button class="btn btn-outline-primary-custom" id="btn-load-more-pesanan" style="display:none;" onclick="loadMorePesanan()">Muat Lebih Banyak</button>
                </div>
            </div>

            <!-- TAB ALAMAT -->
            <div id="tab-alamat" class="profile-tab" style="display: none;">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h4 class="fw-bold mb-0" style="color:#4E342E;">Alamat Tersimpan</h4>
                    <button class="btn btn-primary-custom rounded-pill" onclick="openAddAlamatModal()"><i class="bi bi-plus"></i> Tambah Alamat</button>
                </div>
                <div id="container-alamat-list"></div>
            </div>

            <!-- TAB REVIEW -->
            <div id="tab-review" class="profile-tab" style="display: none;">
                <h4 class="fw-bold mb-3" style="color:#4E342E;">Review Saya</h4>
                <div id="container-review-list"></div>
            </div>

        </div>
    </div>
</div>

<!-- Modal Alamat -->
<div class="modal fade" id="alamatModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content profile-card border-0">
            <div class="modal-header border-0 pb-0">
                <h5 class="modal-title fw-bold" style="color:#B76E79;" id="alamatModalTitle">Tambah Alamat</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="formAlamat" onsubmit="submitAlamat(event)">
                <div class="modal-body">
                    <input type="hidden" name="id_alamat" id="id_alamat">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="fw-medium small text-muted mb-1">Label Alamat</label>
                            <input type="text" name="label_alamat" id="label_alamat" class="form-control" placeholder="Contoh: Rumah, Kantor" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="fw-medium small text-muted mb-1">Nama Penerima</label>
                            <input type="text" name="nama_penerima" id="nama_penerima" class="form-control" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="fw-medium small text-muted mb-1">Nomor HP</label>
                            <input type="text" name="no_telp" id="no_telp" class="form-control" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="fw-medium small text-muted mb-1">Provinsi</label>
                            <input type="text" name="provinsi" id="provinsi" class="form-control" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="fw-medium small text-muted mb-1">Kota/Kabupaten</label>
                            <input type="text" name="kota_kabupaten" id="kota_kabupaten" class="form-control" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="fw-medium small text-muted mb-1">Kecamatan</label>
                            <input type="text" name="kecamatan" id="kecamatan" class="form-control" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="fw-medium small text-muted mb-1">Kelurahan</label>
                            <input type="text" name="kelurahan" id="kelurahan" class="form-control" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="fw-medium small text-muted mb-1">Kode Pos</label>
                            <input type="text" name="kode_pos" id="kode_pos" class="form-control" required>
                        </div>
                        <div class="col-12 mb-3">
                            <label class="fw-medium small text-muted mb-1">Alamat Lengkap</label>
                            <textarea name="alamat_lengkap" id="alamat_lengkap" class="form-control" rows="3" required></textarea>
                        </div>
                        <div class="col-12 mb-3">
                            <label class="fw-medium small text-muted mb-1">Titik Lokasi (Otomatis ambil koordinat)</label>
                            <div class="input-group">
                                <input type="text" name="latitude" id="latitude" class="form-control" placeholder="Latitude" readonly>
                                <input type="text" name="longitude" id="longitude" class="form-control" placeholder="Longitude" readonly>
                                <button type="button" class="btn btn-outline-secondary" onclick="getLocation()"><i class="bi bi-geo-alt"></i> Set Lokasi Saat Ini</button>
                            </div>
                        </div>
                        <div class="col-12 mb-3">
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" id="is_utama" name="is_utama" value="1">
                                <label class="form-check-label" for="is_utama">Jadikan Alamat Utama</label>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-0 pt-0">
                    <button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary-custom rounded-pill px-4">Simpan Alamat</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Edit Profil -->'''

content = content.replace(end_of_tabs, new_tabs)

# 4. Insert Review Form (Add Review)
review_form = '''
<!-- Modal Insert Review -->
<div class="modal fade" id="addReviewModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
            <div class="modal-header bg-pastel-pink border-0">
                <h5 class="modal-title fw-bold text-dark">Beri Rating & Review</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4 text-center">
                <h6 class="fw-bold mb-3" id="addRevProductName">Nama Produk</h6>
                
                <div class="rating-stars mb-4 fs-1 text-muted" style="cursor: pointer;">
                    <i class="bi bi-star add-star-icon" data-rating="1"></i>
                    <i class="bi bi-star add-star-icon" data-rating="2"></i>
                    <i class="bi bi-star add-star-icon" data-rating="3"></i>
                    <i class="bi bi-star add-star-icon" data-rating="4"></i>
                    <i class="bi bi-star add-star-icon" data-rating="5"></i>
                </div>
                
                <form id="formAddReview">
                    <input type="hidden" id="add_rev_id_pesanan" name="id_pesanan">
                    <input type="hidden" id="add_rev_id_produk" name="id_produk">
                    <input type="hidden" id="add_rev_rating" name="rating" value="0">
                    
                    <div class="form-group text-start">
                        <textarea class="form-control rounded-3 bg-light border-0 p-3" id="add_rev_review" name="review" rows="4" placeholder="Tuliskan pengalaman Anda..."></textarea>
                    </div>
                </form>
            </div>
            <div class="modal-footer border-0 pb-4 px-4 d-flex justify-content-between">
                <button type="button" class="btn btn-light rounded-pill px-4 text-dark" data-bs-dismiss="modal">Batal</button>
                <button type="button" class="btn btn-primary-custom rounded-pill px-4" id="btnSubmitAddReview">Kirim Review</button>
            </div>
        </div>
    </div>
</div>
'''
content = content.replace('<!-- Modal Edit Review -->', review_form + '<!-- Modal Edit Review -->')

# 5. Adding Javascript Logic for Tabs and Data Fetching
js_start = '<script>'
new_js = '''<script>
    function switchTab(tabId, el) {
        document.querySelectorAll('.profile-tab').forEach(t => t.style.display = 'none');
        document.getElementById('tab-' + tabId).style.display = 'block';
        
        document.querySelectorAll('.tab-link').forEach(l => l.classList.remove('active'));
        if(el) el.classList.add('active');

        if(tabId === 'pesanan') fetchPesanan('Semua', document.querySelector('#pesanan-filters .nav-link'));
        else if(tabId === 'alamat') fetchAlamat();
        else if(tabId === 'review') fetchReview();
    }
'''
content = content.replace(js_start, new_js, 1) # Replace first occurrence

# Add extra JS functions before closing </script>
js_functions = '''
    // Format Rupiah
    function formatRupiah(angka) {
        return 'Rp ' + parseInt(angka).toLocaleString('id-ID');
    }

    // --- ALAMAT LOGIC ---
    function fetchAlamat() {
        document.getElementById('container-alamat-list').innerHTML = '<div class="text-center py-5"><div class="spinner-border text-primary-custom"></div></div>';
        fetch(BASE_URL + 'profile/get_alamat_ajax')
            .then(res => res.json())
            .then(data => {
                let html = '';
                if(data.status === 'success' && data.data.length > 0) {
                    data.data.forEach(a => {
                        let isUtama = a.is_utama == 1 ? '<span class="badge bg-primary-custom ms-2">Utama</span>' : '';
                        html += `
                        <div class="dashboard-card p-3 mb-3">
                            <div class="d-flex justify-content-between">
                                <h6 class="fw-bold mb-1">${a.label_alamat} ${isUtama}</h6>
                                <div>
                                    <button class="btn btn-sm btn-light" onclick='editAlamat(${JSON.stringify(a)})'><i class="bi bi-pencil"></i></button>
                                    <button class="btn btn-sm btn-light text-danger" onclick="hapusAlamat(${a.id_alamat})"><i class="bi bi-trash"></i></button>
                                </div>
                            </div>
                            <p class="mb-1 fw-medium">${a.nama_penerima} <span class="text-muted fw-normal">| ${a.no_telp}</span></p>
                            <p class="small text-muted mb-2">${a.alamat_lengkap}, ${a.kelurahan}, ${a.kecamatan}, ${a.kota_kabupaten}, ${a.provinsi} ${a.kode_pos}</p>
                            ${a.is_utama == 0 ? `<button class="btn btn-sm btn-outline-primary-custom rounded-pill" onclick="setAlamatUtama(${a.id_alamat})">Jadikan Utama</button>` : ''}
                        </div>`;
                    });
                } else {
                    html = `<div class="text-center py-5">
                                <i class="bi bi-geo-alt display-1 text-muted"></i>
                                <p class="mt-3 text-muted">Belum ada alamat tersimpan.</p>
                                <button class="btn btn-primary-custom rounded-pill mt-2" onclick="openAddAlamatModal()">Tambah Alamat</button>
                            </div>`;
                }
                document.getElementById('container-alamat-list').innerHTML = html;
            });
    }

    function openAddAlamatModal() {
        document.getElementById('formAlamat').reset();
        document.getElementById('id_alamat').value = '';
        document.getElementById('alamatModalTitle').innerText = 'Tambah Alamat';
        new bootstrap.Modal(document.getElementById('alamatModal')).show();
    }

    function editAlamat(a) {
        document.getElementById('formAlamat').reset();
        document.getElementById('id_alamat').value = a.id_alamat;
        document.getElementById('label_alamat').value = a.label_alamat;
        document.getElementById('nama_penerima').value = a.nama_penerima;
        document.getElementById('no_telp').value = a.no_telp;
        document.getElementById('provinsi').value = a.provinsi;
        document.getElementById('kota_kabupaten').value = a.kota_kabupaten;
        document.getElementById('kecamatan').value = a.kecamatan;
        document.getElementById('kelurahan').value = a.kelurahan;
        document.getElementById('kode_pos').value = a.kode_pos;
        document.getElementById('alamat_lengkap').value = a.alamat_lengkap;
        document.getElementById('latitude').value = a.latitude;
        document.getElementById('longitude').value = a.longitude;
        document.getElementById('is_utama').checked = (a.is_utama == 1);
        document.getElementById('alamatModalTitle').innerText = 'Edit Alamat';
        new bootstrap.Modal(document.getElementById('alamatModal')).show();
    }

    function submitAlamat(e) {
        e.preventDefault();
        const formData = new FormData(e.target);
        
        // Validation SweetAlert
        if(!formData.get('nama_penerima') || !formData.get('no_telp') || !formData.get('alamat_lengkap')) {
            Swal.fire({icon: 'error', title: 'Alamat Belum Lengkap', text: 'Silakan lengkapi seluruh data alamat.', confirmButtonColor: '#B76E79'});
            return;
        }

        fetch(BASE_URL + 'profile/simpan_alamat_ajax', {
            method: 'POST',
            body: formData
        }).then(res => res.json()).then(data => {
            if(data.status === 'success') {
                Swal.fire({icon: 'success', title: 'Berhasil', text: data.message, showConfirmButton: false, timer: 1500});
                bootstrap.Modal.getInstance(document.getElementById('alamatModal')).hide();
                fetchAlamat();
            } else {
                Swal.fire({icon: 'error', title: 'Gagal', text: data.message});
            }
        });
    }

    function hapusAlamat(id) {
        Swal.fire({
            title: 'Hapus Alamat?',
            text: "Alamat ini akan dihapus permanen.",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#B76E79',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Ya, Hapus!'
        }).then((result) => {
            if (result.isConfirmed) {
                let fd = new FormData();
                fd.append('id_alamat', id);
                fetch(BASE_URL + 'profile/hapus_alamat_ajax', {method: 'POST', body: fd})
                    .then(res => res.json())
                    .then(data => {
                        if(data.status === 'success') fetchAlamat();
                    });
            }
        });
    }

    function setAlamatUtama(id) {
        let fd = new FormData();
        fd.append('id_alamat', id);
        fetch(BASE_URL + 'profile/set_utama_alamat_ajax', {method: 'POST', body: fd})
            .then(res => res.json())
            .then(data => {
                if(data.status === 'success') fetchAlamat();
            });
    }

    function getLocation() {
        if (navigator.geolocation) {
            navigator.geolocation.getCurrentPosition(function(position) {
                document.getElementById('latitude').value = position.coords.latitude;
                document.getElementById('longitude').value = position.coords.longitude;
            });
        } else {
            alert("Geolocation is not supported by this browser.");
        }
    }

    // --- PESANAN LOGIC ---
    let currentPesananStatus = 'Semua';
    let currentPesananOffset = 0;
    const PESANAN_LIMIT = 10;

    function fetchPesanan(status, linkEl) {
        if(linkEl) {
            document.querySelectorAll('#pesanan-filters .nav-link').forEach(l => l.classList.remove('active'));
            linkEl.classList.add('active');
        }
        
        if (status !== currentPesananStatus) {
            currentPesananOffset = 0; // reset offset if status changed
            document.getElementById('container-pesanan-list').innerHTML = '<div class="text-center py-5"><div class="spinner-border text-primary-custom"></div></div>';
        }
        currentPesananStatus = status;

        fetch(BASE_URL + `profile/pesanan_ajax?status=${status}&limit=${PESANAN_LIMIT}&offset=${currentPesananOffset}`)
            .then(res => res.json())
            .then(data => {
                let html = '';
                if(data.status === 'success' && data.data.length > 0) {
                    data.data.forEach(p => {
                        let btnHtml = '';
                        if(p.status_pesanan === 'Menunggu Pembayaran') {
                            btnHtml = `<a href="${BASE_URL}pembayaran" class="btn btn-sm btn-primary-custom rounded-pill px-3">Bayar Sekarang</a>`;
                        } else if(p.status_pesanan === 'Diproses' || p.status_pesanan === 'Pesanan Diterima') {
                            btnHtml = `<button class="btn btn-sm btn-outline-primary-custom rounded-pill px-3" onclick="alert('Fitur Lacak Pesanan belum tersedia')">Lacak Pesanan</button>`;
                        } else if(p.status_pesanan === 'Diantar') {
                            btnHtml = `<button class="btn btn-sm btn-outline-primary-custom rounded-pill px-3" onclick="alert('Fitur Lacak Kurir belum tersedia')">Lacak Kurir</button>`;
                        } else if(p.status_pesanan === 'Dibatalkan') {
                            btnHtml = `<button class="btn btn-sm btn-outline-primary-custom rounded-pill px-3" onclick="alert('Pesan Lagi via backend')">Pesan Lagi</button>`;
                        }
                        
                        let detailHtml = '';
                        p.detail.forEach(d => {
                            let reviewBtn = '';
                            if(p.status_pesanan === 'Selesai' || p.status_pesanan === 'Pesanan Selesai') {
                                if(d.is_reviewed) {
                                    reviewBtn = `<button class="btn btn-sm btn-light text-primary-custom mt-2 px-3" style="font-size:0.75rem" disabled>Sudah Dinilai</button>`;
                                } else {
                                    reviewBtn = `<button class="btn btn-sm btn-outline-primary-custom mt-2 px-3 rounded-pill" style="font-size:0.75rem" onclick='openAddReviewModal(${p.id_pesanan}, ${d.id_produk}, "${d.nama_produk}")'>Beri Rating</button>`;
                                }
                            }

                            detailHtml += `
                                <div class="d-flex align-items-center mb-2">
                                    <div class="flex-grow-1">
                                        <p class="mb-0 fw-bold small">${d.qty}x ${d.nama_produk}</p>
                                    </div>
                                    <div class="text-end">
                                        <p class="mb-0 fw-bold small">${formatRupiah(d.harga_satuan * d.qty)}</p>
                                        ${reviewBtn}
                                    </div>
                                </div>
                            `;
                        });

                        html += `
                        <div class="dashboard-card p-4 mb-3">
                            <div class="d-flex justify-content-between align-items-center mb-3 pb-2 border-bottom">
                                <div>
                                    <h6 class="fw-bold mb-0">${p.no_pesanan}</h6>
                                    <small class="text-muted">${p.tgl_pesan}</small>
                                </div>
                                <span class="badge bg-light text-dark border px-3 py-2 rounded-pill">${p.status_pesanan}</span>
                            </div>
                            ${detailHtml}
                            <div class="d-flex justify-content-between align-items-center mt-3 pt-3 border-top">
                                <div>
                                    <p class="small text-muted mb-0">Total Belanja</p>
                                    <h5 class="fw-bold text-primary-custom mb-0">${formatRupiah(p.total_harga)}</h5>
                                </div>
                                <div>
                                    ${btnHtml}
                                </div>
                            </div>
                        </div>`;
                    });

                    if(currentPesananOffset === 0) {
                        document.getElementById('container-pesanan-list').innerHTML = html;
                    } else {
                        document.getElementById('container-pesanan-list').insertAdjacentHTML('beforeend', html);
                    }

                    if(data.total > currentPesananOffset + PESANAN_LIMIT) {
                        document.getElementById('btn-load-more-pesanan').style.display = 'inline-block';
                    } else {
                        document.getElementById('btn-load-more-pesanan').style.display = 'none';
                    }

                } else {
                    if(currentPesananOffset === 0) {
                        document.getElementById('container-pesanan-list').innerHTML = `
                            <div class="text-center py-5">
                                <i class="bi bi-bag-x display-1 text-muted"></i>
                                <p class="mt-3 text-muted">Belum ada riwayat pesanan.</p>
                                <a href="${BASE_URL}home" class="btn btn-primary-custom rounded-pill mt-2">Mulai Belanja</a>
                            </div>`;
                        document.getElementById('btn-load-more-pesanan').style.display = 'none';
                    }
                }
            });
    }

    function loadMorePesanan() {
        currentPesananOffset += PESANAN_LIMIT;
        fetchPesanan(currentPesananStatus, null);
    }

    // --- REVIEW LOGIC ---
    function fetchReview() {
        document.getElementById('container-review-list').innerHTML = '<div class="text-center py-5"><div class="spinner-border text-primary-custom"></div></div>';
        fetch(BASE_URL + 'profile/review_ajax')
            .then(res => res.json())
            .then(data => {
                let html = '';
                if(data.status === 'success' && data.data.length > 0) {
                    data.data.forEach(r => {
                        let stars = '';
                        for(let i=1; i<=5; i++) {
                            stars += `<i class="bi bi-star${i <= r.rating ? '-fill' : ''}"></i> `;
                        }
                        html += `
                        <div class="dashboard-card p-3 mb-3">
                            <div class="d-flex justify-content-between align-items-start">
                                <div class="d-flex align-items-center">
                                    <img src="${BASE_URL}assets/images/${r.gambar_produk || 'default.jpg'}" alt="${r.nama_produk}" class="rounded-3 shadow-sm me-3" style="width: 60px; height: 60px; object-fit: cover;">
                                    <div>
                                        <h6 class="fw-bold mb-1">${r.nama_produk}</h6>
                                        <div class="text-warning small mb-1">${stars}</div>
                                        <small class="text-muted">${r.created_at}</small>
                                    </div>
                                </div>
                                <button class="btn btn-sm btn-light" onclick='editReviewModalHandler(${JSON.stringify(r)})'><i class="bi bi-pencil"></i> Edit</button>
                            </div>
                            <div class="mt-3 bg-light p-3 rounded-3">
                                <p class="mb-0 text-dark small fst-italic">"${r.review}"</p>
                            </div>
                        </div>`;
                    });
                } else {
                    html = `
                    <div class="text-center py-5">
                        <i class="bi bi-star display-1 text-muted"></i>
                        <p class="mt-3 text-muted">Anda belum memberikan review.</p>
                        <button class="btn btn-primary-custom rounded-pill mt-2" onclick="switchTab('pesanan')">Lihat Pesanan Selesai</button>
                    </div>`;
                }
                document.getElementById('container-review-list').innerHTML = html;
            });
    }

    function openAddReviewModal(id_pesanan, id_produk, nama_produk) {
        document.getElementById('addRevProductName').innerText = nama_produk;
        document.getElementById('add_rev_id_pesanan').value = id_pesanan;
        document.getElementById('add_rev_id_produk').value = id_produk;
        document.getElementById('add_rev_rating').value = 0;
        document.getElementById('add_rev_review').value = '';
        
        // Reset stars
        document.querySelectorAll('.add-star-icon').forEach(s => {
            s.classList.remove('bi-star-fill', 'text-warning');
            s.classList.add('bi-star');
        });
        
        new bootstrap.Modal(document.getElementById('addReviewModal')).show();
    }

    // Add Review Stars Handler
    let addRating = 0;
    document.querySelectorAll('.add-star-icon').forEach(star => {
        star.addEventListener('click', function() {
            addRating = this.getAttribute('data-rating');
            document.getElementById('add_rev_rating').value = addRating;
            document.querySelectorAll('.add-star-icon').forEach(s => {
                if(s.getAttribute('data-rating') <= addRating) {
                    s.classList.remove('bi-star');
                    s.classList.add('bi-star-fill', 'text-warning');
                } else {
                    s.classList.remove('bi-star-fill', 'text-warning');
                    s.classList.add('bi-star');
                }
            });
        });
    });

    document.getElementById('btnSubmitAddReview').addEventListener('click', function() {
        if(addRating == 0) {
            Swal.fire({icon: 'error', title: 'Oops', text: 'Silakan pilih rating bintang.'});
            return;
        }
        let fd = new FormData(document.getElementById('formAddReview'));
        fetch(BASE_URL + 'profile/insert_review_ajax', {method: 'POST', body: fd})
            .then(res => res.json())
            .then(data => {
                if(data.status === 'success') {
                    Swal.fire({icon: 'success', title: 'Berhasil', text: data.message, timer: 1500, showConfirmButton: false});
                    bootstrap.Modal.getInstance(document.getElementById('addReviewModal')).hide();
                    fetchPesanan(currentPesananStatus, null); // Refresh orders to show 'Sudah Dinilai'
                } else {
                    Swal.fire({icon: 'error', title: 'Gagal', text: data.message});
                }
            });
    });

    function editReviewModalHandler(r) {
        document.getElementById('editRevProductName').innerText = r.nama_produk;
        document.getElementById('edit_rev_id').value = r.id;
        document.getElementById('edit_rev_rating').value = r.rating;
        document.getElementById('edit_rev_review').value = r.review;
        
        currentEditRating = r.rating;
        const stars = document.querySelectorAll('.edit-star-icon');
        stars.forEach(s => {
            if(s.getAttribute('data-rating') <= currentEditRating) {
                s.classList.remove('bi-star');
                s.classList.add('bi-star-fill', 'text-warning');
            } else {
                s.classList.remove('bi-star-fill', 'text-warning');
                s.classList.add('bi-star');
            }
        });
        
        new bootstrap.Modal(document.getElementById('editReviewModal')).show();
    }

    // The existing update review handler is in profile.php, I just need to make sure the endpoint is correct
</script>
'''

content = content.replace('</script>', js_functions + '\n</script>', 1)

with open('c:/xampp/htdocs/AyamGeprek/profile_new.php', 'w', encoding='utf-8') as f:
    f.write(content)
