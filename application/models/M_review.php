<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class M_review extends CI_Model {

    public function __construct() {
        parent::__construct();
    }

    /**
     * Cek apakah customer sudah pernah review untuk order & produk ini.
     */
    public function check_review_exists($order_id, $product_id, $customer_id) {
        $this->db->group_start();
        $this->db->where('order_id', $order_id);
        $this->db->or_where('id_pesanan', $order_id);
        $this->db->group_end();

        $this->db->group_start();
        $this->db->where('product_id', $product_id);
        $this->db->or_where('id_produk', $product_id);
        $this->db->group_end();

        $this->db->group_start();
        $this->db->where('customer_id', $customer_id);
        $this->db->or_where('id_customer', $customer_id);
        $this->db->group_end();

        return $this->db->get('reviews')->row();
    }

    /**
     * Ambil detail review berdasarkan ID
     */
    public function get_review_by_id($id) {
        $this->db->select('reviews.*, customer.nama as nama_customer, customer.foto as foto_customer, produk.nama_produk, produk.gambar as gambar_produk');
        $this->db->from('reviews');
        $this->db->join('customer', 'customer.id_customer = COALESCE(reviews.id_customer, reviews.customer_id)', 'left');
        $this->db->join('produk', 'produk.id_produk = COALESCE(reviews.id_produk, reviews.product_id)', 'left');
        $this->db->where('reviews.id', $id);
        return $this->db->get()->row();
    }

    /**
     * Insert review baru
     */
    public function insert_review($data) {
        if (!isset($data['customer_id']) && isset($data['id_customer'])) $data['customer_id'] = $data['id_customer'];
        if (!isset($data['product_id']) && isset($data['id_produk'])) $data['product_id'] = $data['id_produk'];
        if (!isset($data['order_id']) && isset($data['id_pesanan'])) $data['order_id'] = $data['id_pesanan'];
        
        $product_id = isset($data['product_id']) ? $data['product_id'] : null;

        // Remove duplicate keys to avoid 'Unknown column' SQL errors
        if (isset($data['id_customer'])) unset($data['id_customer']);
        if (isset($data['id_produk'])) unset($data['id_produk']);
        if (isset($data['id_pesanan'])) unset($data['id_pesanan']);
        
        $res = $this->db->insert('reviews', $data);
        if ($res && $product_id) {
            $this->_update_product_rating($product_id);
        }
        return $res;
    }

    /**
     * Update review
     */
    public function update_review($id, $customer_id, $data) {
        $this->db->where('id', $id);
        $this->db->group_start();
        $this->db->where('customer_id', $customer_id);
        $this->db->or_where('id_customer', $customer_id);
        $this->db->group_end();
        $res = $this->db->update('reviews', $data);
        
        if ($res) {
            $rev = $this->get_review_by_id($id);
            if ($rev) {
                $pid = isset($rev->product_id) ? $rev->product_id : (isset($rev->id_produk) ? $rev->id_produk : null);
                if ($pid) $this->_update_product_rating($pid);
            }
        }
        return $res;
    }

    /**
     * Hapus review
     */
    public function delete_review($id) {
        $rev = $this->get_review_by_id($id);
        $pid = null;
        if ($rev) {
            $pid = isset($rev->product_id) ? $rev->product_id : (isset($rev->id_produk) ? $rev->id_produk : null);
        }
        
        $this->db->where('id', $id);
        $res = $this->db->delete('reviews');
        
        if ($res && $pid) {
            $this->_update_product_rating($pid);
        }
        return $res;
    }

    private function _update_product_rating($product_id) {
        $this->db->select('AVG(rating) as avg_rating');
        $this->db->group_start();
        $this->db->where('product_id', $product_id);
        $this->db->or_where('id_produk', $product_id);
        $this->db->group_end();
        $this->db->where('status', 'tampil');
        $result = $this->db->get('reviews')->row();
        
        $avg_rating = $result && $result->avg_rating ? round($result->avg_rating, 1) : 0;
        
        $this->db->where('id_produk', $product_id);
        $this->db->update('produk', ['rating' => $avg_rating]);
    }

    public function get_recent_reviews($limit = 5) {
        $this->db->select('reviews.*, customer.nama as nama_customer, customer.foto as foto_customer, produk.nama_produk, produk.gambar as gambar_produk');
        $this->db->from('reviews');
        $this->db->join('customer', 'customer.id_customer = COALESCE(reviews.id_customer, reviews.customer_id)', 'left');
        $this->db->join('produk', 'produk.id_produk = COALESCE(reviews.id_produk, reviews.product_id)', 'left');
        $this->db->where('reviews.status', 'tampil');
        $this->db->where('reviews.review !=', '');
        $this->db->order_by('reviews.created_at', 'DESC');
        $this->db->limit($limit);
        return $this->db->get()->result();
    }



    /**
     * Ambil review untuk detail produk (hanya status 'tampil')
     */
    public function get_reviews_by_product($product_id, $rating_star = null) {
        $this->db->select('reviews.*, customer.nama as nama_customer, customer.foto as foto_customer');
        $this->db->from('reviews');
        $this->db->join('customer', 'customer.id_customer = COALESCE(reviews.id_customer, reviews.customer_id)', 'left');
        
        $this->db->group_start();
        $this->db->where('reviews.product_id', $product_id);
        $this->db->or_where('reviews.id_produk', $product_id);
        $this->db->group_end();

        $this->db->where('reviews.status', 'tampil');

        if (!empty($rating_star) && is_numeric($rating_star) && $rating_star >= 1 && $rating_star <= 5) {
            $this->db->where('reviews.rating', (int)$rating_star);
        }

        $this->db->order_by('reviews.created_at', 'DESC');
        return $this->db->get()->result();
    }

    /**
     * Ambil review milik customer tertentu (untuk Profile)
     */
    public function get_reviews_by_customer($customer_id) {
        $this->db->select('reviews.*, produk.nama_produk, produk.gambar as gambar_produk');
        $this->db->from('reviews');
        $this->db->join('produk', 'produk.id_produk = COALESCE(reviews.id_produk, reviews.product_id)', 'left');
        
        $this->db->group_start();
        $this->db->where('reviews.customer_id', $customer_id);
        $this->db->or_where('reviews.id_customer', $customer_id);
        $this->db->group_end();

        $this->db->order_by('reviews.created_at', 'DESC');
        return $this->db->get()->result();
    }

    /**
     * Hitung statistik rating per produk
     */
    public function get_product_rating_stats($product_id) {
        $this->db->select('rating, COUNT(*) as count');
        $this->db->from('reviews');
        
        $this->db->group_start();
        $this->db->where('product_id', $product_id);
        $this->db->or_where('id_produk', $product_id);
        $this->db->group_end();

        $this->db->where('status', 'tampil');
        $this->db->group_by('rating');
        $stats = $this->db->get()->result();

        $total_reviews = 0;
        $sum_rating = 0;
        $rating_counts = [5=>0, 4=>0, 3=>0, 2=>0, 1=>0];

        foreach ($stats as $s) {
            $r = (int)$s->rating;
            if (isset($rating_counts[$r])) {
                $rating_counts[$r] = (int)$s->count;
            }
            $total_reviews += (int)$s->count;
            $sum_rating += ($r * (int)$s->count);
        }

        $avg_rating = $total_reviews > 0 ? round($sum_rating / $total_reviews, 1) : 5.0;

        return [
            'total_reviews' => $total_reviews,
            'avg_rating'    => $avg_rating,
            'rating_counts' => $rating_counts
        ];
    }

    /**
     * Hitung rating rata-rata seluruh produk (untuk Katalog / Cards)
     */
    public function get_all_product_avg_ratings() {
        $this->db->select('COALESCE(id_produk, product_id) as pid, AVG(rating) as avg_rating, COUNT(*) as cnt');
        $this->db->from('reviews');
        $this->db->where('status', 'tampil');
        $this->db->group_by('COALESCE(id_produk, product_id)');
        $result = $this->db->get()->result();

        $ratings = [];
        foreach ($result as $r) {
            $ratings[$r->pid] = [
                'rating' => round($r->avg_rating, 1),
                'count'  => (int)$r->cnt
            ];
        }
        return $ratings;
    }

    /**
     * Ambil seluruh review untuk Admin Panel
     */
    public function get_all_reviews($status = null) {
        $this->db->select('reviews.*, customer.nama as nama_customer, customer.foto as foto_customer, produk.nama_produk, produk.gambar as gambar_produk');
        $this->db->from('reviews');
        $this->db->join('customer', 'customer.id_customer = COALESCE(reviews.id_customer, reviews.customer_id)', 'left');
        $this->db->join('produk', 'produk.id_produk = COALESCE(reviews.id_produk, reviews.product_id)', 'left');

        if (!empty($status) && $status !== 'Semua') {
            $this->db->where('reviews.status', $status);
        }

        $this->db->order_by('reviews.created_at', 'DESC');
        return $this->db->get()->result();
    }

    /**
     * Hitung Statistik Review untuk Admin Dashboard
     */
    public function get_admin_dashboard_stats() {
        $total_reviews = $this->db->count_all('reviews');

        // Rating Rata-rata Total
        $this->db->select_avg('rating', 'avg_total');
        $res_avg = $this->db->get('reviews')->row();
        $avg_total = $res_avg ? round($res_avg->avg_total, 1) : 5.0;

        // Review Hari Ini
        $this->db->where('DATE(created_at)', date('Y-m-d'));
        $reviews_today = $this->db->count_all_results('reviews');

        // Produk Rating Tertinggi
        $this->db->select('COALESCE(id_produk, product_id) as pid, AVG(rating) as r_avg, COUNT(*) as r_cnt');
        $this->db->from('reviews');
        $this->db->group_by('COALESCE(id_produk, product_id)');
        $this->db->order_by('r_avg', 'DESC');
        $this->db->order_by('r_cnt', 'DESC');
        $this->db->limit(1);
        $top_p = $this->db->get()->row();

        $top_product_name = 'Belum ada data';
        $top_product_rating = '5.0 ⭐';
        if ($top_p) {
            $p_info = $this->db->get_where('produk', ['id_produk' => $top_p->pid])->row();
            if ($p_info) {
                $top_product_name = $p_info->nama_produk;
                $top_product_rating = round($top_p->r_avg, 1) . ' ⭐ (' . $top_p->r_cnt . ')';
            }
        }

        // Produk Rating Terendah
        $this->db->select('COALESCE(id_produk, product_id) as pid, AVG(rating) as r_avg, COUNT(*) as r_cnt');
        $this->db->from('reviews');
        $this->db->group_by('COALESCE(id_produk, product_id)');
        $this->db->order_by('r_avg', 'ASC');
        $this->db->limit(1);
        $low_p = $this->db->get()->row();

        $low_product_name = 'Belum ada data';
        $low_product_rating = '-';
        if ($low_p) {
            $p_info = $this->db->get_where('produk', ['id_produk' => $low_p->pid])->row();
            if ($p_info) {
                $low_product_name = $p_info->nama_produk;
                $low_product_rating = round($low_p->r_avg, 1) . ' ⭐ (' . $low_p->r_cnt . ')';
            }
        }

        return [
            'total_reviews'       => $total_reviews,
            'avg_rating_total'    => $avg_total,
            'reviews_today'       => $reviews_today,
            'top_product_name'    => $top_product_name,
            'top_product_rating'  => $top_product_rating,
            'low_product_name'    => $low_product_name,
            'low_product_rating'  => $low_product_rating
        ];
    }
}
