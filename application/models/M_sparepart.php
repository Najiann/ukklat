<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class M_sparepart extends CI_Model {

    // Ambil semua sparepart
    public function get_all() {
        return $this->db->get('sparepart')->result();
    }
    
    // Ambil sparepart by ID
    public function get_by_id($id) {
        return $this->db
            ->where('id_sparepart', $id)
            ->get('sparepart')
            ->row();
    }
    
    // Kurangi stok
    public function kurangi_stok($id, $jumlah) {
        $this->db->set('stok', 'stok - ' . $jumlah, FALSE);
        $this->db->where('id_sparepart', $id);
        return $this->db->update('sparepart');
    }
    
    // Tambah sparepart
    public function insert($data) {
        return $this->db->insert('sparepart', $data);
    }
    
    // Update sparepart
    public function update($id, $data) {
        $this->db->where('id_sparepart', $id);
        return $this->db->update('sparepart', $data);
    }
    
    // Hapus sparepart
    public function delete($id) {
        return $this->db->delete('sparepart', ['id_sparepart' => $id]);
    }
    
    // Cek stok menipis (kurang dari 5)
    public function get_stok_menipis() {
        return $this->db
            ->where('stok <', 5)
            ->get('sparepart')
            ->result();
    }
}