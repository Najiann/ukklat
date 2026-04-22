<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class M_admin extends CI_Model {

    // Ambil semua booking
    public function get_all_bookings() {
        return $this->db
            ->order_by('tanggal_booking', 'DESC')
            ->get('booking')
            ->result();
    }
    
    // Ambil statistik (opsional)
    public function get_stats() {
        $data['total_booking'] = $this->db->count_all('booking');
        $data['total_user'] = $this->db->count_all('users');
        $data['total_sparepart'] = $this->db->count_all('sparepart');
        
        return $data;
    }
}