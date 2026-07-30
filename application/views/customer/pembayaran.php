<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <?php if ($this->session->flashdata('info_jam_operasional')): ?>
                <div class="alert alert-info alert-dismissible fade show shadow-sm rounded-4 mb-4 text-start" role="alert">
                    <i class="bi bi-clock-history me-2 fs-5 align-middle text-primary-custom"></i>
                    <span><?= htmlspecialchars($this->session->flashdata('info_jam_operasional')); ?></span>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>

            <div class="card card-custom p-4 text-center">
                <h3 class="text-primary-custom fw-bold mb-3"><i class="bi bi-wallet2"></i> Pembayaran</h3>
                
                <?php if (!empty($snapToken)): ?>
                    <p class="text-muted mb-4">Total tagihan Anda: <strong>Rp <?= number_format($pesanan->total_harga, 0, ',', '.'); ?></strong></p>
                    <p class="mb-4">Silakan selesaikan pembayaran pesanan Anda dengan menekan tombol di bawah ini.</p>
                    
                    <button id="pay-button" class="btn btn-primary-custom w-100 btn-lg">Bayar Sekarang</button>
                    
                    <?php
                        $isProduction = $this->config->item('midtrans_is_production');
                        $snapJsUrl = $isProduction ? "https://app.midtrans.com/snap/snap.js" : "https://app.sandbox.midtrans.com/snap/snap.js";
                    ?>
                    
                    <script src="<?= $snapJsUrl ?>" data-client-key="<?= $clientKey ?>"></script>
                    <script type="text/javascript">
                        document.getElementById('pay-button').onclick = function(){
                            snap.pay('<?= $snapToken ?>', {
                                onSuccess: function(result){
                                    window.location.href = '<?= base_url('profile?tab=pesanan') ?>';
                                },
                                onPending: function(result){
                                    window.location.href = '<?= base_url('profile?tab=pesanan') ?>';
                                },
                                onError: function(result){
                                    alert('Pembayaran gagal!');
                                },
                                onClose: function(){
                                    console.log('Customer closed the popup without finishing the payment');
                                }
                            });
                        };
                    </script>
                <?php else: ?>
                    <div class="alert alert-danger">
                        Terjadi kesalahan saat memuat sistem pembayaran. Silakan hubungi admin.<br>
                        <?php if($this->session->flashdata('error')): ?>
                            <small class="d-block mt-2"><strong>Detail Error:</strong> <?= $this->session->flashdata('error') ?></small>
                        <?php endif; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
