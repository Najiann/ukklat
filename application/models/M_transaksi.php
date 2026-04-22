<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class M_transaksi extends CI_Model {

    // Simpan transaksi
    public function insert($data) {
        return $this->db->insert('transaksi', $data);
    }
    
    // Ambil transaksi by booking
    public function get_by_booking($id_booking) {
        return $this->db
            ->where('id_booking', $id_booking)
            ->get('transaksi')
            ->row();
    }
    
    // Update status pembayaran
    public function update_payment($id_transaksi, $status) {
        $this->db->where('id_transaksi', $id_transaksi);
        return $this->db->update('transaksi', ['status_pembayaran' => $status]);
    }
}