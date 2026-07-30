<div class="container py-4" data-aos="fade-in">

    <!-- Top Toggle Header: MasekoBot AI vs Admin Live Chat -->
    <div class="d-flex flex-wrap align-items-center justify-content-between bg-white rounded-4 shadow-sm p-3 mb-4 g-3 border">
        <div class="d-flex align-items-center">
            <div class="bg-pastel-pink text-primary-custom rounded-circle p-2 me-3 fs-3 d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
                🤖
            </div>
            <div>
                <h5 class="fw-bold mb-0 text-dark">Pusat Bantuan & Customer Service</h5>
                <small class="text-muted">Didukung oleh MasekoBot AI & Tim Admin Ayam Geprek Maseko</small>
            </div>
        </div>
        <div class="nav nav-pills custom-support-tabs gap-2 mt-2 mt-sm-0" role="tablist">
            <button class="nav-link active rounded-pill px-4 fw-bold shadow-sm" id="tab-bot-btn" data-bs-toggle="pill" data-bs-target="#tab-bot" type="button" role="tab">
                <i class="bi bi-robot me-1"></i> MasekoBot AI
            </button>
            <button class="nav-link rounded-pill px-4 fw-bold shadow-sm" id="tab-admin-btn" data-bs-toggle="pill" data-bs-target="#tab-admin" type="button" role="tab">
                <i class="bi bi-headset me-1"></i> Live Chat Admin
            </button>
        </div>
    </div>

    <!-- Tab Content Container -->
    <div class="tab-content" id="supportTabContent">

        <!-- ==================== TAB 1: MASEKOBOT AI CUSTOMER SERVICE ==================== -->
        <div class="tab-pane fade show active" id="tab-bot" role="tabpanel">
            <div class="row g-4" style="min-height: 70vh;">
                
                <!-- Left Column: Category Quick Pills & Info -->
                <div class="col-lg-4 d-flex flex-column gap-3">
                    <!-- Shopee-style Category Pills Card -->
                    <div class="card border-0 shadow-sm rounded-4 p-4 bg-white">
                        <div class="d-flex align-items-center justify-content-between mb-3 pb-2 border-bottom">
                            <h6 class="fw-bold mb-0 text-dark"><i class="bi bi-grid-fill text-primary-custom me-2"></i>Kategori Pertanyaan</h6>
                            <span class="badge bg-pastel-pink text-primary-custom rounded-pill px-3 py-1 small">Pilih Cepat</span>
                        </div>
                        <p class="text-muted small mb-3">Klik salah satu kategori di bawah untuk bertanya ke MasekoBot secara otomatis:</p>
                        
                        <div class="d-flex flex-column gap-2 mb-3">
                            <button type="button" class="btn btn-outline-light text-dark border text-start rounded-3 p-3 bot-cat-btn btn-hover-effect" data-category="Pesanan & Pengiriman" data-question="Bagaimana cara mengecek status pesanan dan estimasi pengiriman saya?">
                                <span class="fs-5 me-2">🍗</span> <strong>Pesanan & Pengiriman</strong>
                                <small class="d-block text-muted ms-4" style="font-size:0.75rem;">Status pesanan, estimasi, & pengiriman</small>
                            </button>
                            <button type="button" class="btn btn-outline-light text-dark border text-start rounded-3 p-3 bot-cat-btn btn-hover-effect" data-category="Menu & Catering" data-question="Apa saja menu andalan, level sambal, dan paket catering di Ayam Geprek Maseko?">
                                <span class="fs-5 me-2">🍽️</span> <strong>Menu & Catering</strong>
                                <small class="d-block text-muted ms-4" style="font-size:0.75rem;">Info varian geprek, sambal, & catering</small>
                            </button>
                            <button type="button" class="btn btn-outline-light text-dark border text-start rounded-3 p-3 bot-cat-btn btn-hover-effect" data-category="Promo & Voucher" data-question="Bagaimana cara mengklaim dan menggunakan voucher promo diskon Maseko?">
                                <span class="fs-5 me-2">🎁</span> <strong>Promo & Voucher</strong>
                                <small class="d-block text-muted ms-4" style="font-size:0.75rem;">Klaim voucher & promo potongan harga</small>
                            </button>
                            <button type="button" class="btn btn-outline-light text-dark border text-start rounded-3 p-3 bot-cat-btn btn-hover-effect" data-category="Pembayaran" data-question="Metode pembayaran apa saja yang didukung dan bagaimana jika transaksi gagal?">
                                <span class="fs-5 me-2">💳</span> <strong>Pembayaran</strong>
                                <small class="d-block text-muted ms-4" style="font-size:0.75rem;">Midtrans, Transfer, COD, & Refund</small>
                            </button>
                            <button type="button" class="btn btn-outline-light text-dark border text-start rounded-3 p-3 bot-cat-btn btn-hover-effect" data-category="Akun Saya" data-question="Bagaimana cara mengubah informasi profil, kata sandi, atau tingkat Member saya?">
                                <span class="fs-5 me-2">👤</span> <strong>Akun Saya</strong>
                                <small class="d-block text-muted ms-4" style="font-size:0.75rem;">Pengaturan profil, password, & Member</small>
                            </button>
                        </div>
                    </div>

                    <!-- Prominent Big Button to Switch to Human Admin -->
                    <div class="card border-0 shadow-sm rounded-4 p-4 text-center bg-white">
                        <h6 class="fw-bold mb-2 text-dark">Butuh Bantuan Manusia?</h6>
                        <p class="text-muted small mb-3">Jika MasekoBot tidak dapat menyelesaikan kendala khusus Anda, hubungi Admin kami secara langsung.</p>
                        <button type="button" class="btn btn-primary-custom w-100 rounded-pill py-3 fw-bold fs-6 shadow-sm btn-hover-effect" id="btnConnectAdminFromBot">
                            💬 Chat dengan Admin
                        </button>
                    </div>
                </div>

                <!-- Right Column: Interactive MasekoBot AI Chat Window -->
                <div class="col-lg-8 d-flex flex-column">
                    <div class="card border-0 shadow-sm rounded-4 d-flex flex-column h-100 bg-white overflow-hidden" style="min-height: 520px;">
                        
                        <!-- Chat Header -->
                        <div class="p-3 border-bottom d-flex align-items-center justify-content-between" style="background: linear-gradient(135deg, #FCE4EC 0%, #FFF 100%);">
                            <div class="d-flex align-items-center">
                                <div class="bg-white rounded-circle p-2 me-3 shadow-sm text-primary-custom fs-4 d-flex align-items-center justify-content-center" style="width: 45px; height: 45px;">
                                    🤖
                                </div>
                                <div>
                                    <h6 class="fw-bold mb-0 text-dark">MasekoBot AI Customer Service</h6>
                                    <small class="text-success fw-bold"><i class="bi bi-circle-fill me-1" style="font-size:0.6rem;"></i> Online 24/7 (AI Assistant)</small>
                                </div>
                            </div>
                            <span class="badge bg-pastel-pink text-primary-custom rounded-pill px-3 py-2 small fw-bold">Gemini AI</span>
                        </div>

                        <!-- Chat Body -->
                        <div class="chat-body p-4 flex-grow-1 overflow-auto" id="botChatBody" style="background-color: #FCFCFC; max-height: 480px; min-height: 380px;">
                            
                            <!-- Initial Greeting Bubble -->
                            <div class="chat-bubble-container mb-3 w-100 d-flex flex-column align-items-start">
                                <div class="chat-bubble shadow-sm chat-admin p-3 rounded-4" style="background-color: #FFF0F5; border: 1px solid #FCE4EC;">
                                    <div class="d-flex align-items-center mb-2">
                                        <span class="fs-5 me-2">👋</span>
                                        <strong class="text-primary-custom">Halo, saya MasekoBot!</strong>
                                    </div>
                                    <p class="mb-0 text-dark">Selamat datang di Layanan Pelanggan Ayam Geprek Maseko.<br>Silakan pilih kategori pertanyaan di sebelah kiri atau ketik pertanyaan Anda di bawah ini.</p>
                                </div>
                                <div class="chat-time ms-2">Baru Saja</div>
                            </div>

                            <!-- Past History & Messages rendered here dynamically via JS -->

                        </div>

                        <!-- Typing Indicator -->
                        <div class="px-4 py-2 bg-light text-primary-custom small fw-bold d-none align-items-center" id="botTypingIndicator" style="border-top: 1px border-dashed #fce4ec;">
                            <span class="spinner-grow spinner-grow-sm me-2 text-primary-custom" role="status"></span>
                            <i>MasekoBot sedang mengetik jawaban...</i>
                        </div>

                        <!-- Chat Input Form -->
                        <div class="p-3 border-top bg-white">
                            <form id="botChatForm" class="d-flex gap-2">
                                <input type="hidden" id="selectedBotCategory" value="">
                                <input type="text" id="botInputMessage" class="form-control rounded-pill bg-light border-0 shadow-none px-4 py-2" placeholder="Tanya MasekoBot seputar menu, promo, atau pengiriman..." required autocomplete="off">
                                <button type="submit" class="btn btn-primary-custom rounded-pill px-4 shadow-sm" id="btnSendBot">
                                    <i class="bi bi-send-fill"></i>
                                </button>
                            </form>
                        </div>

                    </div>
                </div>

            </div>
        </div>

        <!-- ==================== TAB 2: LIVE CHAT ADMIN ==================== -->
        <div class="tab-pane fade" id="tab-admin" role="tabpanel">
            <div class="row g-4" style="min-height: 70vh;">
                
                <!-- Left Column: Tickets History -->
                <div class="col-lg-5">
                    <div class="card border-0 shadow-sm rounded-4 p-4 bg-white h-100">
                        <div class="d-flex justify-content-between align-items-center mb-3 border-bottom pb-2">
                            <h6 class="fw-bold mb-0 text-dark"><i class="bi bi-clock-history me-2 text-primary-custom"></i>Riwayat Percakapan Admin</h6>
                            <button class="btn btn-sm btn-outline-primary-custom rounded-pill fw-bold shadow-sm" data-bs-toggle="modal" data-bs-target="#newTicketModal">
                                <i class="bi bi-plus-lg me-1"></i> Baru
                            </button>
                        </div>
                        <div class="ticket-list overflow-auto pe-1 flex-grow-1" id="ticketList" style="max-height: 480px;">
                            <?php if(empty($tickets)): ?>
                                <div class="text-center text-muted my-5 py-4">
                                    <i class="bi bi-chat-square-dots fs-1 d-block mb-2 text-muted"></i>
                                    <small>Belum ada percakapan dengan Admin.</small>
                                </div>
                            <?php else: ?>
                                <?php foreach($tickets as $t): 
                                    $badge = 'bg-secondary';
                                    if($t->status == 'Menunggu Balasan') $badge = 'bg-warning text-dark';
                                    if($t->status == 'Sedang Diproses') $badge = 'bg-primary';
                                    if($t->status == 'Selesai') $badge = 'bg-success';
                                ?>
                                    <div class="ticket-item p-3 mb-2 rounded-3 border btn-hover-effect position-relative" style="cursor:pointer; transition: all 0.2s;" data-id="<?= $t->id ?>">
                                        <div class="d-flex justify-content-between align-items-start mb-1">
                                            <h6 class="fw-bold mb-0 text-truncate pe-2" style="font-size: 0.9rem;"><?= htmlspecialchars($t->judul) ?></h6>
                                            <small class="text-muted" style="font-size:0.7rem;"><?= date('d/m H:i', strtotime($t->updated_at)) ?></small>
                                        </div>
                                        <div class="d-flex justify-content-between align-items-center">
                                            <small class="text-muted" style="font-size:0.75rem;"><i class="bi bi-tag-fill me-1"></i><?= htmlspecialchars($t->kategori) ?></small>
                                            <span class="badge <?= $badge ?> rounded-pill" style="font-size: 0.65rem;"><?= $t->status ?></span>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>

                <!-- Right Column: Live Admin Chat Area -->
                <div class="col-lg-7 d-flex flex-column">
                    <div class="bg-white rounded-4 shadow-sm d-flex flex-column h-100 overflow-hidden" id="chatContainer" style="display:none !important; border: 1px solid #f0f0f0;">
                        <!-- Chat Header -->
                        <div class="p-3 border-bottom d-flex justify-content-between align-items-center" style="background: linear-gradient(135deg, #FCE4EC 0%, #fff 100%);">
                            <div class="d-flex align-items-center">
                                <div class="bg-white text-primary-custom rounded-circle p-2 me-3 shadow-sm">
                                    <i class="bi bi-headset fs-4"></i>
                                </div>
                                <div>
                                    <h6 class="fw-bold mb-0 text-dark" id="chatTitle">Pilih Percakapan</h6>
                                    <small class="text-muted" id="chatCategory">-</small>
                                </div>
                            </div>
                            <span class="badge bg-secondary rounded-pill px-3 py-2" id="chatStatus">Status</span>
                        </div>
                        
                        <!-- Chat Body -->
                        <div class="chat-body p-3 flex-grow-1 overflow-auto" id="chatBody" style="background-color: #fcfcfc; min-height: 400px; max-height: 480px;">
                            <div class="text-center text-muted mt-5 py-5" id="chatEmptyState">
                                <i class="bi bi-chat-dots fs-1 text-muted d-block mb-2"></i>
                                <p class="mb-0">Pilih tiket di sebelah kiri untuk melihat pesan percakapan.</p>
                            </div>
                        </div>
                        
                        <!-- Chat Footer (Message Input) -->
                        <div class="p-3 border-top bg-white">
                            <form id="chatForm" class="d-flex gap-2">
                                <input type="hidden" id="activeTicketId">
                                <input type="text" id="chatMessage" class="form-control rounded-pill bg-light border-0 shadow-none px-4 py-2" placeholder="Ketik pesan..." required disabled>
                                <button type="submit" class="btn btn-primary-custom rounded-pill px-4 shadow-sm" id="btnSend" disabled>
                                    <i class="bi bi-send-fill"></i>
                                </button>
                            </form>
                        </div>
                    </div>

                    <!-- Placeholder when no admin ticket active -->
                    <div class="bg-white rounded-4 shadow-sm p-5 text-center d-flex flex-column align-items-center justify-content-center h-100" id="chatPlaceholder">
                        <div class="bg-pastel-pink rounded-circle p-4 mb-3 text-primary-custom fs-1" style="width: 90px; height: 90px; display: flex; align-items: center; justify-content: center;">
                            💬
                        </div>
                        <h5 class="fw-bold text-dark mb-2">Live Chat bersama Admin Maseko</h5>
                        <p class="text-muted small max-w-400 mb-4" style="max-width: 420px;">Silakan pilih riwayat tiket percakapan di sebelah kiri atau buat tiket percakapan baru untuk terhubung dengan Tim Admin kami.</p>
                        <button class="btn btn-primary-custom rounded-pill px-4 py-2 fw-bold shadow-sm" data-bs-toggle="modal" data-bs-target="#newTicketModal">
                            <i class="bi bi-plus-lg me-1"></i> Buat Tiket Baru
                        </button>
                    </div>
                </div>

            </div>
        </div>

    </div>
