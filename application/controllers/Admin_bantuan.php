<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Admin_bantuan extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('M_bantuan');
        
        if($this->session->userdata('status_login') !== true) {
            echo json_encode(['status' => 'error', 'message' => 'Akses ditolak.']);
            exit;
        }
    }

    public function get_chat() {
        $ticket_id = $this->input->post('ticket_id');
        
        $ticket = $this->M_bantuan->get_ticket_by_id($ticket_id);
        if(!$ticket) {
            echo json_encode(['status' => 'error', 'message' => 'Tiket tidak ditemukan.']);
            return;
        }

        // Mark as read when admin opens chat
        $this->M_bantuan->mark_as_read($ticket_id, 'admin');

        $messages = $this->M_bantuan->get_messages($ticket_id);
        
        echo json_encode(['status' => 'success', 'ticket' => $ticket, 'messages' => $messages]);
    }

    public function send() {
        $ticket_id = $this->input->post('ticket_id');
        $message = $this->input->post('message');
        $admin_id = $this->session->userdata('id_admin') ? $this->session->userdata('id_admin') : 1; // Default to 1 if not set

        $ticket = $this->M_bantuan->get_ticket_by_id($ticket_id);
        if(!$ticket) {
            echo json_encode(['status' => 'error', 'message' => 'Tiket tidak ditemukan.']);
            return;
        }

        if(trim($message) == '') {
            echo json_encode(['status' => 'error', 'message' => 'Pesan tidak boleh kosong.']);
            return;
        }

        $data = [
            'ticket_id' => $ticket_id,
            'sender_type' => 'admin',
            'sender_id' => $admin_id,
            'message' => $message,
            'is_read' => 0
        ];

        $this->M_bantuan->send_message($data);
        echo json_encode(['status' => 'success', 'message' => 'Pesan terkirim.']);
    }

    public function update_status() {
        $ticket_id = $this->input->post('ticket_id');
        $status = $this->input->post('status');

        if(empty($ticket_id) || empty($status)) {
            echo json_encode(['status' => 'error', 'message' => 'Data tidak lengkap.']);
            return;
        }

        $this->M_bantuan->update_ticket_status($ticket_id, $status);
        echo json_encode(['status' => 'success', 'message' => 'Status berhasil diperbarui.']);
    }
}
