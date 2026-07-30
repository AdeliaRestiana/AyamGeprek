<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class M_bantuan extends CI_Model {

    public function get_tickets($customer_id = null) {
        $this->db->select('support_tickets.*, customer.nama as nama_customer');
        $this->db->from('support_tickets');
        $this->db->join('customer', 'customer.id_customer = support_tickets.customer_id', 'left');
        
        if ($customer_id) {
            $this->db->where('support_tickets.customer_id', $customer_id);
        }
        
        $this->db->order_by('support_tickets.updated_at', 'DESC');
        return $this->db->get()->result();
    }

    public function get_ticket_by_id($id) {
        $this->db->select('support_tickets.*, customer.nama as nama_customer');
        $this->db->from('support_tickets');
        $this->db->join('customer', 'customer.id_customer = support_tickets.customer_id', 'left');
        $this->db->where('support_tickets.id', $id);
        return $this->db->get()->row();
    }

    public function create_ticket($data) {
        $this->db->insert('support_tickets', $data);
        return $this->db->insert_id();
    }

    public function get_messages($ticket_id) {
        $this->db->where('ticket_id', $ticket_id);
        $this->db->order_by('created_at', 'ASC');
        return $this->db->get('support_messages')->result();
    }

    public function send_message($data) {
        $this->db->insert('support_messages', $data);
        
        // Update ticket updated_at
        $this->db->set('updated_at', 'NOW()', FALSE);
        $this->db->where('id', $data['ticket_id']);
        
        // If customer sends message, set status to Menunggu Balasan (if not already)
        if ($data['sender_type'] == 'customer') {
            $this->db->set('status', 'Menunggu Balasan');
        } else if ($data['sender_type'] == 'admin') {
            // Optional: set to Sedang Diproses if admin replies? 
            // Or just leave it if it's already Selesai maybe? We will set Sedang Diproses if it was Menunggu Balasan
            $ticket = $this->get_ticket_by_id($data['ticket_id']);
            if($ticket && $ticket->status == 'Menunggu Balasan') {
                $this->db->set('status', 'Sedang Diproses');
            }
        }
        
        $this->db->update('support_tickets');
        
        return $this->db->insert_id();
    }

    public function update_ticket_status($ticket_id, $status) {
        $this->db->where('id', $ticket_id);
        $this->db->update('support_tickets', ['status' => $status]);
    }

    public function mark_as_read($ticket_id, $user_type) {
        // If user_type is customer, mark admin's messages as read
        // If user_type is admin, mark customer's messages as read
        $sender_type_to_mark = ($user_type == 'customer') ? 'admin' : 'customer';
        
        $this->db->where('ticket_id', $ticket_id);
        $this->db->where('sender_type', $sender_type_to_mark);
        $this->db->update('support_messages', ['is_read' => 1]);
    }

    public function get_notification_stats($customer_id = null) {
        // Active tickets (not Selesai)
        $this->db->where('status !=', 'Selesai');
        if ($customer_id) {
            $this->db->where('customer_id', $customer_id);
        }
        $active_tickets = $this->db->count_all_results('support_tickets');

        // Unread messages
        $this->db->select('support_messages.id');
        $this->db->from('support_messages');
        $this->db->join('support_tickets', 'support_tickets.id = support_messages.ticket_id');
        $this->db->where('support_messages.is_read', 0);
        
        if ($customer_id) {
            $this->db->where('support_tickets.customer_id', $customer_id);
            $this->db->where('support_messages.sender_type', 'admin');
        } else {
            $this->db->where('support_messages.sender_type', 'customer');
        }
        
        $unread_messages = $this->db->count_all_results();

        return [
            'active_tickets' => $active_tickets,
            'unread_messages' => $unread_messages
        ];
    }

    public function get_ai_chat_history($customer_id) {
        $this->db->where('id_customer', $customer_id);
        $this->db->order_by('created_at', 'ASC');
        return $this->db->get('ai_chat_history')->result();
    }

    public function save_ai_chat_message($customer_id, $sender_type, $message) {
        $data = [
            'id_customer' => $customer_id,
            'sender_type' => $sender_type,
            'message' => $message,
            'created_at' => date('Y-m-d H:i:s')
        ];
        $this->db->insert('ai_chat_history', $data);
        return $this->db->insert_id();
    }
}