</div>

<!-- Modal New Ticket -->
<div class="modal fade" id="newTicketModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
            <div class="modal-header border-0 pb-0" style="background-color: #FCE4EC;">
                <h5 class="fw-bold text-dark"><i class="bi bi-pencil-square text-primary-custom me-2"></i>Buat Tiket Bantuan Admin</h5>
                <button type="button" class="btn-close shadow-none" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4">
                <form id="newTicketForm">
                    <div class="mb-3">
                        <label class="form-label fw-medium small">Kategori</label>
                        <select class="form-select rounded-3 shadow-none bg-light border-0" id="newKategori" required>
                            <option value="">Pilih Kategori...</option>
                            <option value="Pesanan & Pengiriman">Pesanan & Pengiriman</option>
                            <option value="Menu & Catering">Menu & Catering</option>
                            <option value="Promo & Voucher">Promo & Voucher</option>
                            <option value="Pembayaran">Pembayaran</option>
                            <option value="Akun Saya">Akun Saya</option>
                            <option value="Lainnya">Lainnya</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-medium small">Judul Masalah</label>
                        <input type="text" class="form-control rounded-3 shadow-none bg-light border-0" id="newJudul" placeholder="Contoh: Kendala pembayaran via Midtrans" required>
                    </div>
                    <div class="mb-4">
                        <label class="form-label fw-medium small">Pesan</label>
                        <textarea class="form-control rounded-3 shadow-none bg-light border-0" id="newPesan" rows="4" placeholder="Jelaskan detail pertanyaan Anda..." required></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary-custom w-100 rounded-pill fw-bold py-2 shadow-sm" id="btnCreateTicket">
                        <i class="bi bi-send-fill me-1"></i>Kirim Ke Admin
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<style>
/* Modern Shopee / GoFood Pink Theme Styles */
.custom-support-tabs .nav-link {
    color: #4E342E;
    background-color: #F8F9FA;
    border: 1px solid #EAEAEA;
    transition: all 0.3s ease;
}
.custom-support-tabs .nav-link.active {
    background-color: #F48FB1 !important;
    color: #FFF !important;
    border-color: #F48FB1 !important;
}

