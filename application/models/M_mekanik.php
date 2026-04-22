<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class M_mekanik extends CI_Model {

    // Ambil tugas mekanik
    public function get_tasks($id_mekanik) {
        return $this->db
            ->where('id_mekanik', $id_mekanik)
            ->where_in('status', ['waiting', 'progress'])
            ->order_by('tanggal_booking', 'ASC')
            ->order_by('no_antrian', 'ASC')
            ->get('booking')
            ->result();
    }
    
    // Ambil riwayat pekerjaan yang sudah selesai
    public function get_history($id_mekanik) {
        return $this->db
            ->where('id_mekanik', $id_mekanik)
            ->where('status', 'done')
            ->order_by('created_at', 'DESC')
            ->get('booking')
            ->result();
    }
}