<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Mekanik extends CI_Controller {

    public function __construct() {
        parent::__construct();
        
        // Cek login
        if(!$this->session->userdata('logged_in')) {
            redirect('auth/login');
        }
        
        // Cek role harus mekanik
        if($this->session->userdata('role') != 'mekanik') {
            redirect('auth/login');
        }
        
        // Load model
        $this->load->model('M_booking');
        $this->load->model('M_sparepart');
        $this->load->model('M_transaksi');
    }

    // ========== DASHBOARD MEKANIK ==========
    public function index() {
        $id_mekanik = $this->session->userdata('id_user');
        
        // Ambil tugas yang diassign ke mekanik ini
        $data['tugas'] = $this->M_booking->getByMekanik($id_mekanik);
        
        $this->load->view('mekanik/dashboard', $data);
    }

    // ========== UPDATE STATUS (waiting → progress) ==========
    public function start($id_booking) {
        $this->M_booking->update_status($id_booking, 'progress');
        
        $this->session->set_flashdata('success', 'Pekerjaan dimulai');
        redirect('mekanik');
    }

    // ========== TAMPILKAN FORM SELESAI (input sparepart) ==========
    public function finish_form($id_booking) {
        $data['booking'] = $this->M_booking->getById($id_booking);
        $data['sparepart'] = $this->M_sparepart->get_all();
        
        $this->load->view('mekanik/finish_form', $data);
    }

    // ========== PROSES SELESAI + INPUT SPAREPART ==========
    public function finish() {
        $id_booking = $this->input->post('id_booking');
        $id_sparepart = $this->input->post('id_sparepart');
        $jumlah = $this->input->post('jumlah');
        $total_jasa = $this->input->post('total_jasa');
        
        // Ambil data booking
        $booking = $this->M_booking->getById($id_booking);
        
        // Ambil data sparepart
        $sparepart = $this->M_sparepart->get_by_id($id_sparepart);
        $total_sparepart = $sparepart->harga * $jumlah;
        
        // Ambil data user (cek member)
        $user = $this->db->get_where('users', ['id_user' => $booking->id_user])->row();
        
        // Hitung diskon (10% dari jasa kalau member)
        if($user->is_member == 1) {
            $diskon = $total_jasa * 0.10;
        } else {
            $diskon = 0;
        }
        
        // Hitung PPN 11%
        $subtotal = $total_jasa + $total_sparepart;
        $subtotal_setelah_diskon = $subtotal - $diskon;
        $ppn = $subtotal_setelah_diskon * 0.11;
        $grand_total = $subtotal_setelah_diskon + $ppn;
        
        // Simpan ke transaksi
        $transaksi_data = array(
            'id_booking' => $id_booking,
            'total_jasa' => $total_jasa,
            'total_sparepart' => $total_sparepart,
            'diskon' => $diskon,
            'ppn' => $ppn,
            'grand_total' => $grand_total,
            'status_pembayaran' => 'unpaid'
        );
        $this->M_transaksi->insert($transaksi_data);
        
        // Kurangi stok sparepart
        $this->M_sparepart->kurangi_stok($id_sparepart, $jumlah);
        
        // Update status booking jadi done
        $this->M_booking->update_status($id_booking, 'done');
        
        $this->session->set_flashdata('success', 'Servis selesai! Total tagihan: Rp ' . number_format($grand_total, 0, ',', '.'));
        redirect('mekanik');
    }
}