<div class="container-fluid" data-aos="fade-in">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="fw-bold text-dark"><i class="bi bi-chat-dots text-primary-custom me-2"></i>Customer Support</h4>
    </div>

    <div class="row g-4 h-100" style="min-height: 75vh;">
        <!-- Sidebar Tickets -->
        <div class="col-md-4 d-flex flex-column">
            <div class="bg-white rounded-4 shadow-sm p-3 d-flex flex-column h-100">
                <div class="mb-3 border-bottom pb-2">
                    <h6 class="fw-bold mb-0">Daftar Percakapan</h6>
                </div>
                
                <div class="ticket-list flex-grow-1 overflow-auto pe-1" id="ticketList">
                    <?php if(empty($tickets)): ?>
                        <div class="text-center text-muted my-5">
                            <i class="bi bi-inbox fs-1 d-block mb-2"></i>
                            <small>Belum ada percakapan dari customer.</small>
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
                                    <h6 class="fw-bold mb-0 text-truncate pe-2" style="font-size: 0.95rem;"><?= htmlspecialchars($t->judul) ?></h6>
                                    <small class="text-muted" style="font-size:0.7rem;"><?= date('d/m H:i', strtotime($t->updated_at)) ?></small>
                                </div>
                                <div class="mb-1 text-primary-custom fw-medium" style="font-size: 0.8rem;"><i class="bi bi-person-circle me-1"></i><?= $t->nama_customer ?></div>
                                <div class="d-flex justify-content-between align-items-center">
                                    <small class="text-muted"><i class="bi bi-tag-fill me-1"></i><?= $t->kategori ?></small>
                                    <span class="badge <?= $badge ?> rounded-pill" style="font-size: 0.65rem;"><?= $t->status ?></span>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        
        <!-- Chat Area -->
        <div class="col-md-8 d-flex flex-column">
            <div class="bg-white rounded-4 shadow-sm d-flex flex-column h-100" id="chatContainer" style="display:none !important;">
                <!-- Chat Header -->
                <div class="p-3 border-bottom d-flex justify-content-between align-items-center" style="background: #f8f9fa; border-radius: 1rem 1rem 0 0;">
                    <div>
                        <h6 class="fw-bold mb-0" id="chatTitle">Pilih Percakapan</h6>
                        <small class="text-muted" id="chatCustomer"><i class="bi bi-person me-1"></i>-</small>
                    </div>
                    <div class="d-flex align-items-center gap-2">
                        <span class="badge bg-secondary rounded-pill" id="chatStatus">Status</span>
                        <div class="dropdown">
                            <button class="btn btn-sm btn-outline-secondary rounded-circle" type="button" data-bs-toggle="dropdown">
                                <i class="bi bi-three-dots-vertical"></i>
                            </button>
                            <ul class="dropdown-menu dropdown-menu-end shadow border-0">
                                <li><a class="dropdown-item btn-status" href="#" data-status="Sedang Diproses"><i class="bi bi-arrow-repeat text-primary me-2"></i>Tandai Sedang Diproses</a></li>
                                <li><a class="dropdown-item btn-status" href="#" data-status="Selesai"><i class="bi bi-check-circle text-success me-2"></i>Tandai Selesai</a></li>
                            </ul>
                        </div>
                    </div>
                </div>
                
                <!-- Chat Body -->
                <div class="chat-body p-3 flex-grow-1 overflow-auto" id="chatBody" style="background-color: #fcfcfc; min-height: 400px; max-height: 500px;">
                    <!-- Messages will be loaded here -->
                </div>
                
                <!-- Typing Indicator -->
                <div class="px-3 py-1 bg-light text-muted small d-none" id="typingIndicator">
                    <i>Customer sedang mengetik...</i>
                </div>
                
                <!-- Chat Footer (Input) -->
                <div class="p-3 border-top" style="border-radius: 0 0 1rem 1rem; background: #fff;">
                    <form id="chatForm" class="d-flex gap-2">
                        <input type="hidden" id="activeTicketId">
                        <input type="text" id="chatMessage" class="form-control rounded-pill bg-light border-0 shadow-none px-4" placeholder="Ketik balasan..." required disabled>
                        <button type="submit" class="btn btn-primary-custom rounded-pill px-4 shadow-sm" id="btnSend" disabled>
                            <i class="bi bi-send-fill"></i>
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
/* Chat Styles */
.chat-bubble {
    max-width: 75%;
    padding: 10px 15px;
    border-radius: 20px;
    margin-bottom: 5px;
    position: relative;
    font-size: 0.9rem;
    animation: slideUp 0.3s ease forwards;
}
/* Customer is left side for admin */
.chat-customer {
    background-color: #FCE4EC; /* Soft Pink */
    color: #333;
    border-bottom-left-radius: 5px;
    margin-right: auto;
}
/* Admin is right side for admin */
.chat-admin {
    background-color: #E9ECEF; /* Light Gray */
    color: #333;
    border-bottom-right-radius: 5px;
    margin-left: auto;
}
.chat-time {
    font-size: 0.65rem;
    color: #888;
    margin-top: 2px;
}
.ticket-active {
    background-color: #F8F9FA !important;
    border-color: #FCE4EC !important;
    border-left: 4px solid #E83E8C !important;
}
@keyframes slideUp {
    from { opacity: 0; transform: translateY(10px) scale(0.98); }
    to { opacity: 1; transform: translateY(0) scale(1); }
}
/* Custom Scrollbar for Chat */
.chat-body::-webkit-scrollbar { width: 6px; }
.chat-body::-webkit-scrollbar-track { background: transparent; }
.chat-body::-webkit-scrollbar-thumb { background-color: #ccc; border-radius: 10px; }
</style>

<!-- SweetAlert2 -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
document.addEventListener('DOMContentLoaded', function() {
    let activeTicketId = null;
    let chatInterval = null;

    // Handle ticket selection
    const tickets = document.querySelectorAll('.ticket-item');
    tickets.forEach(ticket => {
        ticket.addEventListener('click', function() {
            // Remove active class from all
            tickets.forEach(t => t.classList.remove('ticket-active'));
            this.classList.add('ticket-active');
            
            activeTicketId = this.getAttribute('data-id');
            document.getElementById('activeTicketId').value = activeTicketId;
            
            // UI updates
            document.getElementById('chatContainer').style.setProperty('display', 'flex', 'important');
            document.getElementById('chatTitle').textContent = this.querySelector('h6').textContent;
            
            // Getting customer name from DOM
            const custName = this.querySelector('.bi-person-circle').nextSibling.textContent;
            document.getElementById('chatCustomer').innerHTML = '<i class="bi bi-person me-1"></i>' + custName;
            
            const badgeSrc = this.querySelector('.badge');
            const badgeDest = document.getElementById('chatStatus');
            badgeDest.className = badgeSrc.className;
            badgeDest.textContent = badgeSrc.textContent;

            // Enable input if not selesai
            const isSelesai = badgeSrc.textContent === 'Selesai';
            document.getElementById('chatMessage').disabled = false; // Admin can always reply if they want, but let's follow normal rule
            document.getElementById('btnSend').disabled = false;
            
            loadMessages();
            
            // Set polling
            if(chatInterval) clearInterval(chatInterval);
            chatInterval = setInterval(loadMessages, 5000);
        });
    });

    // Load messages
    function loadMessages() {
        if(!activeTicketId) return;
        
        const formData = new FormData();
        formData.append('ticket_id', activeTicketId);

        fetch('<?= base_url('admin_bantuan/get_chat') ?>', {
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
            const isAdmin = msg.sender_type === 'admin';
            const alignClass = isAdmin ? 'd-flex flex-column align-items-end' : 'd-flex flex-column align-items-start';
            const bubbleClass = isAdmin ? 'chat-admin' : 'chat-customer';
            const time = new Date(msg.created_at).toLocaleTimeString([], {hour: '2-digit', minute:'2-digit'});
            
            const html = `
                <div class="chat-bubble-container mb-3 w-100 ${alignClass}">
                    <div class="chat-bubble shadow-sm ${bubbleClass}">
                        ${msg.message.replace(/\n/g, '<br>')}
                    </div>
                    <div class="chat-time ${isAdmin ? 'me-2' : 'ms-2'}">
                        ${time} ${isAdmin && msg.is_read == 1 ? '<i class="bi bi-check2-all text-primary"></i>' : (isAdmin ? '<i class="bi bi-check2"></i>' : '')}
                    </div>
                </div>
            `;
            body.insertAdjacentHTML('beforeend', html);
        });
        
        body.scrollTop = body.scrollHeight;
    }

    // Send Message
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

        fetch('<?= base_url('admin_bantuan/send') ?>', {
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
                Swal.fire('Error', data.message, 'error');
            }
            input.focus();
        });
    });

    // Update Status
    document.querySelectorAll('.btn-status').forEach(btn => {
        btn.addEventListener('click', function(e) {
            e.preventDefault();
            if(!activeTicketId) return;

            const status = this.getAttribute('data-status');
            const formData = new FormData();
            formData.append('ticket_id', activeTicketId);
            formData.append('status', status);

            fetch('<?= base_url('admin_bantuan/update_status') ?>', {
                method: 'POST',
                body: formData
            })
            .then(res => res.json())
            .then(data => {
                if(data.status === 'success') {
                    document.getElementById('chatStatus').textContent = status;
                    if(status === 'Selesai') document.getElementById('chatStatus').className = 'badge bg-success rounded-pill';
                    if(status === 'Sedang Diproses') document.getElementById('chatStatus').className = 'badge bg-primary rounded-pill';
                    
                    Swal.fire({
                        icon: 'success',
                        title: 'Berhasil',
                        text: data.message,
                        timer: 1500,
                        showConfirmButton: false
                    }).then(() => {
                        window.location.reload();
                    });
                }
            });
        });
    });
});
</script>