.bot-cat-btn {
    transition: all 0.25s ease;
}
.bot-cat-btn:hover {
    background-color: #FFF0F5 !important;
    border-color: #F48FB1 !important;
    transform: translateY(-2px);
}

.chat-bubble {
    max-width: 78%;
    padding: 12px 18px;
    border-radius: 20px;
    margin-bottom: 5px;
    position: relative;
    font-size: 0.92rem;
    line-height: 1.5;
    animation: slideUp 0.3s ease forwards;
}
.chat-customer {
    background-color: #FCE4EC;
    color: #333;
    border-bottom-right-radius: 5px;
    margin-left: auto;
}
.chat-admin, .chat-bot {
    background-color: #FFF0F5;
    color: #333;
    border: 1px solid #FCE4EC;
    border-bottom-left-radius: 5px;
    margin-right: auto;
}
.chat-time {
    font-size: 0.65rem;
    color: #888;
    margin-top: 2px;
}
.ticket-active {
    background-color: #FFF0F5 !important;
    border-color: #FCE4EC !important;
    border-left: 4px solid #E83E8C !important;
}
@keyframes slideUp {
    from { opacity: 0; transform: translateY(10px) scale(0.98); }
    to { opacity: 1; transform: translateY(0) scale(1); }
}
.chat-body::-webkit-scrollbar { width: 6px; }
.chat-body::-webkit-scrollbar-track { background: transparent; }
.chat-body::-webkit-scrollbar-thumb { background-color: #f48fb1; border-radius: 10px; }
</style>

<!-- SweetAlert2 -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
document.addEventListener('DOMContentLoaded', function() {
    let activeTicketId = null;
    let chatInterval = null;
    let lastUserQuestion = '';

    // ==========================================
    // 🤖 MASEKOBOT AI CHATBOT IMPLEMENTATION
    // ==========================================
    
    const botChatBody = document.getElementById('botChatBody');
    const botChatForm = document.getElementById('botChatForm');
    const botInputMessage = document.getElementById('botInputMessage');
    const botTypingIndicator = document.getElementById('botTypingIndicator');

    // Fetch AI Chat History on load
    loadAiChatHistory();

    function loadAiChatHistory() {
        fetch('<?= base_url('bantuan/get_ai_history') ?>')
        .then(res => res.json())
        .then(data => {
            if (data.status === 'success' && data.history && data.history.length > 0) {
                data.history.forEach(msg => {
                    appendBotBubble(msg.message, msg.sender_type, msg.created_at);
                });
                botChatBody.scrollTop = botChatBody.scrollHeight;
            }
        })
        .catch(err => console.error(err));
    }

    function appendBotBubble(message, senderType, timestamp) {
        const isCustomer = (senderType === 'customer');
        const alignClass = isCustomer ? 'd-flex flex-column align-items-end' : 'd-flex flex-column align-items-start';
        const bubbleClass = isCustomer ? 'chat-customer' : 'chat-bot';
        const formattedMessage = message.replace(/\n/g, '<br>');
        const timeStr = timestamp ? new Date(timestamp).toLocaleTimeString([], {hour: '2-digit', minute:'2-digit'}) : new Date().toLocaleTimeString([], {hour: '2-digit', minute:'2-digit'});

        const html = `
            <div class="chat-bubble-container mb-3 w-100 ${alignClass}">
                <div class="chat-bubble shadow-sm ${bubbleClass} p-3">
                    ${!isCustomer ? '<div class="fw-bold small text-primary-custom mb-1"><span class="fs-6 me-1">🤖</span> MasekoBot</div>' : ''}
                    ${formattedMessage}
                </div>
                <div class="chat-time ${isCustomer ? 'me-2' : 'ms-2'}">${timeStr}</div>
            </div>
        `;
        botChatBody.insertAdjacentHTML('beforeend', html);
        botChatBody.scrollTop = botChatBody.scrollHeight;
    }

    // Category Quick Pills Click Handler
    document.querySelectorAll('.bot-cat-btn').forEach(btn => {
        btn.addEventListener('click', function() {
            const category = this.getAttribute('data-category');
            const question = this.getAttribute('data-question');
            document.getElementById('selectedBotCategory').value = category;
            sendQuestionToBot(question, category);
        });
    });

    // Form Submit Handler
    botChatForm.addEventListener('submit', function(e) {
        e.preventDefault();
        const msg = botInputMessage.value.trim();
        const category = document.getElementById('selectedBotCategory').value || '';
        if (!msg) return;

        sendQuestionToBot(msg, category);
        botInputMessage.value = '';
    });

    function sendQuestionToBot(messageText, categoryText) {
        lastUserQuestion = messageText;
        appendBotBubble(messageText, 'customer');

        // Show typing indicator
        botTypingIndicator.classList.remove('d-none');
        botTypingIndicator.classList.add('d-flex');
        botChatBody.scrollTop = botChatBody.scrollHeight;

        const formData = new FormData();
        formData.append('message', messageText);
        formData.append('category', categoryText);

        fetch('<?= base_url('bantuan/ask_bot') ?>', {
            method: 'POST',
            body: formData
        })
        .then(res => res.json())
        .then(data => {
            botTypingIndicator.classList.remove('d-flex');
            botTypingIndicator.classList.add('d-none');

            if (data.status === 'success' && data.bot_message) {
                appendBotBubble(data.bot_message, 'bot');
            } else {
                appendBotBubble("Maaf kak, terjadi kesalahan sistem. Silakan coba lagi atau hubungi Admin.", 'bot');
            }
        })
        .catch(err => {
            console.error(err);
            botTypingIndicator.classList.remove('d-flex');
            botTypingIndicator.classList.add('d-none');
            appendBotBubble("Maaf kak, jaringan sedang bermasalah. Silakan hubungi Admin kami.", 'bot');
        });
    }

    // Connect to Human Admin from Bot
    document.getElementById('btnConnectAdminFromBot').addEventListener('click', function() {
        const btn = this;
        const origText = btn.innerHTML;
        btn.disabled = true;
        btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Menghubungkan Admin...';

        let contextPesan = lastUserQuestion 
            ? "Halo Admin, saya membutuhkan bantuan lebih lanjut dari MasekoBot. Pertanyaan terakhir saya: \"" + lastUserQuestion + "\""
            : "Halo Admin, saya membutuhkan bantuan layanan pelanggan.";

        const formData = new FormData();
        formData.append('kategori', 'Layanan Pelanggan');
        formData.append('judul', 'Bantuan Lanjutan dari MasekoBot');
        formData.append('pesan', contextPesan);

        fetch('<?= base_url('bantuan/create') ?>', {
            method: 'POST',
            body: formData
        })
        .then(res => res.json())
        .then(data => {
            btn.disabled = false;
            btn.innerHTML = origText;

            if (data.status === 'success' && data.ticket_id) {
                // Switch to Admin Tab
                const adminTabBtn = document.getElementById('tab-admin-btn');
                const tab = new bootstrap.Tab(adminTabBtn);
                tab.show();

                // Open newly created ticket
                openTicket(data.ticket_id, 'Bantuan Lanjutan dari MasekoBot', 'Layanan Pelanggan', 'Menunggu Balasan');
            } else {
                Swal.fire({ icon: 'error', title: 'Gagal', text: data.message });
            }
        })
        .catch(err => {
            console.error(err);
            btn.disabled = false;
            btn.innerHTML = origText;
            Swal.fire({ icon: 'error', title: 'Error', text: 'Terjadi kesalahan.' });
        });
    });


    // ==========================================
    // 🎧 LIVE CHAT ADMIN TICKET IMPLEMENTATION
    // ==========================================

    const formNew = document.getElementById('newTicketForm');
    formNew.addEventListener('submit', function(e) {
        e.preventDefault();
        const btn = document.getElementById('btnCreateTicket');
        const origText = btn.innerHTML;
        btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Mengirim...';
        btn.disabled = true;

        const formData = new FormData();
        formData.append('kategori', document.getElementById('newKategori').value);
        formData.append('judul', document.getElementById('newJudul').value);
        formData.append('pesan', document.getElementById('newPesan').value);

        fetch('<?= base_url('bantuan/create') ?>', {
            method: 'POST',
            body: formData
        })
        .then(res => res.json())
        .then(data => {
            btn.innerHTML = origText;
            btn.disabled = false;

            if(data.status === 'success') {
                var modalEl = document.getElementById('newTicketModal');
                var modal = bootstrap.Modal.getInstance(modalEl);
                if (modal) modal.hide();
                formNew.reset();

                openTicket(data.ticket_id, document.getElementById('newJudul').value, document.getElementById('newKategori').value, 'Menunggu Balasan');
            } else {
                Swal.fire({ icon: 'error', title: 'Gagal', text: data.message });
            }
        });
    });

    function openTicket(ticketId, judul, kategori, status) {
        activeTicketId = ticketId;
        document.getElementById('activeTicketId').value = activeTicketId;

        document.getElementById('chatPlaceholder').style.setProperty('display', 'none', 'important');
        const chatContainer = document.getElementById('chatContainer');
        chatContainer.style.setProperty('display', 'flex', 'important');

        document.getElementById('chatEmptyState').style.display = 'none';
        document.getElementById('chatTitle').textContent = judul;
        document.getElementById('chatCategory').textContent = kategori;
        
        const badgeDest = document.getElementById('chatStatus');
        if (status === 'Menunggu Balasan') badgeDest.className = 'badge bg-warning text-dark rounded-pill px-3 py-2';
        else if (status === 'Sedang Diproses') badgeDest.className = 'badge bg-primary rounded-pill px-3 py-2';
        else if (status === 'Selesai') badgeDest.className = 'badge bg-success rounded-pill px-3 py-2';
        else badgeDest.className = 'badge bg-secondary rounded-pill px-3 py-2';

        badgeDest.textContent = status;

        const isSelesai = status === 'Selesai';
        document.getElementById('chatMessage').disabled = isSelesai;
        document.getElementById('btnSend').disabled = isSelesai;
        document.getElementById('chatMessage').placeholder = isSelesai ? "Percakapan telah ditutup." : "Ketik pesan...";

        loadMessages();

        if(chatInterval) clearInterval(chatInterval);
        if(!isSelesai) chatInterval = setInterval(loadMessages, 4000);
    }

    document.querySelectorAll('.ticket-item').forEach(ticket => {
        ticket.addEventListener('click', function() {
            document.querySelectorAll('.ticket-item').forEach(t => t.classList.remove('ticket-active'));
            this.classList.add('ticket-active');

            const id = this.getAttribute('data-id');
            const judul = this.querySelector('h6') ? this.querySelector('h6').textContent : 'Tiket Bantuan';
            const catElem = this.querySelector('.bi-tag-fill');
            const kategori = catElem ? catElem.nextSibling.textContent.trim() : 'General';
            const badgeElem = this.querySelector('.badge');
            const status = badgeElem ? badgeElem.textContent.trim() : 'Aktif';

            openTicket(id, judul, kategori, status);
        });
    });

    function loadMessages() {
        if(!activeTicketId) return;
        
        const formData = new FormData();
        formData.append('ticket_id', activeTicketId);

        fetch('<?= base_url('bantuan/get_chat') ?>', {
            method: 'POST',
            body: formData
        })
        .then(res => res.json())
        .then(data => {
            if(data.status === 'success') {
                renderMessages(data.messages);
            }
        });
    }

    function renderMessages(messages) {
        const body = document.getElementById('chatBody');
        const currentCount = body.querySelectorAll('.chat-bubble-container').length;
        if(currentCount === messages.length) return; 

        body.innerHTML = '';
        
        messages.forEach(msg => {
            const isCustomer = msg.sender_type === 'customer';
            const alignClass = isCustomer ? 'd-flex flex-column align-items-end' : 'd-flex flex-column align-items-start';
            const bubbleClass = isCustomer ? 'chat-customer' : 'chat-admin';
            const time = new Date(msg.created_at).toLocaleTimeString([], {hour: '2-digit', minute:'2-digit'});
            
            const html = `
                <div class="chat-bubble-container mb-3 w-100 ${alignClass}">
                    <div class="chat-bubble shadow-sm ${bubbleClass}">
                        ${msg.message.replace(/\n/g, '<br>')}
                    </div>
                    <div class="chat-time ${isCustomer ? 'me-2' : 'ms-2'}">
                        ${time} ${isCustomer && msg.is_read == 1 ? '<i class="bi bi-check2-all text-primary me-1"></i>' : (isCustomer ? '<i class="bi bi-check2 me-1"></i>' : '')}
                    </div>
                </div>
            `;
            body.insertAdjacentHTML('beforeend', html);
        });
        
        body.scrollTop = body.scrollHeight;
    }

    const chatForm = document.getElementById('chatForm');
    chatForm.addEventListener('submit', function(e) {
        e.preventDefault();
        const input = document.getElementById('chatMessage');
        const msg = input.value.trim();
        if(!msg || !activeTicketId) return;

        input.disabled = true;
        const formData = new FormData();
        formData.append('ticket_id', activeTicketId);
        formData.append('message', msg);

        fetch('<?= base_url('bantuan/send') ?>', {
            method: 'POST',
            body: formData
        })
        .then(res => res.json())
        .then(data => {
            input.disabled = false;
            if(data.status === 'success') {
                input.value = '';
                loadMessages();
            } else {
                Swal.fire({ icon: 'error', title: 'Gagal', text: data.message });
            }
            input.focus();
        });
    });
});
</script>
